@extends('layouts.public')
@section('title', 'Your appointment')
@section('head')<meta name="robots" content="noindex, nofollow">@endsection
@section('content')
<div style="max-width:560px;margin:0 auto">
  @if (session('status'))<div class="callout info" style="margin-bottom:16px"><x-icon name="info" :size="18" /><div>{{ session('status') }}</div></div>@endif
  <section class="card card-pad" data-animate style="text-align:center">
    @php $done = in_array($a->status, ['booked', 'checked_in', 'completed']); @endphp
    <div style="width:70px;height:70px;border-radius:22px;display:grid;place-items:center;margin:0 auto 14px;background:{{ $done ? 'var(--green-50)' : 'var(--red-50)' }};color:{{ $done ? 'var(--green-700)' : 'var(--red-600)' }}"><x-icon :name="$done ? 'check' : 'x'" :size="34" :stroke="2.6" /></div>
    <h1 style="font-size:22px">{{ $a->status === 'cancelled' ? 'Appointment cancelled' : ($a->status === 'completed' ? 'Visit completed' : 'Appointment confirmed') }}</h1>
    <p class="muted mt-1">{{ $a->name }}, we look forward to seeing you.</p>
    <dl class="dl mt-6" style="text-align:left;background:var(--ink-50);padding:16px 18px;border-radius:14px">
      <dt>When</dt><dd>{{ $a->starts_at->format('D, M j, Y') }} at {{ $a->starts_at->format('g:i A') }}</dd>
      <dt>Doctor</dt><dd>{{ $doctor->name }}</dd>
      <dt>Type</dt><dd>{{ $a->type === 'online' ? 'Online consultation' : 'In clinic' }}</dd>
      <dt>Where</dt><dd>{{ $a->type === 'online' ? 'We will send you the link' : $org->name.($org->address ? ', '.$org->address : '') }}</dd>
      @if ($a->fee_cents)<dt>Fee</dt><dd>{{ \App\Support\Money::format($a->fee()) }}, paid at the clinic</dd>@endif
    </dl>
    @if ($a->isActive())
      <div style="margin-top:20px"><span class="label" style="display:block;margin-bottom:10px">Add to your calendar</span>
        <div class="page-actions" style="justify-content:center">
          <a class="btn btn-secondary" href="{{ $google }}" target="_blank" rel="noopener"><x-icon name="calendar" :size="16" /> Google</a>
          <a class="btn btn-secondary" href="{{ $outlook }}" target="_blank" rel="noopener"><x-icon name="calendar" :size="16" /> Outlook</a>
          <a class="btn btn-secondary" href="{{ route('appointments.public.ics', $a->token) }}"><x-icon name="download" :size="16" /> Apple / .ics</a>
        </div></div>
      @if ($a->status === 'booked' && $a->starts_at->gt(now()->addHour()))
        <form method="POST" action="{{ route('appointments.public.cancel', $a->token) }}" class="mt-6" data-confirm="Your slot will be released for other patients." data-confirm-title="Cancel this appointment?" data-confirm-label="Cancel appointment">
          @csrf<button class="btn btn-ghost btn-sm" type="submit" style="color:var(--red-600)">Cancel appointment</button>
        </form>
      @endif
    @endif
    <p class="mt-6"><a class="card-link" href="{{ route('doctor.public', $doctor->slug) }}">Book another time <x-icon name="arrow-right" :size="15" /></a></p>
  </section>
</div>
@endsection
