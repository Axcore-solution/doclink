<?php

namespace App\Console\Commands;

use App\Mail\TrialMail;
use App\Models\User;
use Axcore\CoreSaas\Models\PlanSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/** Emails the owner 3 days before the trial ends and again when it has ended. Safe to run daily: each reminder is sent once. */
class TrialReminders extends Command
{
    protected $signature = 'doclink:trial-reminders {--org= : Only this organization id}';

    protected $description = 'Email trial owners 3 days before the trial ends and when it has ended';

    public function handle(): int
    {
        $sent = 0;
        PlanSubscription::with('organization')->where('status', 'trialing')->whereNotNull('trial_ends_at')
            ->whereBetween('trial_ends_at', [now()->subDays(3), now()->addDays(3)])
            ->when($this->option('org'), fn ($q, $id) => $q->where('organization_id', $id))
            ->each(function (PlanSubscription $sub) use (&$sent) {
                $kind = $sub->trial_ends_at->isFuture() ? '3d' : 'ended';
                $org = $sub->organization;
                if (! $org || DB::table('trial_reminders')->where('organization_id', $org->id)->where('kind', $kind)->exists()) {
                    return;
                }
                // a paid-up org never gets "trial" mail (a newer active subscription exists)
                if (PlanSubscription::where('organization_id', $org->id)->where('status', 'active')->exists()) {
                    return;
                }
                $owner = User::withoutGlobalScopes()->where('organization_id', $org->id)->role('owner')->orderBy('id')->first();
                if (! $owner) {
                    return;
                }
                try {
                    // E2E data never gets real mail, but is still marked so the idempotency can be tested
                    if (! str_ends_with(strtolower($owner->email), '@axcore-e2e.test')) {
                        Mail::to($owner->email)->sendNow(TrialMail::reminder($org, $owner->name, $sub->trial_ends_at, $kind));
                    }
                    DB::table('trial_reminders')->insertOrIgnore(['organization_id' => $org->id, 'kind' => $kind, 'sent_at' => now()]);
                    $sent++;
                } catch (\Throwable $e) {
                    report($e);
                }
            });
        $this->info("Sent {$sent} trial reminders.");

        return self::SUCCESS;
    }
}
