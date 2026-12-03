<?php

namespace App\Console\Commands;

use App\Services\ClinicProvisioner;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/** Admin onboarding of a clinic (self-serve signup uses the same ClinicProvisioner). */
class CreateClinic extends Command
{
    protected $signature = 'doclink:create-clinic {name : Clinic name} {email : Owner email} {--trial-days=14} {--password=} {--doctor : Also create a doctor profile (and public page) for the owner}';

    protected $description = 'Create a clinic organization and its owner login';

    public function handle(ClinicProvisioner $provisioner): int
    {
        $name = $this->argument('name');
        $email = $this->argument('email');

        if (User::where('email', $email)->exists()) {
            $this->error("A user with email {$email} already exists.");

            return self::FAILURE;
        }

        $password = $this->option('password') ?: Str::password(12, symbols: false);
        $result = $provisioner->create($name, $name.' Owner', $email, $password, ['trial_days' => (int) $this->option('trial-days'), 'doctor' => (bool) $this->option('doctor')]);
        $org = $result['organization'];

        $this->info("Clinic '{$name}' created (id {$org->id}). Login: {$email}  Password: {$password}");

        return self::SUCCESS;
    }
}
