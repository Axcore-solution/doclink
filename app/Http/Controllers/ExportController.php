<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Payment;
use App\Support\Fmt;
use App\Support\Money;
use App\Support\Period;
use Axcore\CoreSaas\Export\Report;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Every list can be exported as CSV, branded PDF or a print page from one definition. */
class ExportController extends Controller
{
    public const DATASETS = ['patients', 'appointments', 'payments', 'ledger', 'expenses', 'summary', 'statement'];
    private const FINANCE = ['ledger', 'expenses', 'summary'];
    /** Money lists a doctor login never gets (patients and appointments are scoped to their own records). */
    private const MONEY = ['payments', 'statement'];

    public function __invoke(Request $request, string $dataset): Response
    {
        abort_if(in_array($dataset, self::FINANCE, true) && ! $request->user()->hasRole('owner'), 403);
        abort_if(in_array($dataset, self::MONEY, true) && $request->user()->isDoctorOnly(), 403, __('common.doctor_scope'));
        $format = in_array($request->query('format'), ['csv', 'pdf', 'print'], true) ? (string) $request->query('format') : 'pdf';
        [$title, $sections, $meta, $orientation, $basename] = $this->{$dataset}($request);

        return (new Report(Tenant::current(), $title, $sections, $meta, $orientation))->respond($format, $basename);
    }

    private static function t(string $key, array $replace = []): string
    {
        return __('export.'.$key, $replace);
    }

    /** Clinic currency with font-safe symbols (PDF/print exports). */
    private static function fm(float $v): string
    {
        return Money::format($v, null, null, true);
    }

    private static function money(float $v): array
    {
        return ['display' => self::fm($v), 'raw' => Fmt::raw($v)];
    }

    private static function date($d): array
    {
        return ['display' => $d ? Fmt::date($d) : null, 'raw' => $d?->toDateString()];
    }

    private function patients(Request $request): array
    {
        $patients = PatientController::search(trim((string) $request->query('q')))->withCount('visits')->orderBy('patient_no')->get();

        return [self::t('title.patients'), [[
            'columns' => ['code' => ['label' => self::t('col.id')], 'name' => ['label' => self::t('col.name')], 'phone' => ['label' => self::t('col.phone')], 'email' => ['label' => self::t('col.email')], 'gender' => ['label' => self::t('col.gender')], 'dob' => ['label' => self::t('col.dob')], 'first' => ['label' => self::t('col.first_visit')], 'visits' => ['label' => self::t('col.visits'), 'align' => 'right']],
            'rows' => $patients->map(fn (Patient $p) => ['code' => $p->code(), 'name' => $p->name, 'phone' => $p->phone, 'email' => $p->email, 'gender' => $p->gender ? __('common.gender.'.$p->gender) : '', 'dob' => self::date($p->dob), 'first' => self::date($p->first_visit_on), 'visits' => (string) $p->visits_count])->all(),
            'empty' => self::t('empty.patients'),
        ]], ['summary' => [['label' => self::t('col.patients'), 'value' => (string) $patients->count()]]], 'landscape', 'patients'];
    }

    private function appointments(Request $request): array
    {
        $period = Period::fromRequest($request, 'this_month');
        $rows = $period->apply(Appointment::with('doctor'), 'starts_at')->orderBy('starts_at')->get();

        return [self::t('title.appointments'), [[
            'columns' => ['when' => ['label' => self::t('col.datetime')], 'patient' => ['label' => self::t('col.patient')], 'phone' => ['label' => self::t('col.phone')], 'doctor' => ['label' => self::t('col.doctor')], 'type' => ['label' => self::t('col.type')], 'status' => ['label' => self::t('col.status')], 'fee' => ['label' => self::t('col.fee'), 'align' => 'right']],
            'rows' => $rows->map(fn (Appointment $a) => ['when' => ['display' => Fmt::dateTime($a->starts_at), 'raw' => $a->starts_at->format('Y-m-d H:i')], 'patient' => $a->name, 'phone' => $a->phone, 'doctor' => $a->doctor->name, 'type' => $a->type === 'online' ? __('common.type_short.online') : __('common.type_short.clinic'), 'status' => $a->statusLabel(), 'fee' => self::money($a->fee())])->all(),
            'empty' => self::t('empty.appointments'),
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => self::t('col.appointments'), 'value' => (string) $rows->count()], ['label' => self::t('col.completed'), 'value' => (string) $rows->where('status', 'completed')->count()], ['label' => self::t('col.cancelled_no_show'), 'value' => (string) $rows->whereIn('status', ['cancelled', 'no_show'])->count()]]], 'landscape', 'appointments-'.$period->key];
    }

    private function payments(Request $request): array
    {
        $period = Period::fromRequest($request, 'this_month');
        $rows = $period->apply(Payment::with('patient'), 'created_at')->orderBy('created_at')->get();

        return [self::t('title.payments'), [[
            'columns' => ['date' => ['label' => self::t('col.date')], 'patient' => ['label' => self::t('col.patient')], 'method' => ['label' => self::t('col.method')], 'ref' => ['label' => self::t('col.txn_id')], 'bank' => ['label' => self::t('col.bank')], 'note' => ['label' => self::t('col.note')], 'amount' => ['label' => self::t('col.amount'), 'align' => 'right']],
            'rows' => $rows->map(fn (Payment $p) => ['date' => self::date($p->created_at), 'patient' => $p->patient?->name, 'method' => $p->isWaived() ? '-' : Payment::methodLabel($p->method), 'ref' => $p->transaction_ref, 'bank' => $p->bank_name, 'note' => $p->isWaived() ? ($p->waived_reason ? Payment::waiveLabel($p->waived_reason) : self::t('no_fee')) : '', 'amount' => self::money($p->amount())])->all(),
            'empty' => self::t('empty.payments'),
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => self::t('col.collected'), 'value' => self::fm($rows->sum(fn ($p) => $p->amount()))], ['label' => self::t('col.fee_waived'), 'value' => (string) $rows->filter->isWaived()->count()]]], 'landscape', 'payments-'.$period->key];
    }

    private function ledger(Request $request): array
    {
        $period = Period::fromRequest($request);
        $orgId = Tenant::id();
        $in = $period->apply(Transaction::with('reference')->where('organization_id', $orgId)->where('direction', 'credit'), 'occurred_on')->get()
            ->map(fn ($t) => ['date' => $t->occurred_on, 'id' => 'TX-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => AccountingController::describeIncome($t->description), 'who' => $t->reference?->name, 'cat' => self::t('consultation'), 'in' => $t->amount(), 'out' => 0.0]);
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get()
            ->map(fn ($e) => ['date' => $e->spent_on, 'id' => 'EXP-'.str_pad((string) $e->id, 6, '0', STR_PAD_LEFT), 'desc' => $e->description ?: AccountingController::categoryLabel($e->category), 'who' => null, 'cat' => AccountingController::categoryLabel($e->category), 'in' => 0.0, 'out' => $e->amount()]);
        $bal = 0.0;
        $rows = $in->concat($out)->sortBy(fn ($r) => $r['date']->format('Ymd').$r['id'])->values()->map(function ($r) use (&$bal) {
            $bal += $r['in'] - $r['out'];

            return ['date' => self::date($r['date']), 'ref' => $r['id'], 'desc' => $r['desc'], 'who' => $r['who'], 'cat' => $r['cat'], 'in' => $r['in'] ? self::money($r['in']) : '', 'out' => $r['out'] ? self::money($r['out']) : '', 'balance' => self::money($bal)];
        })->all();

        return [self::t('title.ledger'), [[
            'columns' => ['date' => ['label' => self::t('col.date')], 'ref' => ['label' => self::t('col.reference')], 'desc' => ['label' => self::t('col.description')], 'who' => ['label' => self::t('col.patient')], 'cat' => ['label' => self::t('col.category')], 'in' => ['label' => self::t('col.money_in'), 'align' => 'right'], 'out' => ['label' => self::t('col.money_out'), 'align' => 'right'], 'balance' => ['label' => self::t('col.balance'), 'align' => 'right']],
            'rows' => $rows,
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => self::t('col.money_in'), 'value' => self::fm($in->sum('in'))], ['label' => self::t('col.money_out'), 'value' => self::fm($out->sum('out'))], ['label' => self::t('col.net'), 'value' => self::fm($in->sum('in') - $out->sum('out'))]]], 'landscape', 'ledger-'.$period->key];
    }

    private function expenses(Request $request): array
    {
        $period = Period::fromRequest($request);
        $rows = $period->apply(Expense::where('organization_id', Tenant::id()), 'spent_on')->orderBy('spent_on')->get();

        return [self::t('title.expenses'), [[
            'columns' => ['date' => ['label' => self::t('col.date')], 'cat' => ['label' => self::t('col.category')], 'desc' => ['label' => self::t('col.description')], 'amount' => ['label' => self::t('col.amount'), 'align' => 'right']],
            'rows' => $rows->map(fn ($e) => ['date' => self::date($e->spent_on), 'cat' => AccountingController::categoryLabel($e->category), 'desc' => $e->description, 'amount' => self::money($e->amount())])->all(),
            'empty' => self::t('empty.expenses'),
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => self::t('col.total_expenses'), 'value' => self::fm($rows->sum(fn ($e) => $e->amount()))]]], 'portrait', 'expenses-'.$period->key];
    }

    private function summary(Request $request): array
    {
        $r = AccountingController::summaryData(Period::fromRequest($request));
        $mk = fn ($rows, $col) => collect($rows)->map(fn ($x) => ['label' => $x['label'], 'count' => (string) $x['count'], 'amount' => self::money($x['amount'])])->all();

        return [self::t('title.summary'), [
            ['title' => self::t('col.income'), 'columns' => ['label' => ['label' => self::t('col.source')], 'count' => ['label' => self::t('col.payments'), 'align' => 'right'], 'amount' => ['label' => self::t('col.amount'), 'align' => 'right']], 'rows' => $mk($r['incomeByType'], 'x')],
            ['title' => self::t('expenses_by_category'), 'columns' => ['label' => ['label' => self::t('col.category')], 'count' => ['label' => self::t('col.entries'), 'align' => 'right'], 'amount' => ['label' => self::t('col.amount'), 'align' => 'right']], 'rows' => $mk($r['expensesByCategory'], 'x')],
            ['title' => self::t('month_by_month'), 'columns' => ['month' => ['label' => self::t('col.month')], 'income' => ['label' => self::t('col.income'), 'align' => 'right'], 'expenses' => ['label' => self::t('col.expenses'), 'align' => 'right'], 'net' => ['label' => self::t('col.net'), 'align' => 'right']],
                'rows' => collect($r['monthly'])->map(fn ($m) => ['month' => $m['label'], 'income' => self::money($m['income']), 'expenses' => self::money($m['expenses']), 'net' => self::money($m['income'] - $m['expenses'])])->all()],
        ], ['subtitle' => $r['period']->label(), 'summary' => [['label' => self::t('col.income'), 'value' => self::fm($r['income'])], ['label' => self::t('col.expenses'), 'value' => self::fm($r['expenses'])], ['label' => self::t('col.net_profit'), 'value' => self::fm($r['income'] - $r['expenses'])]]], 'portrait', 'profit-and-loss-'.$r['period']->key];
    }

    private function statement(Request $request): array
    {
        $patient = Patient::findOrFail((int) $request->query('patient'));
        $payments = $patient->payments()->with('appointment.doctor')->orderBy('created_at')->get();

        return [self::t('title.statement'), [[
            'columns' => ['date' => ['label' => self::t('col.date')], 'doctor' => ['label' => self::t('col.doctor')], 'method' => ['label' => self::t('col.method')], 'ref' => ['label' => self::t('col.txn_id')], 'amount' => ['label' => self::t('col.amount'), 'align' => 'right']],
            'rows' => $payments->map(fn ($p) => ['date' => self::date($p->created_at), 'doctor' => $p->appointment?->doctor?->name, 'method' => $p->isWaived() ? self::t('no_fee') : Payment::methodLabel($p->method), 'ref' => $p->transaction_ref, 'amount' => self::money($p->amount())])->all(),
            'empty' => self::t('empty.statement'),
        ]], ['subtitle' => $patient->name.' · '.$patient->code(), 'summary' => [['label' => self::t('col.total_paid'), 'value' => self::fm($payments->sum(fn ($p) => $p->amount()))], ['label' => self::t('col.visits'), 'value' => (string) $payments->count()]]], 'portrait', 'statement-'.$patient->code()];
    }
}
