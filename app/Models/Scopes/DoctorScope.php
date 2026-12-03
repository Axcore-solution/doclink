<?php

namespace App\Models\Scopes;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Confines a signed-in doctor login (role "doctor" without owner / reception) to the records of their own
 * doctor profile. Applied globally, so lists, search, dashboards, exports AND route-model binding
 * (a forged id answers 404) all see the same restricted data. Owner and reception users, public pages,
 * console commands and queue jobs are never restricted.
 */
class DoctorScope implements Scope
{
    public const DOCTOR = 'doctor';
    public const APPOINTMENT = 'appointment';
    public const VISIT = 'visit';
    public const PATIENT = 'patient';
    public const DOCUMENT = 'document';
    public const PAYMENT = 'payment';

    public function __construct(private string $kind) {}

    public function apply(Builder $builder, Model $model): void
    {
        // Only inside the signed-in portal: public booking pages (which may be opened by a signed-in doctor) must see the whole clinic.
        $route = request()->route();
        if ($route && ! in_array('auth', $route->gatherMiddleware(), true)) {
            return;
        }
        $user = Auth::user();
        if (! $user instanceof User) {
            return;
        }
        $id = $user->scopedDoctorId();
        if ($id === null) {
            return;
        }
        $table = $model->getTable();

        match ($this->kind) {
            self::DOCTOR => $builder->where($table.'.id', $id),
            self::APPOINTMENT, self::VISIT => $builder->where($table.'.doctor_id', $id),
            // a patient is visible once an appointment (checked in) or a visit links them to this doctor
            self::PATIENT => $builder->where(function (Builder $w) use ($table, $id) {
                $w->whereIn($table.'.id', DB::table('appointments')->select('patient_id')->where('doctor_id', $id)->whereNotNull('patient_id'))
                    ->orWhereIn($table.'.id', DB::table('visits')->select('patient_id')->where('doctor_id', $id));
            }),
            self::DOCUMENT => $builder->whereIn($table.'.visit_id', DB::table('visits')->select('id')->where('doctor_id', $id)),
            self::PAYMENT => $builder->whereIn($table.'.appointment_id', DB::table('appointments')->select('id')->where('doctor_id', $id)),
        };
    }
}
