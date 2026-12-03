@extends('layouts.app')
@section('title', __('billing.title'))
@section('content')
@php
  $providerLabel = fn ($p) => $p === 'stripe' ? __('billing.provider_stripe') : ($p === 'paypal' ? 'PayPal' : null);
  $endsOn = $subscription && $subscription->cancel_at_period_end && $subscription->renews_at;
  $trialExpired = $subscription && $subscription->status === 'trialing' && ! $subscription->isActive();
  $trialDays = $subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at && ! $trialExpired ? max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))) : null;
  $planName = fn ($p) => \Illuminate\Support\Facades\Lang::has('billing.plan.'.$p) ? __('billing.plan.'.$p) : ucfirst((string) $p);
  $statusName = fn ($s) => \Illuminate\Support\Facades\Lang::has('billing.status.'.$s) ? __('billing.status.'.$s) : ucfirst((string) $s);
@endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('billing.title') }}</h1><p>{{ __('billing.subtitle') }}</p></div>
</div>

@if ($trialExpired)
  <div class="callout danger" data-animate data-trial-ended style="margin-bottom:18px"><x-icon name="lock" :size="20" /><div><b>{{ __('billing.trial_ended_title') }}</b> {{ __('billing.trial_ended_text') }}</div></div>
@elseif (session('subscription_expired'))
  <div class="callout danger" data-animate style="margin-bottom:18px"><x-icon name="lock" :size="20" /><div><b>{{ __('billing.expired_title') }}</b> {{ __('billing.expired_text') }}</div></div>
@endif

<div class="grid grid-main">
  <section class="card card-pad" data-animate style="--i:1">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:flex-start">
      <div>
        <span class="faint" style="font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase">{{ __('billing.current_plan') }}</span>
        <h2 style="font-size:22px;margin-top:4px">{{ $subscription ? $planName($subscription->plan) : __('billing.no_plan') }}</h2>
      </div>
      @if ($subscription)
        <span class="badge {{ $subscription->isActive() ? 'badge-success' : 'badge-warning' }}">{{ $trialExpired ? __('billing.status.trial_ended') : $statusName($subscription->status) }}</span>
      @endif
    </div>
    @if (! is_null($trialDays))
      <div class="mt-4">
        <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:8px"><span>{!! trans_choice('billing.trial_left', $trialDays, ['days' => '<b>'.\App\Support\Fmt::number($trialDays).'</b>']) !!}</span><span class="muted" data-trial-end>{{ __('billing.trial_ends', ['date' => \App\Support\Fmt::date($subscription->trial_ends_at)]) }}</span></div>
        <div class="progress"><span style="width:{{ min(100, max(4, (14 - $trialDays) / 14 * 100)) }}%"></span></div>
      </div>
    @endif
    @if ($trialExpired)
      <p class="muted mt-4" data-trial-end>{{ __('billing.trial_ended_on', ['date' => \App\Support\Fmt::date($subscription->trial_ends_at)]) }}</p>
    @endif
    @if ($subscription && $subscription->provider && $providerLabel($subscription->provider))
      <p class="muted mt-4" data-billing-provider>{{ __('billing.paying_with', ['provider' => $providerLabel($subscription->provider)]) }}</p>
    @endif
    @if ($endsOn)
      <p class="muted mt-4" data-billing-ends>{{ __('billing.ends_on', ['date' => \App\Support\Fmt::date($subscription->renews_at)]) }}</p>
    @elseif ($subscription?->renews_at)
      <p class="muted mt-4" data-billing-renews>{{ __('billing.renews', ['date' => \App\Support\Fmt::date($subscription->renews_at)]) }}</p>
    @endif
    @if ($subscription && $subscription->status === 'past_due')
      <div class="callout danger mt-4"><x-icon name="lock" :size="20" /><div>{{ __('billing.past_due_notice') }}</div></div>
    @endif
    @if ($subscription && $subscription->status === 'active' && ! $subscription->cancel_at_period_end)
      <form method="POST" action="{{ route('billing.cancel') }}" class="mt-4" data-confirm="{{ __('billing.cancel_confirm') }}" data-confirm-title="{{ __('billing.cancel_confirm_title') }}" data-confirm-label="{{ __('billing.cancel_confirm_label') }}">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">{{ __('billing.cancel_plan') }}</button>
      </form>
    @endif
    <div class="callout info mt-6"><x-icon name="shield" :size="20" /><div>{{ __('billing.payments_note', ['app' => 'Doclink']) }}</div></div>
  </section>

  <section class="card card-pad" data-animate style="--i:2">
    <h3>{{ __('billing.questions') }}</h3>
    <p class="muted mt-2 text-links">{!! __('billing.contact', ['email' => '<a class="card-link" href="mailto:mail@axcore.org">mail@axcore.org</a>', 'whatsapp' => '<a class="card-link" href="https://wa.me/393522011812" target="_blank" rel="noopener">+39 352 201 1812</a>']) !!}</p>
  </section>
</div>

@if (! $subscription || $subscription->status !== 'active' || $subscription->cancel_at_period_end)
  <div class="grid grid-2 mt-6">
    @foreach ([['monthly', $prices[0], false], ['yearly', $prices[1], true]] as $i => [$key, $price, $best])
      <form method="POST" action="{{ route('billing.subscribe') }}" class="card card-pad lift" data-animate style="--i:{{ $i + 3 }};{{ $best ? 'border-color:var(--indigo-300);box-shadow:var(--ring)' : '' }}">
        @csrf
        <input type="hidden" name="plan" value="{{ $key }}">
        <div style="display:flex;justify-content:space-between;align-items:center"><h3>{{ __('billing.plans.'.$key.'.name') }}</h3>@if ($best)<span class="badge badge-info plain">{{ __('billing.best_value') }}</span>@endif</div>
        <div style="font:600 36px/1.1 var(--font-display);margin-top:10px;letter-spacing:-.02em">{{ \Axcore\CoreSaas\Support\Currencies::format($price, $currency) }} <span class="muted" style="font:500 14px var(--font-body)">{{ __('billing.plans.'.$key.'.unit') }}</span></div>
        <p class="muted mt-2">{{ __('billing.plans.'.$key.'.text') }}</p>
        <ul style="margin:16px 0 20px;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;font-size:13.5px">
          @foreach (__('billing.features') as $f)
            <li style="display:flex;gap:8px;align-items:center"><span style="color:var(--green-700)"><x-icon name="check" :size="16" :stroke="2.4" /></span>{{ $f }}</li>
          @endforeach
        </ul>
        <div style="display:flex;flex-direction:column;gap:8px">
          <button type="submit" name="provider" value="stripe" class="btn {{ $best ? 'btn-primary' : 'btn-secondary' }} btn-block"><x-icon name="credit-card" :size="16" /> {{ __('billing.pay_card') }}</button>
          <button type="submit" name="provider" value="paypal" class="btn btn-secondary btn-block">{{ __('billing.pay_paypal') }}</button>
        </div>
        <p class="muted" style="font-size:12px;margin-top:10px">{{ __('billing.currency_note', ['currency' => $currency]) }}</p>
      </form>
    @endforeach
  </div>
@endif
@endsection
