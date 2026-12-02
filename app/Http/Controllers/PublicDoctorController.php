<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\Booking;
use App\Support\Ics;
use App\Support\Fmt;
use Axcore\CoreSaas\Support\Locales;
use Axcore\CoreSaas\Support\Tenant;
use Carbon\Carbon as BaseCarbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use RuntimeException;

/** Public, no-login pages: a doctor's profile + booking, and a patient's own appointment page. */
class PublicDoctorController extends Controller
{
    private function doctor(string $slug): Doctor
    {
        $doctor = Doctor::withoutGlobalScopes()->with('organization')->where('slug', $slug)->where('active', true)->where('public', true)->firstOrFail();
        Tenant::set($doctor->organization);

        return $doctor;
    }

    /** Patient pages follow the language picked now (?lang= or cookie), else the language the patient booked in. */
    private function patientLocale(Appointment $a, Request $request): void
    {
        $explicit = $request->query('lang') ?: $request->cookie('lang');
        if (! (is_string($explicit) && Locales::valid($explicit)) && Locales::valid($a->locale)) {
            app()->setLocale($a->locale);
            BaseCarbon::setLocale(Locales::base($a->locale));
        }
    }

    public function show(string $slug): View
    {
        $doctor = $this->doctor($slug);

        return view('public.doctor', ['doctor' => $doctor, 'org' => $doctor->organization, 'hours' => $doctor->summaryHours()]);
    }

    public function slots(Request $request, string $slug): JsonResponse
    {
        $doctor = $this->doctor($slug);
        $request->validate(['date' => ['required', 'date_format:Y-m-d']]);
        $date = Carbon::parse($request->query('date'))->startOfDay();

        if ($date->lt(today()) || $date->gt(today()->addDays(60))) {
            return response()->json(['slots' => []]);
        }

        return response()->json(['slots' => collect($doctor->slotsFor($date))->map(fn (Carbon $s) => ['value' => $s->format('Y-m-d H:i:s'), 'label' => Fmt::time($s)])->values()]);
    }

    public function book(Request $request, string $slug, Booking $booking): RedirectResponse
    {
        $doctor = $this->doctor($slug);
        $data = $request->validate([
            'starts_at' => ['required', 'date_format:Y-m-d H:i:s', 'after:now'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[0-9+()\-\s.]+$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'type' => ['nullable', 'in:clinic,online'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], ['phone.regex' => __('public.validation.phone')]);
        $data['locale'] = app()->getLocale();

        try {
            $appointment = $booking->create($doctor, $data);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['starts_at' => $e->getMessage()]);
        }

        return redirect()->route('appointments.public', $appointment->token);
    }

    public function appointment(Request $request, string $token): View
    {
        $a = Appointment::withoutGlobalScopes()->with('doctor.organization')->where('token', $token)->firstOrFail();
        Tenant::set($a->doctor->organization);
        $this->patientLocale($a, $request);

        return view('public.appointment', ['a' => $a, 'doctor' => $a->doctor, 'org' => $a->doctor->organization, 'google' => Ics::googleLink($a), 'outlook' => Ics::outlookLink($a)]);
    }

    public function appointmentIcs(Request $request, string $token): Response
    {
        $a = Appointment::withoutGlobalScopes()->with('doctor.organization')->where('token', $token)->firstOrFail();
        $this->patientLocale($a, $request);

        return response(Ics::calendar(__('mail.ics.calendar'), [$a]), 200, ['Content-Type' => 'text/calendar; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="appointment.ics"']);
    }

    public function cancel(Request $request, string $token, Booking $booking): RedirectResponse
    {
        $a = Appointment::withoutGlobalScopes()->with('doctor.organization')->where('token', $token)->firstOrFail();
        $this->patientLocale($a, $request);
        abort_unless($a->status === 'booked' && $a->starts_at->gt(now()->addHour()), 403);
        Tenant::set($a->doctor->organization);
        $booking->cancel($a);

        return redirect()->route('appointments.public', $token)->with('status', __('public.appt.cancelled_flash'));
    }

    /** Subscribe-able calendar feed for a doctor (works with Google Calendar and Outlook "from URL"). */
    public function feed(string $token): Response
    {
        $doctor = Doctor::withoutGlobalScopes()->with('organization')->where('calendar_token', $token)->firstOrFail();
        $appointments = Appointment::withoutGlobalScopes()->with('doctor.organization')->where('doctor_id', $doctor->id)
            ->whereIn('status', ['booked', 'checked_in', 'completed'])->where('starts_at', '>=', now()->subDays(30))->orderBy('starts_at')->get();

        $ics = Fmt::in(Fmt::orgLocale($doctor->organization), fn () => Ics::calendar($doctor->name.' · Doclink', $appointments, true));

        return response($ics, 200, ['Content-Type' => 'text/calendar; charset=UTF-8', 'Cache-Control' => 'private, max-age=300']);
    }
}
