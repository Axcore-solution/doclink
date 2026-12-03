<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientDocument extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['organization_id', 'patient_id', 'visit_id', 'title', 'path', 'mime', 'size', 'uploaded_by'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::DOCUMENT));
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function sizeLabel(): string
    {
        return $this->size >= 1048576 ? round($this->size / 1048576, 1).' MB' : max(1, round($this->size / 1024)).' KB';
    }
}
