@extends('layouts.app')
@section('title', __('app.nav.dashboard'))
@section('content')
@php
  $money = fn ($v) => \App\Support\Money::format($v);
  $dec = \Axcore\CoreSaas\Support\Currencies::ALL[\App\Support\Fmt::currency()][3];
@endphp

<section class="hero-banner" data-animate>
  <div class="hero-row">
    <div>
      <h1>{{ $greeting }}, {{ $firstName }}</h1>
      <p>{{ __('dashboard.today_at', ['date' => \App\Support\Fmt::longDate(now()), 'org' => $org->name]) }}</p>
      <div class="hero-chips">
        <span class="hero-chip"><span class="dot"></span>{{ trans_choice('dashboard.chip.appointments', $today->count(), ['count' => $today->count()]) }}</span>
        <span class="hero-chip"><span class="dot {{ $waiting ? 'red' : '' }}"></span>{{ __('dashboard.chip.waiting', ['count' => $waiting]) }}</span>
        <span class="hero-chip"><span class="dot"></span>{{ __('dashboard.chip.upcoming', ['count' => $upcoming]) }}</span>
      </div>
    </div>
    <div class="page-actions">
      <a href="{{ route('appointments.create') }}" class="btn btn-teal"><x-icon name="calendar" :size="17" /> {{ __('dashboard.book_appointment') }}</a>
      <a href="{{ route('appointments.index') }}" class="btn hero-ghost"><x-icon name="users" :size="17" /> {{ __('dashboard.todays_list') }}</a>
    </div>
  </div>
</section>

@if ($isOwner && ($doctors->isEmpty() || ! $hasLogo))
  <section class="card card-pad" data-animate style="--i:1;margin-bottom:18px">
    <h3>{{ __('dashboard.setup.title') }}</h3>
    <div class="grid grid-3 mt-4">
      <a href="{{ route('settings.edit') }}" class="qa"><span class="icon-chip {{ $hasLogo ? 'green' : '' }}"><x-icon :name="$hasLogo ? 'check' : 'image'" :size="18" /></span>{{ __('dashboard.setup.logo') }}</a>
      <a href="{{ route('doctors.create') }}" class="qa"><span class="icon-chip {{ $doctors->count() ? 'green' : '' }}"><x-icon :name="$doctors->count() ? 'check' : 'user-check'" :size="18" /></span>{{ __('dashboard.setup.doctor') }}</a>
      <a href="{{ route('appointments.create') }}" class="qa"><span class="icon-chip"><x-icon name="calendar" :size="18" /></span>{{ __('dashboard.setup.first') }}</a>
    </div>
  </section>
@endif

@if ($isDoctor)
  <section class="card card-pad" data-animate style="--i:1;margin-bottom:18px">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
      <span class="icon-chip"><x-icon name="clock" :size="18" /></span>
      <div style="flex:1;min-width:200px">
        <div class="sb-note">{{ __('dashboard.doctor.next') }}</div>
        @if ($next)
          <b style="font:600 16px var(--font-display)">{{ \App\Support\Fmt::time($next->starts_at) }} · {{ $next->name }}</b>
          <div class="muted" style="font-size:13px">{{ $next->starts_at->isToday() ? __('appointments.index.today') : \App\Support\Fmt::weekday($next->starts_at).', '.\App\Support\Fmt::dayMonth($next->starts_at) }}{{ $next->reason ? ' · '.$next->reason : '' }}</div>
        @else
          <b>{{ __('dashboard.doctor.next_none') }}</b>
        @endif
      </div>
      @if ($next && $next->visit)<a class="btn btn-primary" href="{{ route('visits.edit', $next->visit) }}"><x-icon name="edit" :size="17" /> {{ __('dashboard.doctor.open_visit') }}</a>@elseif ($next)<span class="badge plain badge-warning">{{ __('dashboard.doctor.awaiting') }}</span>@endif
    </div>
    <p class="sb-note" style="margin-top:10px">{{ __('dashboard.doctor.scope') }}</p>
  </section>
@endif

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi :label="__('dashboard.kpi.today')" :value="$today->count()" icon="calendar" tone="indigo" :i="1" :href="route('appointments.index')" :hint="__('dashboard.hint.waiting', ['count' => $waiting])" />
  <x-kpi :label="$isDoctor ? __('dashboard.doctor.my_patients') : __('dashboard.kpi.patients')" :value="$patientsTotal" icon="users" tone="teal" :i="2" :href="route('patients.index')" :hint="__('dashboard.hint.new', ['count' => $newPatients])" />
  @if ($isOwner)
    <x-kpi :label="__('dashboard.kpi.revenue')" :value="$revThis" :money="true" :decimals="$dec" icon="dollar" tone="green" :i="3" :delta="$revDelta" :href="route('accounting.index')" />
    <x-kpi :label="__('dashboard.kpi.net')" :value="$netThis" :money="true" :decimals="$dec" icon="wallet" :tone="$netThis >= 0 ? 'indigo' : 'red'" :i="4" :hint="__('dashboard.hint.expenses', ['amount' => $money($expThis)])" :href="route('accounting.report')" />
  @else
    <x-kpi :label="__('dashboard.kpi.upcoming')" :value="$upcoming" icon="hourglass" tone="amber" :i="3" :hint="__('dashboard.hint.upcoming')" />
    @if ($isDoctor)
      <x-kpi :label="__('dashboard.doctor.done_today')" :value="$doneToday" icon="check-circle" tone="green" :i="4" />
    @else
      <x-kpi :label="__('dashboard.kpi.doctors')" :value="$doctors->count()" icon="user-check" tone="green" :i="4" :href="route('doctors.index')" />
    @endif
  @endif
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:5">
    <div class="card-head"><div><h3>{{ __('dashboard.schedule.title') }}</h3><p>{{ __('dashboard.schedule.sub') }}</p></div><a href="{{ route('appointments.index') }}" class="card-link">{{ __('dashboard.schedule.full_list') }} <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($today as $a)
        <div class="list-item">
          <div style="width:62px;font:600 14px var(--font-display);flex:none">{{ \App\Support\Fmt::time($a->starts_at) }}</div>
          <x-avatar :name="$a->name" size="sm" />
          <div class="grow"><b>{{ $a->name }}</b><small>{{ $a->doctor->name }} · {{ __('common.type_short.'.($a->type === 'online' ? 'online' : 'clinic')) }}{{ $a->reason ? ' · '.$a->reason : '' }}</small></div>
          <x-appt-status :a="$a" />
          @if ($isDoctor)
            @if ($a->visit && $a->status !== 'cancelled')
              <a class="btn btn-primary btn-sm" href="{{ route('visits.edit', $a->visit) }}">{{ __('dashboard.doctor.open_visit') }}</a>
            @elseif ($a->status === 'booked')
              <span class="badge plain badge-neutral">{{ __('dashboard.doctor.awaiting') }}</span>
            @endif
          @elseif ($a->status === 'booked')
            <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}">{{ __('dashboard.schedule.check_in') }}</a>
          @elseif ($a->status === 'checked_in' && $a->patient_id)
            <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $a->patient_id) }}">{{ __('dashboard.schedule.open') }}</a>
          @endif
        </div>
      @empty
        <x-empty-state icon="calendar" :title="__('dashboard.schedule.empty_title')" :text="__('dashboard.schedule.empty_text')"><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('dashboard.book_appointment') }}</a></x-empty-state>
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>{{ __('dashboard.visits.title') }}</h3><p>{{ __('dashboard.visits.sub') }}</p></div></div>
    <div class="card-body"><x-bar-chart :money="false" :height="230" :labels="$chart['labels']" :series="[['name' => __('dashboard.visits.series'), 'color' => '#14a392', 'values' => $chart['visits']]]" /></div>
  </section>
</div>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:7">
    <div class="card-head"><div><h3>{{ __('dashboard.booking.title') }}</h3><p>{{ __('dashboard.booking.sub') }}</p></div></div>
    <div class="list">
      @forelse ($doctors as $d)
        <div class="list-item">
          @if ($d->photoUrl())<img src="{{ $d->photoUrl() }}" alt="" style="width:36px;height:36px;border-radius:11px;object-fit:cover">@else<x-avatar :name="$d->name" size="sm" />@endif
          <div class="grow"><b>{{ $d->name }}</b><small>{{ route('doctor.public', $d->slug) }}</small></div>
          <a class="btn btn-secondary btn-sm" href="{{ route('doctor.public', $d->slug) }}" target="_blank" rel="noopener">{{ __('dashboard.booking.open') }} <x-icon name="external" :size="14" /></a>
        </div>
      @empty
        <x-empty-state icon="user-check" :title="__('dashboard.booking.empty_title')" :text="__('dashboard.booking.empty_text')"><a class="btn btn-primary" href="{{ route('doctors.create') }}">{{ __('dashboard.booking.add_doctor') }}</a></x-empty-state>
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:8">
    <div class="card-head"><div><h3>{{ __('dashboard.recent.title') }}</h3></div><a href="{{ route('patients.index') }}" class="card-link">{{ __('dashboard.recent.all') }} <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($recentPatients as $p)
        <a class="list-item" href="{{ route('patients.show', $p) }}"><x-avatar :name="$p->name" size="sm" /><div class="grow"><b>{{ $p->name }}</b><small>{{ $p->code() }} · {{ $p->phone }}</small></div><span class="faint" style="font-size:12px">{{ $p->created_at->diffForHumans() }}</span></a>
      @empty
        <x-empty-state icon="users" :title="__('dashboard.recent.empty_title')" :text="__('dashboard.recent.empty_text')" />
      @endforelse
    </div>
  </section>
</div>
@endsection
