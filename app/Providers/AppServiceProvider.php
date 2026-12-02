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
                ->subject('Reset your Doclink password')
                ->greeting('Hi '.$notifiable->name.',')
                ->line('We received a request to reset the password for your Doclink account.')
                ->action('Choose a new password', $url)
                ->line('This link expires in 60 minutes. If you did not ask for a reset, you can ignore this email.')
                ->salutation('The Doclink team, Axcore Solutions');
        });
    }
}
