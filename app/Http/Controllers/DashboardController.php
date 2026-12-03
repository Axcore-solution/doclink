<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(): View
    {
        $orgId = Tenant::id();
        $isOwner = auth()->user()->hasRole('owner');
        $isDoctor = auth()->user()->isDoctorOnly(); // a doctor login: every query below is already confined to their own records
        $revenue = fn (Carbon $a, Carbon $b) => Transaction::where('organization_id', $orgId)->where('direction', 'credit')->whereBetween('occurred_on', [$a->toDateString(), $b->toDateString()])->sum('amount_cents') / 100;
        $pct = fn (float $now, float $prev) => $prev > 0 ? (($now - $prev) / $prev) * 100 : ($now > 0 ? 100.0 : 0.0);

        $revThis = $revenue(now()->startOfMonth(), now()->endOfMonth());
        $revLast = $revenue(now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth());
        $expThis = Expense::where('organization_id', $orgId)->whereBetween('spent_on', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount_cents') / 100;

        $today = Appointment::with(['doctor', 'patient', 'visit'])->whereDate('starts_at', today())->orderBy('starts_at')->get();
        $next = Appointment::with(['doctor', 'visit'])->whereIn('status', ['booked', 'checked_in'])->where('ends_at', '>=', now())->orderBy('starts_at')->first();
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonthsNoOverflow($i));
        $byMonth = Transaction::where('organization_id', $orgId)->where('direction', 'credit')->where('occurred_on', '>=', $months->first()->toDateString())
            ->selectRaw("DATE_FORMAT(occurred_on, '%Y-%m') ym, SUM(amount_cents) c")->groupBy('ym')->pluck('c', 'ym');
        $visitsByMonth = \App\Models\Visit::where('visited_on', '>=', $months->first()->toDateString())->selectRaw("DATE_FORMAT(visited_on, '%Y-%m') ym, COUNT(*) c")->groupBy('ym')->pluck('c', 'ym');

        $hour = (int) now()->format('G');

        return view('dashboard', [
            'greeting' => $hour < 12 ? __('dashboard.greeting.morning') : ($hour < 18 ? __('dashboard.greeting.afternoon') : __('dashboard.greeting.evening')),
            'firstName' => explode(' ', trim(auth()->user()->name))[0],
            'isOwner' => $isOwner,
            'isDoctor' => $isDoctor,
            'next' => $next,
            'doneToday' => $today->where('status', 'completed')->count(),
            'today' => $today,
            'waiting' => $today->where('status', 'checked_in')->count(),
            'patientsTotal' => Patient::count(),
            'newPatients' => Patient::where('created_at', '>=', now()->startOfMonth())->count(),
            'upcoming' => Appointment::whereIn('status', ['booked'])->where('starts_at', '>', now()->endOfDay())->count(),
            'revThis' => $revThis, 'revDelta' => $pct($revThis, $revLast), 'netThis' => $revThis - $expThis, 'expThis' => $expThis,
            'chart' => [
                'labels' => $months->map(fn ($m) => \App\Support\Fmt::month($m))->all(),
                'revenue' => $months->map(fn ($m) => ($byMonth[$m->format('Y-m')] ?? 0) / 100)->all(),
                'visits' => $months->map(fn ($m) => (int) ($visitsByMonth[$m->format('Y-m')] ?? 0))->all(),
            ],
            'doctors' => Doctor::where('active', true)->orderBy('name')->get(),
            'recentPatients' => Patient::latest()->limit(6)->get(),
            'hasLogo' => (bool) Tenant::current()?->logoUrl(),
            'hasAppointments' => $isOwner && Appointment::query()->exists(),
        ]);
    }
}
