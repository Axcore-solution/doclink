<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Payment;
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

    public function __invoke(Request $request, string $dataset): Response
    {
        abort_if(in_array($dataset, self::FINANCE, true) && ! $request->user()->hasRole('owner'), 403);
        $format = in_array($request->query('format'), ['csv', 'pdf', 'print'], true) ? (string) $request->query('format') : 'pdf';
        [$title, $sections, $meta, $orientation, $basename] = $this->{$dataset}($request);

        return (new Report(Tenant::current(), $title, $sections, $meta, $orientation))->respond($format, $basename);
    }

    private static function money(float $v): array
    {
        return ['display' => Money::format($v), 'raw' => number_format($v, 2, '.', '')];
    }

    private static function date($d): array
    {
        return ['display' => $d?->format('M j, Y'), 'raw' => $d?->toDateString()];
    }

    private function patients(Request $request): array
    {
        $patients = PatientController::search(trim((string) $request->query('q')))->withCount('visits')->orderBy('patient_no')->get();

        return ['Patients', [[
            'columns' => ['code' => ['label' => 'ID'], 'name' => ['label' => 'Name'], 'phone' => ['label' => 'Phone'], 'email' => ['label' => 'Email'], 'gender' => ['label' => 'Gender'], 'dob' => ['label' => 'Date of birth'], 'first' => ['label' => 'First visit'], 'visits' => ['label' => 'Visits', 'align' => 'right']],
            'rows' => $patients->map(fn (Patient $p) => ['code' => $p->code(), 'name' => $p->name, 'phone' => $p->phone, 'email' => $p->email, 'gender' => ucfirst((string) $p->gender), 'dob' => self::date($p->dob), 'first' => self::date($p->first_visit_on), 'visits' => (string) $p->visits_count])->all(),
            'empty' => 'No patients yet.',
        ]], ['summary' => [['label' => 'Patients', 'value' => (string) $patients->count()]]], 'landscape', 'patients'];
    }

    private function appointments(Request $request): array
    {
        $period = Period::fromRequest($request, 'this_month');
        $rows = $period->apply(Appointment::with('doctor'), 'starts_at')->orderBy('starts_at')->get();

        return ['Appointments', [[
            'columns' => ['when' => ['label' => 'Date and time'], 'patient' => ['label' => 'Patient'], 'phone' => ['label' => 'Phone'], 'doctor' => ['label' => 'Doctor'], 'type' => ['label' => 'Type'], 'status' => ['label' => 'Status'], 'fee' => ['label' => 'Fee', 'align' => 'right']],
            'rows' => $rows->map(fn (Appointment $a) => ['when' => ['display' => $a->starts_at->format('M j, Y g:i A'), 'raw' => $a->starts_at->format('Y-m-d H:i')], 'patient' => $a->name, 'phone' => $a->phone, 'doctor' => $a->doctor->name, 'type' => $a->type === 'online' ? 'Online' : 'Clinic', 'status' => $a->statusLabel(), 'fee' => self::money($a->fee())])->all(),
            'empty' => 'No appointments in this period.',
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => 'Appointments', 'value' => (string) $rows->count()], ['label' => 'Completed', 'value' => (string) $rows->where('status', 'completed')->count()], ['label' => 'Cancelled or no show', 'value' => (string) $rows->whereIn('status', ['cancelled', 'no_show'])->count()]]], 'landscape', 'appointments-'.$period->key];
    }

    private function payments(Request $request): array
    {
        $period = Period::fromRequest($request, 'this_month');
        $rows = $period->apply(Payment::with('patient'), 'created_at')->orderBy('created_at')->get();

        return ['Payments received', [[
            'columns' => ['date' => ['label' => 'Date'], 'patient' => ['label' => 'Patient'], 'method' => ['label' => 'Method'], 'ref' => ['label' => 'Transaction ID'], 'bank' => ['label' => 'Bank'], 'note' => ['label' => 'Note'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
            'rows' => $rows->map(fn (Payment $p) => ['date' => self::date($p->created_at), 'patient' => $p->patient?->name, 'method' => $p->isWaived() ? '-' : (Payment::METHODS[$p->method] ?? $p->method), 'ref' => $p->transaction_ref, 'bank' => $p->bank_name, 'note' => $p->isWaived() ? (Payment::WAIVE_REASONS[$p->waived_reason] ?? 'No fee') : '', 'amount' => self::money($p->amount())])->all(),
            'empty' => 'No payments in this period.',
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => 'Collected', 'value' => Money::format($rows->sum(fn ($p) => $p->amount()))], ['label' => 'Fee waived', 'value' => (string) $rows->filter->isWaived()->count()]]], 'landscape', 'payments-'.$period->key];
    }

    private function ledger(Request $request): array
    {
        $period = Period::fromRequest($request);
        $orgId = Tenant::id();
        $in = $period->apply(Transaction::with('reference')->where('organization_id', $orgId)->where('direction', 'credit'), 'occurred_on')->get()
            ->map(fn ($t) => ['date' => $t->occurred_on, 'id' => 'TX-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => $t->description, 'who' => $t->reference?->name, 'cat' => 'Consultation', 'in' => $t->amount(), 'out' => 0.0]);
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get()
            ->map(fn ($e) => ['date' => $e->spent_on, 'id' => 'EXP-'.str_pad((string) $e->id, 6, '0', STR_PAD_LEFT), 'desc' => $e->description ?: ucfirst($e->category), 'who' => null, 'cat' => ucfirst($e->category), 'in' => 0.0, 'out' => $e->amount()]);
        $bal = 0.0;
        $rows = $in->concat($out)->sortBy(fn ($r) => $r['date']->format('Ymd').$r['id'])->values()->map(function ($r) use (&$bal) {
            $bal += $r['in'] - $r['out'];

            return ['date' => self::date($r['date']), 'ref' => $r['id'], 'desc' => $r['desc'], 'who' => $r['who'], 'cat' => $r['cat'], 'in' => $r['in'] ? self::money($r['in']) : '', 'out' => $r['out'] ? self::money($r['out']) : '', 'balance' => self::money($bal)];
        })->all();

        return ['Cash ledger', [[
            'columns' => ['date' => ['label' => 'Date'], 'ref' => ['label' => 'Reference'], 'desc' => ['label' => 'Description'], 'who' => ['label' => 'Patient'], 'cat' => ['label' => 'Category'], 'in' => ['label' => 'Money in', 'align' => 'right'], 'out' => ['label' => 'Money out', 'align' => 'right'], 'balance' => ['label' => 'Balance', 'align' => 'right']],
            'rows' => $rows,
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => 'Money in', 'value' => Money::format($in->sum('in'))], ['label' => 'Money out', 'value' => Money::format($out->sum('out'))], ['label' => 'Net', 'value' => Money::format($in->sum('in') - $out->sum('out'))]]], 'landscape', 'ledger-'.$period->key];
    }

    private function expenses(Request $request): array
    {
        $period = Period::fromRequest($request);
        $rows = $period->apply(Expense::where('organization_id', Tenant::id()), 'spent_on')->orderBy('spent_on')->get();

        return ['Expenses', [[
            'columns' => ['date' => ['label' => 'Date'], 'cat' => ['label' => 'Category'], 'desc' => ['label' => 'Description'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
            'rows' => $rows->map(fn ($e) => ['date' => self::date($e->spent_on), 'cat' => ucfirst($e->category), 'desc' => $e->description, 'amount' => self::money($e->amount())])->all(),
            'empty' => 'No expenses in this period.',
        ]], ['subtitle' => $period->label(), 'summary' => [['label' => 'Total expenses', 'value' => Money::format($rows->sum(fn ($e) => $e->amount()))]]], 'portrait', 'expenses-'.$period->key];
    }

    private function summary(Request $request): array
    {
        $r = AccountingController::summaryData(Period::fromRequest($request));
        $mk = fn ($rows, $col) => collect($rows)->map(fn ($x) => ['label' => $x['label'], 'count' => (string) $x['count'], 'amount' => self::money($x['amount'])])->all();

        return ['Profit and loss', [
            ['title' => 'Income', 'columns' => ['label' => ['label' => 'Source'], 'count' => ['label' => 'Payments', 'align' => 'right'], 'amount' => ['label' => 'Amount', 'align' => 'right']], 'rows' => $mk($r['incomeByType'], 'x')],
            ['title' => 'Expenses by category', 'columns' => ['label' => ['label' => 'Category'], 'count' => ['label' => 'Entries', 'align' => 'right'], 'amount' => ['label' => 'Amount', 'align' => 'right']], 'rows' => $mk($r['expensesByCategory'], 'x')],
            ['title' => 'Month by month', 'columns' => ['month' => ['label' => 'Month'], 'income' => ['label' => 'Income', 'align' => 'right'], 'expenses' => ['label' => 'Expenses', 'align' => 'right'], 'net' => ['label' => 'Net', 'align' => 'right']],
                'rows' => collect($r['monthly'])->map(fn ($m) => ['month' => $m['label'], 'income' => self::money($m['income']), 'expenses' => self::money($m['expenses']), 'net' => self::money($m['income'] - $m['expenses'])])->all()],
        ], ['subtitle' => $r['period']->label(), 'summary' => [['label' => 'Income', 'value' => Money::format($r['income'])], ['label' => 'Expenses', 'value' => Money::format($r['expenses'])], ['label' => 'Net profit', 'value' => Money::format($r['income'] - $r['expenses'])]]], 'portrait', 'profit-and-loss-'.$r['period']->key];
    }

    private function statement(Request $request): array
    {
        $patient = Patient::findOrFail((int) $request->query('patient'));
        $payments = $patient->payments()->with('appointment.doctor')->orderBy('created_at')->get();

        return ['Payment statement', [[
            'columns' => ['date' => ['label' => 'Date'], 'doctor' => ['label' => 'Doctor'], 'method' => ['label' => 'Method'], 'ref' => ['label' => 'Transaction ID'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
            'rows' => $payments->map(fn ($p) => ['date' => self::date($p->created_at), 'doctor' => $p->appointment?->doctor?->name, 'method' => $p->isWaived() ? 'No fee' : (Payment::METHODS[$p->method] ?? $p->method), 'ref' => $p->transaction_ref, 'amount' => self::money($p->amount())])->all(),
            'empty' => 'No payments recorded yet.',
        ]], ['subtitle' => $patient->name.' · '.$patient->code(), 'summary' => [['label' => 'Total paid', 'value' => Money::format($payments->sum(fn ($p) => $p->amount()))], ['label' => 'Visits', 'value' => (string) $payments->count()]]], 'portrait', 'statement-'.$patient->code()];
    }
}
