<?php

namespace App\Models;

use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use BelongsToOrganization;

    public const METHODS = ['cash' => 'Cash', 'card' => 'Card at counter', 'bank_transfer' => 'Bank transfer', 'online' => 'Online payment'];
    public const WAIVE_REASONS = ['referral' => 'Referral patient', 'doctor_invited' => 'Invited by the doctor (report review)', 'follow_up' => 'Free follow-up', 'other' => 'Other'];

    protected $fillable = ['organization_id', 'appointment_id', 'patient_id', 'transaction_id', 'amount_cents', 'method', 'transaction_ref', 'bank_name', 'waived_reason', 'received_by'];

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
