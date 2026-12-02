<?php

namespace App\Providers;

use App\Models\Appointment;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        $version = (string) @filemtime(public_path('assets/app.css')).@filemtime(public_path('assets/app.js'));
        View::share('assetVersion', substr(md5($version), 0, 8));

        View::composer('layouts.app', function ($view) {
            $org = Tenant::current();
            $view->with([
                'subscription' => $org?->activeSubscription,
                'overdueCount' => $org ? Appointment::where('status', 'checked_in')->whereDate('starts_at', today())->count() : 0,
            ]);
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false));

            return (new MailMessage)
                ->subject(__('mail.reset.subject'))
                ->greeting(__('mail.hi', ['name' => $notifiable->name]))
                ->line(__('mail.reset.line1'))
                ->action(__('mail.reset.action'), $url)
                ->line(__('mail.reset.line2'))
                ->salutation(__('mail.reset.salutation'));
        });
    }
}
