@extends('layouts.app')
@section('title', __('app.nav.dashboard'))
@section('content')
@php
  $money = fn ($v) => \App\Support\Money::format($v);
  $dec = \Axcore\CoreSaas\Support\Currencies::ALL[\App\Support\Fmt::currency()][3];
  $steps = [
    ['done' => $hasLogo, 'href' => route('settings.edit'), 'icon' => 'image', 'label' => __('dashboard.setup.step_logo')],
    ['done' => $doctors->isNotEmpty(), 'href' => route('doctors.create'), 'icon' => 'user-check', 'label' => __('dashboard.setup.step_doctor')],
    ['done' => $hasAppointments, 'href' => route('appointments.create'), 'icon' => 'calendar', 'label' => __('dashboard.setup.step_first')],
  ];
  $setupDone = collect($steps)->where('done', true)->count();
  $short = fn ($url) => preg_replace('#^https?://#', '', $url);
@endphp

<section class="hero-banner" data-animate>
  <div class="hero-row">
    <div class="hero-text">
      <h1>{{ $greeting }}, {{ $firstName }}</h1>
      <p>{{ __('dashboard.today_at', ['date' => \App\Support\Fmt::longDate(now()), 'org' => $org->name]) }}</p>
      <div class="hero-chips">
        <span class="hero-chip"><span class="dot"></span>{{ trans_choice('dashboard.chip.appointments', $today->count(), ['count' => $today->count()]) }}</span>
        <span class="hero-chip"><span class="dot {{ $waiting ? 'red' : '' }}"></span>{{ __('dashboard.chip.waiting', ['count' => $waiting]) }}</span>
        <span class="hero-chip"><span class="dot"></span>{{ __('dashboard.chip.upcoming', ['count' => $upcoming]) }}</span>
      </div>
    </div>
    <div class="page-actions hide-phone">
      <a href="{{ route('appointments.index', ['date' => today()->toDateString()]) }}" class="btn hero-ghost"><x-icon name="calendar" :size="17" /> {{ __('dashboard.todays_list') }}</a>
    </div>
  </div>
</section>

@if ($isOwner && $setupDone < count($steps))
  <section class="card setup-card" id="setup" data-setup-key="doclink-setup-hidden-{{ $org->id }}" data-animate style="--i:1" aria-labelledby="setup-title">
    <div class="setup-head">
      <span class="setup-ring" style="--p:{{ round($setupDone / count($steps) * 100) }}" aria-hidden="true"><b class="tabular">{{ $setupDone }}/{{ count($steps) }}</b></span>
      <div class="grow">
        <h3 id="setup-title">{{ __('dashboard.setup.heading') }}</h3>
        <p>{{ __('dashboard.setup.progress', ['done' => $setupDone, 'total' => count($steps)]) }}</p>
      </div>
      <button type="button" class="btn btn-ghost btn-icon btn-sm" data-dismiss-setup aria-label="{{ __('dashboard.setup.dismiss') }}" title="{{ __('dashboard.setup.dismiss') }}"><x-icon name="x" :size="17" /></button>
    </div>
    <div class="setup-steps">
      @foreach ($steps as $s)
        @if ($s['done'])
          <span class="setup-step done"><span class="ck"><x-icon name="check" :size="15" :stroke="2.6" /></span><span>{{ $s['label'] }}</span></span>
        @else
          <a href="{{ $s['href'] }}" class="setup-step"><span class="ck"><x-icon :name="$s['icon']" :size="15" /></span><span>{{ $s['label'] }}</span><x-icon name="chevron-right" :size="15" class="go" /></a>
        @endif
      @endforeach
    </div>
  </section>
  <script>(function(){var s=document.getElementById('setup');try{if(s&&localStorage.getItem(s.dataset.setupKey)==='1')s.hidden=true;}catch(e){}})();</script>
@endif

@if ($isDoctor)
  <section class="card next-card" data-animate style="--i:1">
    <span class="icon-chip"><x-icon name="clock" :size="18" /></span>
    <div class="grow">
      <div class="sb-note">{{ __('dashboard.doctor.next') }}</div>
      @if ($next)
        <b class="next-name"><span class="tabular">{{ \App\Support\Fmt::time($next->starts_at) }}</span> · {{ $next->name }}</b>
        <div class="muted next-sub">{{ $next->starts_at->isToday() ? __('appointments.index.today') : \App\Support\Fmt::weekday($next->starts_at).', '.\App\Support\Fmt::dayMonth($next->starts_at) }}{{ $next->reason ? ' · '.$next->reason : '' }}</div>
      @else
        <b class="next-name">{{ __('dashboard.doctor.next_none') }}</b>
      @endif
    </div>
    @if ($next && $next->visit)<a class="btn btn-primary" href="{{ route('visits.edit', $next->visit) }}"><x-icon name="edit" :size="17" /> {{ __('dashboard.doctor.open_visit') }}</a>@elseif ($next)<span class="badge plain badge-warning">{{ __('dashboard.doctor.awaiting') }}</span>@endif
    <p class="sb-note next-scope">{{ __('dashboard.doctor.scope') }}</p>
  </section>
@endif

<div class="grid grid-4 kpis">
  <x-kpi :label="__('dashboard.kpi.today')" :value="$today->count()" icon="calendar" tone="indigo" :i="1" :href="route('appointments.index', ['date' => today()->toDateString()])" :hint="__('dashboard.hint.waiting', ['count' => $waiting])" />
  <x-kpi :label="$isDoctor ? __('dashboard.doctor.my_patients') : __('dashboard.kpi.patients')" :value="$patientsTotal" icon="users" tone="teal" :i="2" :href="route('patients.index')" :hint="__('dashboard.hint.new', ['count' => $newPatients])" />
  @if ($isOwner)
    <x-kpi :label="__('dashboard.kpi.revenue')" :value="$revThis" :money="true" :decimals="$dec" icon="dollar" tone="green" :i="3" :delta="$revDelta" :href="route('accounting.index')" />
    <x-kpi :label="__('dashboard.kpi.net')" :value="$netThis" :money="true" :decimals="$dec" icon="wallet" :tone="$netThis >= 0 ? 'indigo' : 'red'" :i="4" :hint="__('dashboard.hint.expenses', ['amount' => $money($expThis)])" :href="route('accounting.report')" />
  @else
    <x-kpi :label="__('dashboard.kpi.upcoming')" :value="$upcoming" icon="hourglass" tone="amber" :i="3" :hint="__('dashboard.hint.upcoming')" :href="route('appointments.index')" />
    @if ($isDoctor)
      <x-kpi :label="__('dashboard.doctor.done_today')" :value="$doneToday" icon="check-circle" tone="green" :i="4" />
    @else
      <x-kpi :label="__('dashboard.kpi.doctors')" :value="$doctors->count()" icon="user-check" tone="green" :i="4" :href="route('doctors.index')" />
    @endif
  @endif
</div>

<div class="grid grid-main dash-row">
  <section class="card" data-animate style="--i:5">
    <div class="card-head"><div><h3>{{ __('dashboard.schedule.title') }}</h3><p>{{ $isDoctor ? __('dashboard.doctor.scope') : __('dashboard.schedule.sub') }}</p></div><a href="{{ route('appointments.index', ['date' => today()->toDateString()]) }}" class="card-link">{{ __('dashboard.schedule.full_list') }} <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($today as $a)
        <div class="list-item sched-row">
          <div class="sched-time tabular">{{ \App\Support\Fmt::time($a->starts_at) }}</div>
          <div class="sched-who">
            <x-avatar :name="$a->name" size="sm" />
            <div class="grow"><b>{{ $a->name }}</b><small>{{ $a->doctor->name }} · {{ __('common.type_short.'.($a->type === 'online' ? 'online' : 'clinic')) }}{{ $a->reason ? ' · '.$a->reason : '' }}</small></div>
          </div>
          <div class="sched-status"><x-appt-status :a="$a" /></div>
          <div class="sched-act">
            @if ($isDoctor)
              @if ($a->visit && $a->status !== 'cancelled')
                <a class="btn btn-primary btn-sm" href="{{ route('visits.edit', $a->visit) }}">{{ __('dashboard.doctor.open_visit') }}</a>
              @elseif ($a->status === 'booked')
                <span class="badge plain badge-neutral">{{ __('dashboard.doctor.awaiting') }}</span>
              @endif
            @elseif ($a->status === 'booked')
              <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}"><x-icon name="check" :size="15" /> {{ __('dashboard.schedule.check_in') }}</a>
            @elseif (in_array($a->status, ['checked_in', 'completed'], true) && $a->patient_id)
              <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $a->patient_id) }}">{{ __('dashboard.schedule.open') }} <x-icon name="chevron-right" :size="15" /></a>
            @endif
          </div>
        </div>
      @empty
        <x-empty-state icon="calendar" :title="__('dashboard.schedule.empty_title')" :text="__('dashboard.schedule.empty_text')" />
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>{{ __('dashboard.visits.title') }}</h3><p>{{ __('dashboard.visits.sub') }}</p></div></div>
    <div class="card-body"><x-bar-chart :money="false" :height="200" :labels="$chart['labels']" :series="[['name' => __('dashboard.visits.series'), 'color' => 'var(--chart-1)', 'values' => $chart['visits']]]" :empty="__('dashboard.visits.empty')" /></div>
  </section>
</div>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:7">
    <div class="card-head"><div><h3>{{ __('dashboard.booking.title') }}</h3><p>{{ __('dashboard.booking.sub') }}</p></div></div>
    <div class="list">
      @forelse ($doctors as $d)
        <div class="list-item link-row">
          @if ($d->photoUrl())<img class="photo-sm" src="{{ $d->photoUrl() }}" alt="">@else<x-avatar :name="$d->name" size="sm" />@endif
          <div class="grow"><b>{{ $d->name }}</b><small class="url">{{ $short(route('doctor.public', $d->slug)) }}</small></div>
          <button type="button" class="btn btn-ghost btn-sm btn-icon" data-copy="{{ route('doctor.public', $d->slug) }}" aria-label="{{ __('app.ui.copy_link') }}" title="{{ __('app.ui.copy_link') }}"><x-icon name="copy" :size="16" /></button>
          <a class="btn btn-secondary btn-sm icon-phone" href="{{ route('doctor.public', $d->slug) }}" target="_blank" rel="noopener" title="{{ __('app.ui.open_page') }}"><span class="btn-label">{{ __('dashboard.booking.open') }}</span> <x-icon name="external" :size="14" /></a>
        </div>
      @empty
        <x-empty-state icon="user-check" :title="__('dashboard.booking.empty_title')" :text="__('dashboard.booking.empty_text')">@if ($isOwner)<a class="btn btn-primary" href="{{ route('doctors.create') }}"><x-icon name="plus" :size="17" /> {{ __('dashboard.booking.add_doctor') }}</a>@endif</x-empty-state>
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:8">
    <div class="card-head"><div><h3>{{ __('dashboard.recent.title') }}</h3></div><a href="{{ route('patients.index') }}" class="card-link">{{ __('dashboard.recent.all') }} <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($recentPatients as $p)
        <a class="list-item" href="{{ route('patients.show', $p) }}"><x-avatar :name="$p->name" size="sm" /><div class="grow"><b>{{ $p->name }}</b><small><span class="tabular">{{ $p->code() }}</span> · {{ $p->phone }}</small></div><span class="faint when">{{ $p->created_at->diffForHumans() }}</span><x-icon name="chevron-right" :size="16" class="faint row-go" /></a>
      @empty
        <x-empty-state icon="users" :title="__('dashboard.recent.empty_title')" :text="__('dashboard.recent.empty_text')" />
      @endforelse
    </div>
  </section>
</div>
@endsection
