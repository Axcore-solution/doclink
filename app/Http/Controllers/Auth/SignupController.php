<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\TrialMail;
use App\Services\ClinicProvisioner;
use Axcore\CoreSaas\Support\Currencies;
use Axcore\CoreSaas\Support\Geo;
use Axcore\CoreSaas\Support\Locales;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Self-serve signup: creates a clinic with a 14-day, full-access trial and signs the owner in. */
class SignupController extends Controller
{
    private const DISPOSABLE = ['mailinator.com', 'guerrillamail.com', '10minutemail.com', 'tempmail.com', 'yopmail.com', 'trashmail.com', 'getnada.com', 'sharklasers.com'];

    public function show(): View
    {
        // The time-trap token: signed with the app key so a bot cannot forge an old timestamp.
        return view('auth.signup', ['trap' => Crypt::encryptString((string) time())]);
    }

    public function store(Request $request, ClinicProvisioner $provisioner): RedirectResponse
    {
        // Bots: a filled honeypot or a form posted in under 2 seconds creates nothing.
        if ($request->filled('website') || ! $this->humanSpeed((string) $request->input('_trap'))) {
            return redirect()->route('signup')->withInput($request->except('password'))->withErrors(['email' => __('guest.signup.err_trap')]);
        }

        $clean = fn (?string $v) => trim(preg_replace('/\s+/u', ' ', strip_tags((string) $v)));
        $request->merge([
            'business_name' => $clean($request->input('business_name')),
            'name' => $clean($request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', function ($attr, $value, $fail) {
                if (in_array(substr(strrchr($value, '@') ?: '', 1), self::DISPOSABLE, true)) {
                    $fail(__('guest.signup.err_disposable'));
                }
            }, 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+().\s-]{5,40}$/'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'is_doctor' => ['nullable', 'boolean'],
            'terms' => ['accepted'],
        ], [
            'email.unique' => __('guest.signup.err_exists'),
            'terms.accepted' => __('guest.signup.err_terms'),
            'phone.regex' => __('guest.signup.err_phone'),
        ], [
            'business_name' => __('guest.signup.clinic_name'),
            'name' => __('guest.signup.your_name'),
        ]);

        $currency = Currencies::normalize($request->attributes->get('display_currency') ?? Geo::currencyFor(Geo::country($request)));
        $name = $data['name'];

        try {
            $result = $provisioner->create($data['business_name'], $name, $data['email'], $data['password'], [
                'currency' => $currency,
                'locale' => Locales::current(),
                'phone' => $data['phone'] ?? null,
                'doctor' => $request->boolean('is_doctor'),
                'doctor_name' => preg_match('/^(dr|dott|dr\.ssa)\.?\s/i', $name) ? $name : 'Dr. '.$name,
            ]);
        } catch (QueryException $e) {
            // a parallel signup with the same email slipped past the unique rule: same friendly message
            throw ValidationException::withMessages(['email' => __('guest.signup.err_exists')]);
        }

        $org = $result['organization'];
        $user = $result['user'];
        $ends = $org->activeSubscription()->value('trial_ends_at');
        $endsAt = $ends ? Carbon::parse($ends) : now()->addDays(ClinicProvisioner::TRIAL_DAYS);

        $this->notify($org, $user, $endsAt, $request, $data['timezone'] ?? null);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', __('guest.signup.welcome', ['clinic' => $org->name]));
    }

    private function humanSpeed(string $token): bool
    {
        try {
            $t = (int) Crypt::decryptString($token);
        } catch (DecryptException) {
            return false;
        }

        return time() - $t >= 2;
    }

    /** Welcome email to the owner, and a heads-up to Axcore. Mail problems never break signup. */
    private function notify($org, $user, $endsAt, Request $request, ?string $tz): void
    {
        try {
            Mail::to($user->email)->sendNow(TrialMail::welcome($org, $user->name, $endsAt));
        } catch (\Throwable $e) {
            report($e);
        }

        if (str_ends_with($user->email, '@axcore-e2e.test')) {
            return;
        }
        try {
            $tz = in_array($tz, \DateTimeZone::listIdentifiers(), true) ? $tz : 'UTC';
            $lines = [
                'A new Doclink free trial started.', '',
                'Product: Doclink', 'Business: '.$org->name, 'Owner: '.$user->name, 'Email: '.$user->email, 'Phone: '.($org->phone ?: '-'),
                'Country: '.(Geo::country($request) ?: '-'), 'Currency: '.$org->currency, 'Timezone: '.$tz, 'Trial ends: '.$endsAt->toDateTimeString().' UTC',
            ];
            Mail::raw(implode("\n", $lines), fn ($m) => $m->to(config('mail.demo_requests_to', 'perfect.fahad@gmail.com'))->subject('New Doclink trial: '.$org->name));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
