@extends('layouts.public')
@section('title', __('public.appt.title'))
@section('head')<meta name="robots" content="noindex, nofollow">@endsection
@section('content')
<div style="max-width:560px;margin:0 auto">
  @if (session('status'))<div class="callout info" style="margin-bottom:16px"><x-icon name="info" :size="18" /><div>{{ session('status') }}</div></div>@endif
  <section class="card card-pad" data-animate style="text-align:center">
    @php $done = in_array($a->status, ['booked', 'checked_in', 'completed']); @endphp
    <div style="width:70px;height:70px;border-radius:22px;display:grid;place-items:center;margin:0 auto 14px;background:{{ $done ? 'var(--green-50)' : 'var(--red-50)' }};color:{{ $done ? 'var(--green-700)' : 'var(--red-600)' }}"><x-icon :name="$done ? 'check' : 'x'" :size="34" :stroke="2.6" /></div>
    <h1 style="font-size:22px">{{ $a->status === 'cancelled' ? __('public.appt.cancelled') : ($a->status === 'completed' ? __('public.appt.completed') : __('public.appt.confirmed')) }}</h1>
    <p class="muted mt-1">{{ __('public.appt.look_forward', ['name' => $a->name]) }}</p>
    <dl class="dl mt-6" style="text-align:left;background:var(--ink-50);padding:16px 18px;border-radius:14px">
      <dt>{{ __('public.appt.when') }}</dt><dd>{{ __('public.appt.date_at', ['date' => \App\Support\Fmt::shortLongDate($a->starts_at), 'time' => \App\Support\Fmt::time($a->starts_at)]) }}</dd>
      <dt>{{ __('common.doctor') }}</dt><dd>{{ $doctor->name }}</dd>
      <dt>{{ __('common.type_label') }}</dt><dd>{{ __('common.type.'.($a->type === 'online' ? 'online' : 'clinic')) }}</dd>
      <dt>{{ __('public.appt.where') }}</dt><dd>{{ $a->type === 'online' ? __('public.appt.link_later') : $org->name.($org->address ? ', '.$org->address : '') }}</dd>
      @if ($a->fee_cents)<dt>{{ __('public.appt.fee') }}</dt><dd>{{ __('public.appt.fee_value', ['amount' => \App\Support\Money::format($a->fee())]) }}</dd>@endif
    </dl>
    @if ($a->isActive())
      <div style="margin-top:20px"><span class="label" style="display:block;margin-bottom:10px">{{ __('public.appt.add_calendar') }}</span>
        <div class="page-actions" style="justify-content:center">
          <a class="btn btn-secondary" href="{{ $google }}" target="_blank" rel="noopener"><x-icon name="calendar" :size="16" /> Google</a>
          <a class="btn btn-secondary" href="{{ $outlook }}" target="_blank" rel="noopener"><x-icon name="calendar" :size="16" /> Outlook</a>
          <a class="btn btn-secondary" href="{{ route('appointments.public.ics', $a->token) }}"><x-icon name="download" :size="16" /> Apple / .ics</a>
        </div></div>
      @if ($a->status === 'booked' && $a->starts_at->gt(now()->addHour()))
        <form method="POST" action="{{ route('appointments.public.cancel', $a->token) }}" class="mt-6" data-confirm="{{ __('public.appt.cancel_confirm') }}" data-confirm-title="{{ __('public.appt.cancel_title') }}" data-confirm-label="{{ __('public.appt.cancel_label') }}">
          @csrf<button class="btn btn-ghost btn-sm" type="submit" style="color:var(--red-600)">{{ __('public.appt.cancel_label') }}</button>
        </form>
      @endif
    @endif
    <p class="mt-6"><a class="card-link" href="{{ route('doctor.public', $doctor->slug) }}">{{ __('public.appt.book_another') }} <x-icon name="arrow-right" :size="15" /></a></p>
  </section>
</div>
@endsection
