@extends('layouts.app')
@section('title', 'Billing')
@section('content')
@php
  $trialDays = $subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at ? max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))) : null;
@endphp
<div class="page-head" data-animate>
  <div><h1>Billing</h1><p>Your Doclink plan. One flat price, everything included.</p></div>
</div>

@if (session('subscription_expired'))
  <div class="callout danger" data-animate style="margin-bottom:18px"><x-icon name="lock" :size="20" /><div><b>Your plan has ended.</b> Choose a plan below to keep using Doclink. Your data is safe.</div></div>
@endif

<div class="grid grid-main">
  <section class="card card-pad" data-animate style="--i:1">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:flex-start">
      <div>
        <span class="faint" style="font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase">Current plan</span>
        <h2 style="font-size:22px;margin-top:4px">{{ $subscription ? ucfirst($subscription->plan) : 'No active plan' }}</h2>
      </div>
      @if ($subscription)
        <span class="badge {{ $subscription->isActive() ? 'badge-success' : 'badge-warning' }}">{{ $subscription->status === 'trialing' ? 'Trial' : ucfirst($subscription->status) }}</span>
      @endif
    </div>
    @if (! is_null($trialDays))
      <div class="mt-4">
        <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:8px"><span><b>{{ $trialDays }} days</b> left in your trial</span><span class="muted">ends {{ $subscription->trial_ends_at->format('M j, Y') }}</span></div>
        <div class="progress"><span style="width:{{ min(100, max(4, (14 - $trialDays) / 14 * 100)) }}%"></span></div>
      </div>
    @endif
    @if ($subscription?->renews_at)
      <p class="muted mt-4">Next renewal on {{ $subscription->renews_at->format('M j, Y') }}.</p>
    @endif
    @if ($subscription && $subscription->status === 'active')
      <form method="POST" action="{{ route('billing.cancel') }}" class="mt-4" data-confirm="Your plan stays active until the end of the current period, then stops renewing." data-confirm-title="Cancel your plan?" data-confirm-label="Cancel plan">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">Cancel plan</button>
      </form>
    @endif
    <div class="callout info mt-6"><x-icon name="shield" :size="20" /><div>Payments are handled securely by <b>PayPal</b>. Doclink never sees or stores your card details.</div></div>
  </section>

  <section class="card card-pad" data-animate style="--i:2">
    <h3>Questions about billing?</h3>
    <p class="muted mt-2">Write to <a class="card-link" href="mailto:mail@axcore.org">mail@axcore.org</a> or message Axcore Solutions on WhatsApp at <a class="card-link" href="https://wa.me/393522011812" target="_blank" rel="noopener">+39 352 201 1812</a>.</p>
  </section>
</div>

@if (! $subscription || $subscription->status !== 'active')
  <div class="grid grid-2 mt-6">
    @foreach ([['monthly', 'Monthly', 29, 'per month', 'Pay month to month, cancel any time.', false], ['yearly', 'Yearly', 299, 'per year', 'Same everything, billed once a year. Two months free.', true]] as $i => [$key, $name, $price, $unit, $text, $best])
      <form method="POST" action="{{ route('billing.subscribe') }}" class="card card-pad lift" data-animate style="--i:{{ $i + 3 }};{{ $best ? 'border-color:var(--indigo-300);box-shadow:var(--ring)' : '' }}">
        @csrf
        <input type="hidden" name="plan" value="{{ $key }}">
        <div style="display:flex;justify-content:space-between;align-items:center"><h3>{{ $name }}</h3>@if ($best)<span class="badge badge-info plain">Best value</span>@endif</div>
        <div style="font:600 36px/1.1 var(--font-display);margin-top:10px;letter-spacing:-.02em">${{ $price }} <span class="muted" style="font:500 14px var(--font-body)">{{ $unit }}</span></div>
        <p class="muted mt-2">{{ $text }}</p>
        <ul style="margin:16px 0 20px;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;font-size:13.5px">
          @foreach (['Unlimited doctors, patients and appointments', 'Public booking page for every doctor', 'Prescriptions, patient files and cards with QR', 'Accounting, reports and CSV, PDF, print exports'] as $f)
            <li style="display:flex;gap:8px;align-items:center"><span style="color:var(--green-700)"><x-icon name="check" :size="16" :stroke="2.4" /></span>{{ $f }}</li>
          @endforeach
        </ul>
        <button type="submit" class="btn {{ $best ? 'btn-primary' : 'btn-secondary' }} btn-block">Subscribe with PayPal</button>
      </form>
    @endforeach
  </div>
@endif
@endsection
