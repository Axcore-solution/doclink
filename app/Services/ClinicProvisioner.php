<?php

namespace App\Services;

use App\Http\Controllers\DoctorController;
use App\Models\Doctor;
use App\Models\User;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\PlanSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * The one place that creates a clinic: organization, trial subscription, owner login with the owner role,
 * the standard roles, and (optionally) the owner's own doctor profile with a public booking page.
 * Used by the admin command (doclink:create-clinic) and by self-serve signup, so both give identical defaults.
 */
class ClinicProvisioner
{
    public const TRIAL_DAYS = 14;

    /**
     * @param  array{currency?: string, locale?: string, trial_days?: int, doctor?: bool, doctor_name?: string, phone?: string}  $options
     * @return array{organization: Organization, user: User, doctor: ?Doctor}
     */
    public function create(string $clinicName, string $ownerName, string $email, string $password, array $options = []): array
    {
        return DB::transaction(function () use ($clinicName, $ownerName, $email, $password, $options) {
            $org = Organization::create(array_filter([
                'name' => $clinicName,
                'slug' => $this->uniqueSlug($clinicName),
                'billing_email' => $email,
                'currency' => $options['currency'] ?? 'USD',
                'locale' => $options['locale'] ?? null,
                'phone' => $options['phone'] ?? null,
                'brand_color' => '#0f8f80',
            ], fn ($v) => $v !== null));

            PlanSubscription::create([
                'organization_id' => $org->id, 'plan' => 'monthly', 'status' => 'trialing',
                'trial_ends_at' => now()->addDays((int) ($options['trial_days'] ?? self::TRIAL_DAYS)),
            ]);

            $user = User::create(['organization_id' => $org->id, 'name' => $ownerName, 'email' => $email, 'password' => $password]);
            $user->assignRole(Role::findOrCreate('owner', 'web'));
            Role::findOrCreate('doctor', 'web');
            Role::findOrCreate('reception', 'web');

            $doctor = null;
            if (! empty($options['doctor'])) {
                $docName = $options['doctor_name'] ?? 'Dr. '.$clinicName;
                $doctor = Doctor::create([
                    'organization_id' => $org->id, 'user_id' => $user->id, 'name' => $docName, 'slug' => Doctor::uniqueSlug($docName), 'specialty' => 'General practice',
                    'slot_minutes' => 20, 'accepts_clinic' => true, 'working_hours' => DoctorController::defaultHours(),
                ]);
            }

            return ['organization' => $org, 'user' => $user, 'doctor' => $doctor];
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'clinic';
        do {
            $slug = Str::limit($base, 40, '').'-'.Str::lower(Str::random(4));
        } while (Organization::where('slug', $slug)->exists());

        return $slug;
    }
}
