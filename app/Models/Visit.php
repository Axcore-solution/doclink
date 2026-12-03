<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Visit extends Model
{
    use BelongsToOrganization, LogsActivity;

    protected $fillable = ['organization_id', 'patient_id', 'doctor_id', 'appointment_id', 'visited_on', 'type', 'complaint', 'diagnosis', 'notes', 'advice', 'follow_up_on', 'status', 'completed_at'];

    protected $casts = ['visited_on' => 'date', 'follow_up_on' => 'date', 'completed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::VISIT));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['complaint', 'diagnosis', 'advice', 'status'])->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class)->orderBy('sort');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PatientDocument::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
