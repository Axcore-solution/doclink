<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Patient extends Model
{
    use BelongsToOrganization, LogsActivity;

    protected $fillable = ['organization_id', 'patient_no', 'card_token', 'name', 'phone_key', 'phone', 'email', 'gender', 'dob', 'address', 'alerts', 'first_visit_on', 'first_visit_reason'];

    protected $casts = ['dob' => 'date', 'first_visit_on' => 'date'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::PATIENT));
        static::creating(function (Patient $p) {
            $p->card_token = $p->card_token ?: Str::random(24);
            $p->patient_no = $p->patient_no ?: (int) DB::table('patients')->where('organization_id', $p->organization_id)->lockForUpdate()->max('patient_no') + 1;
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'phone', 'email', 'dob', 'alerts'])->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public static function phoneKey(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class)->orderByDesc('visited_on')->orderByDesc('id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PatientDocument::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function code(): string
    {
        return 'P-'.str_pad((string) $this->patient_no, 5, '0', STR_PAD_LEFT);
    }

    /** The patient file is identified by phone number: same number, same file. A new number starts a new file. */
    public static function findOrCreateFor(string $name, string $phone, ?string $email, ?string $reason = null): self
    {
        $patient = static::withoutGlobalScope(DoctorScope::class)->where('phone_key', self::phoneKey($phone))->first();

        if ($patient) {
            if ($email && ! $patient->email) {
                $patient->update(['email' => $email]);
            }

            return $patient;
        }

        return static::create([
            'name' => $name, 'phone' => $phone, 'phone_key' => self::phoneKey($phone), 'email' => $email,
            'first_visit_on' => today(), 'first_visit_reason' => $reason,
        ]);
    }
}
