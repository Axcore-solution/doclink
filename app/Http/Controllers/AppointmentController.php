<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Visit;
use App\Services\Booking;
use Axcore\CoreSaas\Models\LedgerAccount;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $upcoming = ! $request->filled('date');
        $date = $upcoming ? today() : Carbon::parse($request->query('date'))->startOfDay();
        $doctorId = (int) $request->query('doctor');
        $query = Appointment::with(['doctor', 'patient', 'visit'])->orderBy('starts_at');
        $upcoming ? $query->where('starts_at', '>=', today())->limit(200) : $query->whereDate('starts_at', $date->toDateString());
        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }
        $appointments = $query->get();

        return view('appointments.index', [
            'date' => $date,
            'upcoming' => $upcoming,
            'doctorId' => $doctorId,
            'doctors' => Doctor::where('active', true)->orderBy('name')->get(),
            'appointments' => $appointments,
            'counts' => ['total' => $appointments->count(), 'waiting' => $appointments->where('status', 'checked_in')->count(), 'done' => $appointments->where('status', 'completed')->count(), 'open' => $appointments->where('status', 'booked')->count()],
        ]);
    }

    public function create(Request $request): View
    {
        return view('appointments.create', ['doctors' => Doctor::where('active', true)->orderBy('name')->get(), 'prefill' => $request->only('doctor', 'name', 'phone', 'email')]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'integer'],
            'starts_at' => ['required', 'date'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[0-9+()\-\s.]+$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'type' => ['required', 'in:clinic,online'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);
        $doctor = Doctor::where('active', true)->findOrFail($data['doctor_id']); // a doctor login can only book themselves (scoped)
        $a = $booking->create($doctor, $data, 'reception');

        return redirect()->route('appointments.index', ['date' => $a->starts_at->toDateString()])->with('status', __('appointments.flash.booked'))->with('status_detail', __('appointments.flash.booked_detail', ['name' => $a->name, 'time' => \App\Support\Fmt::time($a->starts_at)]));
    }

    public function checkInForm(Appointment $appointment): View|RedirectResponse
    {
        if ($appointment->status === 'checked_in' || $appointment->status === 'completed') {
            return redirect()->route('patients.show', $appointment->patient_id);
        }
        $appointment->load('doctor');
        $existing = Patient::where('phone_key', $appointment->phone_key)->withCount('visits')->first();

        return view('appointments.checkin', ['a' => $appointment, 'existing' => $existing, 'doctors' => Doctor::where('active', true)->orderBy('name')->get()]);
    }

    public function checkIn(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->status === 'booked', 404); // checked-in, completed or cancelled appointments cannot be checked in (and charged) again
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'amount' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'method' => ['required_unless:amount,0', 'nullable', 'in:'.implode(',', array_keys(Payment::METHODS))],
            'transaction_ref' => ['nullable', 'string', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'waived_reason' => ['nullable', 'in:'.implode(',', array_keys(Payment::WAIVE_REASONS))],
            'doctor_id' => ['nullable', 'integer'],
        ]);
        // reception can hand the visit to another doctor at the desk
        $doctor = ! empty($data['doctor_id']) && (int) $data['doctor_id'] !== $appointment->doctor_id
            ? Doctor::where('active', true)->findOrFail($data['doctor_id'])
            : $appointment->doctor;
        $cents = (int) round($data['amount'] * 100);

        $errors = [];
        if ($cents === 0 && empty($data['waived_reason'])) {
            $errors['waived_reason'] = __('appointments.errors.waived_reason');
        }
        if ($cents > 0 && in_array($data['method'] ?? '', ['bank_transfer', 'online'], true)) {
            foreach (['transaction_ref', 'bank_name'] as $k) {
                if (empty($data[$k])) {
                    $errors[$k] = __('appointments.errors.'.$k);
                }
            }
        }
        if ($errors) {
            return back()->withInput()->withErrors($errors);
        }

        $patient = DB::transaction(function () use ($appointment, $data, $cents, $doctor) {
            $patient = Patient::findOrCreateFor($data['name'], $appointment->phone, $data['email'] ?? $appointment->email, $appointment->reason);

            Visit::create([
                'patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'appointment_id' => $appointment->id,
                'visited_on' => today(), 'type' => $appointment->type, 'complaint' => $appointment->reason, 'status' => 'open',
            ]);

            $payment = Payment::create([
                'appointment_id' => $appointment->id, 'patient_id' => $patient->id, 'amount_cents' => $cents,
                'method' => $cents ? $data['method'] : 'cash', 'transaction_ref' => $data['transaction_ref'] ?? null, 'bank_name' => $data['bank_name'] ?? null,
                'waived_reason' => $cents ? null : $data['waived_reason'], 'received_by' => auth()->id(),
            ]);

            if ($cents > 0) {
                $account = LedgerAccount::firstOrCreate(['organization_id' => Tenant::id(), 'type' => 'income', 'name' => 'Consultation Income']);
                $tx = Transaction::create([
                    'organization_id' => Tenant::id(), 'ledger_account_id' => $account->id, 'direction' => 'credit', 'amount_cents' => $cents,
                    'currency' => Tenant::current()?->currency ?: 'USD', 'description' => 'Consultation: '.$doctor->name,
                    'reference_type' => Patient::class, 'reference_id' => $patient->id, 'occurred_on' => today()->toDateString(),
                ]);
                $payment->update(['transaction_id' => $tx->id]);
            }

            $appointment->update(['doctor_id' => $doctor->id, 'patient_id' => $patient->id, 'name' => $data['name'], 'status' => 'checked_in', 'checked_in_at' => now(), 'paid' => true, 'fee_cents' => $cents]);

            return $patient;
        });

        return redirect()->route('patients.show', $patient)->with('status', $cents ? __('appointments.flash.payment_recorded') : __('appointments.flash.checked_in_no_fee'))
            ->with('status_detail', __('appointments.flash.file_ready', ['code' => $patient->code()]));
    }

    public function cancel(Appointment $appointment, Booking $booking): RedirectResponse
    {
        $booking->cancel($appointment);

        return back()->with('status', __('appointments.flash.cancelled'));
    }

    public function noShow(Appointment $appointment, Booking $booking): RedirectResponse
    {
        $booking->cancel($appointment, 'no_show');

        return back()->with('status', __('appointments.flash.no_show'));
    }
}
