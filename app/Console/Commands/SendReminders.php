<?php

namespace App\Console\Commands;

use App\Mail\ClinicMail;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/** Emails patients a reminder for appointments in the next 24 hours (cuts no-shows). */
class SendReminders extends Command
{
    protected $signature = 'doclink:send-reminders';

    protected $description = 'Email reminders for appointments starting within 24 hours';

    public function handle(): int
    {
        $sent = 0;
        Appointment::withoutGlobalScopes()->with('doctor.organization')->where('status', 'booked')->whereNull('reminded_at')->whereNotNull('email')
            ->whereBetween('starts_at', [now()->addHour(), now()->addHours(24)])->each(function (Appointment $a) use (&$sent) {
                try {
                    Mail::to($a->email)->sendNow(ClinicMail::reminder($a));
                    $a->update(['reminded_at' => now()]);
                    $sent++;
                } catch (\Throwable $e) {
                    report($e);
                }
            });
        $this->info("Sent {$sent} reminders.");

        return self::SUCCESS;
    }
}
