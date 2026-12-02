<?php

namespace App\Services;

use App\Mail\ClinicMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Axcore\CoreSaas\Support\Locales;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class Booking
{
    /**
     * Books a slot. Locks the doctor row so two people can never take the same time.
     *
     * @throws RuntimeException when the time is no longer free
     */
    public function create(Doctor $doctor, array $data, string $source = 'online'): Appointment
    {
        $start = Carbon::parse($data['starts_at']);
        $type = ($data['type'] ?? 'clinic') === 'online' && $doctor->accepts_online ? 'online' : 'clinic';

        $appointment = DB::transaction(function () use ($doctor, $data, $start, $type, $source) {
            Doctor::withoutGlobalScopes()->whereKey($doctor->id)->lockForUpdate()->first();

            $free = collect($doctor->slotsFor($start->copy()->startOfDay()))->contains(fn (Carbon $s) => $s->equalTo($start));
            if (! $free && $source === 'online') {
                throw new RuntimeException(__('public.booking.slot_taken'));
            }

            $key = Patient::phoneKey($data['phone']);
            $patient = Patient::where('phone_key', $key)->first();

            return Appointment::create([
                'organization_id' => $doctor->organization_id,
                'doctor_id' => $doctor->id,
                'patient_id' => $patient?->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'phone_key' => $key,
                'email' => $data['email'] ?? null,
                'starts_at' => $start,
                'ends_at' => $start->copy()->addMinutes(max(5, (int) $doctor->slot_minutes)),
                'type' => $type,
                'reason' => $data['reason'] ?? null,
                'source' => $source,
                'locale' => Locales::valid($data['locale'] ?? null) ? $data['locale'] : null,
                'status' => 'booked',
                'fee_cents' => $type === 'online' ? $doctor->online_fee_cents : $doctor->fee_cents,
            ]);
        });

        $this->notify($appointment->load('doctor.organization', 'doctor.user'));

        return $appointment;
    }

    private function notify(Appointment $a): void
    {
        foreach ([[$a->email, ClinicMail::bookedForPatient($a)], [$a->doctor->user?->email, ClinicMail::bookedForDoctor($a)]] as [$to, $mail]) {
            if ($to) {
                try {
                    Mail::to($to)->sendNow($mail);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }
    }

    public function cancel(Appointment $a, string $status = 'cancelled'): void
    {
        if (! $a->isActive()) {
            return;
        }
        $a->update(['status' => $status]);
        $a->load('doctor.organization', 'doctor.user');

        if ($status === 'cancelled') {
            foreach ([[$a->email, false], [$a->doctor->user?->email, true]] as [$to, $forDoctor]) {
                if ($to) {
                    try {
                        Mail::to($to)->sendNow(ClinicMail::cancelled($a, $forDoctor));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }
    }
}
