<?php

namespace App\Http\Controllers;

use App\Support\Period;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public const CATEGORIES = ['salaries' => 'Salaries', 'rent' => 'Rent', 'utilities' => 'Utilities', 'medical_supplies' => 'Medical supplies', 'equipment' => 'Equipment', 'maintenance' => 'Maintenance', 'marketing' => 'Marketing', 'lab_fees' => 'Lab fees', 'other' => 'Other'];

    public function index(Request $request): View
    {
        $period = Period::fromRequest($request);
        $orgId = Tenant::id();

        $in = $period->apply(Transaction::with('reference')->where('organization_id', $orgId)->where('direction', 'credit'), 'occurred_on')->get();
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get();

        $entries = $in->map(fn (Transaction $t) => (object) [
            'type' => 'in', 'date' => $t->occurred_on, 'title' => $t->reference?->name ?? $t->description, 'sub' => $t->description,
            'amount' => $t->amount(), 'invoice' => $t->id, 'sort' => $t->occurred_on->format('Ymd').str_pad((string) $t->id, 9, '0', STR_PAD_LEFT),
        ])->concat($out->map(fn (Expense $e) => (object) [
            'type' => 'out', 'date' => $e->spent_on, 'title' => $e->description ?: (self::CATEGORIES[$e->category] ?? ucfirst($e->category)),
            'sub' => self::CATEGORIES[$e->category] ?? ucfirst($e->category), 'amount' => $e->amount(), 'invoice' => null,
            'sort' => $e->spent_on->format('Ymd').str_pad((string) $e->id, 9, '0', STR_PAD_LEFT),
        ]))->sortByDesc('sort')->values();

        return view('accounting.index', [
            'period' => $period,
            'entries' => $entries->take(60),
            'entryCount' => $entries->count(),
            'moneyIn' => $in->sum(fn ($t) => $t->amount()),
            'moneyOut' => $out->sum(fn ($e) => $e->amount()),
            'categories' => self::CATEGORIES,
        ]);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'in:'.implode(',', array_keys(self::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:10000000'],
            'spent_on' => ['required', 'date'],
        ]);

        Expense::create([
            'organization_id' => Tenant::id(),
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'amount_cents' => (int) round($data['amount'] * 100),
            'currency' => Tenant::current()?->currency ?: 'USD',
            'spent_on' => $data['spent_on'],
        ]);

        return back()->with('status', 'Expense recorded');
    }

    public function report(Request $request): View
    {
        return view('accounting.report', self::summaryData(Period::fromRequest($request, 'this_year')));
    }

    /** Profit and loss numbers, shared by the report page and its exports. */
    public static function summaryData(Period $period): array
    {
        $orgId = Tenant::id();
        $in = $period->apply(Transaction::where('organization_id', $orgId)->where('direction', 'credit'), 'occurred_on')->get();
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get();

        $incomeByType = $in->groupBy(fn (Transaction $t) => str_starts_with((string) $t->description, 'Consultation') ? 'Consultation fees' : 'Other income')
            ->map(fn ($g, $label) => ['label' => $label, 'count' => $g->count(), 'amount' => $g->sum(fn ($t) => $t->amount())])
            ->sortByDesc('amount')->values()->all();

        $expensesByCategory = $out->groupBy('category')
            ->map(fn ($g, $cat) => ['label' => self::CATEGORIES[$cat] ?? ucfirst($cat), 'count' => $g->count(), 'amount' => $g->sum(fn ($e) => $e->amount())])
            ->sortByDesc('amount')->values()->all();

        // Month buckets covering the period (last 12 months when "all time")
        $from = $period->from ?? Carbon::parse(min(
            $in->min('occurred_on')?->toDateString() ?? now()->toDateString(),
            $out->min('spent_on')?->toDateString() ?? now()->toDateString(),
        ))->max(now()->subMonthsNoOverflow(11));
        $to = $period->to ?? now();
        $cursor = $from->copy()->startOfMonth();
        $monthly = [];
        while ($cursor->lte($to) && count($monthly) < 24) {
            $key = $cursor->format('Y-m');
            $monthly[] = [
                'key' => $key,
                'label' => $cursor->format('M Y'),
                'short' => $cursor->format('M'),
                'income' => $in->filter(fn ($t) => $t->occurred_on->format('Y-m') === $key)->sum(fn ($t) => $t->amount()),
                'expenses' => $out->filter(fn ($e) => $e->spent_on->format('Y-m') === $key)->sum(fn ($e) => $e->amount()),
            ];
            $cursor->addMonthNoOverflow();
        }

        return [
            'period' => $period,
            'income' => $in->sum(fn ($t) => $t->amount()),
            'expenses' => $out->sum(fn ($e) => $e->amount()),
            'incomeByType' => $incomeByType,
            'expensesByCategory' => $expensesByCategory,
            'monthly' => $monthly,
        ];
    }
}
