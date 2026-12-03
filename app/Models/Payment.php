<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use BelongsToOrganization;

    public const METHODS = ['cash' => 'Cash', 'card' => 'Card at counter', 'bank_transfer' => 'Bank transfer', 'online' => 'Online payment'];
    public const WAIVE_REASONS = ['referral' => 'Referral patient', 'doctor_invited' => 'Invited by the doctor (report review)', 'follow_up' => 'Free follow-up', 'other' => 'Other'];

    /** Translated labels for the constants above (use these in views, exports and PDFs). */
    public static function methodLabels(): array
    {
        return collect(array_keys(self::METHODS))->mapWithKeys(fn ($k) => [$k => __('common.method.'.$k)])->all();
    }

    public static function waiveLabels(): array
    {
        return collect(array_keys(self::WAIVE_REASONS))->mapWithKeys(fn ($k) => [$k => __('common.waive.'.$k)])->all();
    }

    public static function methodLabel(?string $k): string
    {
        return isset(self::METHODS[(string) $k]) ? __('common.method.'.$k) : (string) $k;
    }

    public static function waiveLabel(?string $k): string
    {
        return isset(self::WAIVE_REASONS[(string) $k]) ? __('common.waive.'.$k) : __('common.waive.other');
    }

    protected $fillable = ['organization_id', 'appointment_id', 'patient_id', 'transaction_id', 'amount_cents', 'method', 'transaction_ref', 'bank_name', 'waived_reason', 'received_by'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::PAYMENT));
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function amount(): float
    {
        return $this->amount_cents / 100;
    }

    public function isWaived(): bool
    {
        return $this->amount_cents === 0;
    }
}
