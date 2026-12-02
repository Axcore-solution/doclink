<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\User;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\PlanSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/** Onboards a clinic after a demo (there is no public self-serve signup). */
class CreateClinic extends Command
{
    protected $signature = 'doclink:create-clinic {name : Clinic name} {email : Owner email} {--trial-days=14} {--password=} {--doctor : Also create a doctor profile (and public page) for the owner}';

    protected $description = 'Create a clinic organization and its owner login';

    public function handle(): int
    {
        $name = $this->argument('name');
        $email = $this->argument('email');

        if (User::where('email', $email)->exists()) {
            $this->error("A user with email {$email} already exists.");

            return self::FAILURE;
        }

        $org = Organization::create(['name' => $name, 'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)), 'billing_email' => $email, 'currency' => 'USD', 'brand_color' => '#0f8f80']);
        PlanSubscription::create(['organization_id' => $org->id, 'plan' => 'monthly', 'status' => 'trialing', 'trial_ends_at' => now()->addDays((int) $this->option('trial-days'))]);

        $password = $this->option('password') ?: Str::password(12, symbols: false);
        $user = User::create(['organization_id' => $org->id, 'name' => $name.' Owner', 'email' => $email, 'password' => $password]);
        $user->assignRole(Role::findOrCreate('owner', 'web'));
        Role::findOrCreate('doctor', 'web');
        Role::findOrCreate('reception', 'web');

        if ($this->option('doctor')) {
            Doctor::create([
                'organization_id' => $org->id, 'user_id' => $user->id, 'name' => 'Dr. '.$name, 'slug' => Doctor::uniqueSlug($name), 'specialty' => 'General practice',
                'slot_minutes' => 20, 'accepts_clinic' => true, 'working_hours' => \App\Http\Controllers\DoctorController::defaultHours(),
            ]);
        }

        $this->info("Clinic '{$name}' created (id {$org->id}). Login: {$email}  Password: {$password}");

        return self::SUCCESS;
    }
}
