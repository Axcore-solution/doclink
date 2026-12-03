<?php

namespace App\Models;

use Axcore\CoreSaas\Models\Organization;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'organization_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    private ?bool $doctorOnly = null;

    private ?int $scopedDoctor = null;

    /** A doctor login: sees only the records of their own doctor profile (owners and reception are never restricted). */
    public function isDoctorOnly(): bool
    {
        return $this->doctorOnly ??= $this->hasRole('doctor') && ! $this->hasRole(['owner', 'reception']);
    }

    /** Doctor profile id a doctor login is confined to (0 = no profile linked, sees nothing); null = unrestricted. */
    public function scopedDoctorId(): ?int
    {
        if (! $this->isDoctorOnly()) {
            return null;
        }

        return $this->scopedDoctor ??= (int) (Doctor::withoutGlobalScopes()->where('user_id', $this->id)->value('id') ?? 0);
    }

    public function doctorProfile(): ?Doctor
    {
        return Doctor::withoutGlobalScopes()->where('user_id', $this->id)->first();
    }
}
