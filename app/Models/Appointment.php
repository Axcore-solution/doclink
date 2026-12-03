<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use BelongsToOrganization;

    protected $fillable = [
        'organization_id', 'doctor_id', 'patient_id', 'token', 'name', 'phone', 'phone_key', 'email', 'starts_at', 'ends_at', 'type', 'reason',
        'source', 'locale', 'status', 'fee_cents', 'paid', 'checked_in_at', 'reminded_at',
    ];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'checked_in_at' => 'datetime', 'reminded_at' => 'datetime', 'paid' => 'boolean'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::APPOINTMENT));
        static::creating(function (Appointment $a) {
            $a->token = $a->token ?: Str::random(32);
            $a->phone_key = $a->phone_key ?: Patient::phoneKey($a->phone);
        });
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit(): HasOne
    {
        return $this->hasOne(Visit::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function fee(): float
    {
        return $this->fee_cents / 100;
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['booked', 'checked_in'], true);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            'completed' => 'success', 'checked_in' => 'info', 'cancelled', 'no_show' => 'neutral', default => 'warning',
        };
    }

    public function statusLabel(): string
    {
        return \Illuminate\Support\Facades\Lang::has('common.status.'.$this->status) ? __('common.status.'.$this->status) : ucfirst($this->status);
    }
}
