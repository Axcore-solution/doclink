@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $sym = \App\Support\Money::symbol(); $money = fn ($v) => \App\Support\Money::format($v); @endphp

<section class="hero-banner" data-animate>
  <div class="hero-row">
    <div>
      <h1>{{ $greeting }}, {{ $firstName }}</h1>
      <p>{{ now()->format('l, F j') }} · Here's today at {{ $org->name }}.</p>
      <div class="hero-chips">
        <span class="hero-chip"><span class="dot"></span>{{ $today->count() }} appointments today</span>
        <span class="hero-chip"><span class="dot {{ $waiting ? 'red' : '' }}"></span>{{ $waiting }} waiting to be seen</span>
        <span class="hero-chip"><span class="dot"></span>{{ $upcoming }} upcoming</span>
      </div>
    </div>
    <div class="page-actions">
      <a href="{{ route('appointments.create') }}" class="btn btn-teal"><x-icon name="calendar" :size="17" /> Book appointment</a>
      <a href="{{ route('appointments.index') }}" class="btn" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.14)"><x-icon name="users" :size="17" /> Today's list</a>
    </div>
  </div>
</section>

@if ($doctors->isEmpty() || ! $hasLogo)
  <section class="card card-pad" data-animate style="--i:1;margin-bottom:18px">
    <h3>Get set up in three steps</h3>
    <div class="grid grid-3 mt-4">
      <a href="{{ route('settings.edit') }}" class="qa"><span class="icon-chip {{ $hasLogo ? 'green' : '' }}"><x-icon :name="$hasLogo ? 'check' : 'image'" :size="18" /></span>1. Add your clinic logo</a>
      <a href="{{ route('doctors.create') }}" class="qa"><span class="icon-chip {{ $doctors->count() ? 'green' : '' }}"><x-icon :name="$doctors->count() ? 'check' : 'user-check'" :size="18" /></span>2. Add a doctor (gets a public page)</a>
      <a href="{{ route('appointments.create') }}" class="qa"><span class="icon-chip"><x-icon name="calendar" :size="18" /></span>3. Book the first appointment</a>
    </div>
  </section>
@endif

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi label="Today's appointments" :value="$today->count()" icon="calendar" tone="indigo" :i="1" :href="route('appointments.index')" :hint="$waiting.' waiting now'" />
  <x-kpi label="Patients" :value="$patientsTotal" icon="users" tone="teal" :i="2" :href="route('patients.index')" :hint="'+'.$newPatients.' new this month'" />
  @if ($isOwner)
    <x-kpi label="Revenue this month" :value="$revThis" :prefix="$sym" :decimals="2" icon="dollar" tone="green" :i="3" :delta="$revDelta" :href="route('accounting.index')" />
    <x-kpi label="Net this month" :value="$netThis" :prefix="$sym" :decimals="2" icon="wallet" :tone="$netThis >= 0 ? 'indigo' : 'red'" :i="4" :hint="'Expenses '.$money($expThis)" :href="route('accounting.report')" />
  @else
    <x-kpi label="Upcoming" :value="$upcoming" icon="hourglass" tone="amber" :i="3" hint="Booked after today" />
    <x-kpi label="Doctors" :value="$doctors->count()" icon="user-check" tone="green" :i="4" :href="route('doctors.index')" />
  @endif
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:5">
    <div class="card-head"><div><h3>Today's schedule</h3><p>Click "Check in" when the patient arrives at the counter</p></div><a href="{{ route('appointments.index') }}" class="card-link">Full list <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($today as $a)
        <div class="list-item">
          <div style="width:62px;font:600 14px var(--font-display);flex:none">{{ $a->starts_at->format('g:i A') }}</div>
          <x-avatar :name="$a->name" size="sm" />
          <div class="grow"><b>{{ $a->name }}</b><small>{{ $a->doctor->name }} · {{ $a->type === 'online' ? 'Online' : 'In clinic' }}{{ $a->reason ? ' · '.$a->reason : '' }}</small></div>
          <x-appt-status :a="$a" />
          @if ($a->status === 'booked')
            <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}">Check in</a>
          @elseif ($a->status === 'checked_in' && $a->patient_id)
            <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $a->patient_id) }}">Open</a>
          @endif
        </div>
      @empty
        <x-empty-state icon="calendar" title="No appointments today" text="Bookings from your doctors' public pages and from the front desk show up here."><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Book appointment</a></x-empty-state>
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>Visits per month</h3><p>Last 6 months</p></div></div>
    <div class="card-body"><x-bar-chart :money="false" :height="230" :labels="$chart['labels']" :series="[['name' => 'Visits', 'color' => '#14a392', 'values' => $chart['visits']]]" /></div>
  </section>
</div>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:7">
    <div class="card-head"><div><h3>Public booking pages</h3><p>Share these links with patients</p></div></div>
    <div class="list">
      @forelse ($doctors as $d)
        <div class="list-item">
          @if ($d->photoUrl())<img src="{{ $d->photoUrl() }}" alt="" style="width:36px;height:36px;border-radius:11px;object-fit:cover">@else<x-avatar :name="$d->name" size="sm" />@endif
          <div class="grow"><b>{{ $d->name }}</b><small>{{ route('doctor.public', $d->slug) }}</small></div>
          <a class="btn btn-secondary btn-sm" href="{{ route('doctor.public', $d->slug) }}" target="_blank" rel="noopener">Open <x-icon name="external" :size="14" /></a>
        </div>
      @empty
        <x-empty-state icon="user-check" title="No doctors yet" text="Add a doctor to give them a public page with online booking."><a class="btn btn-primary" href="{{ route('doctors.create') }}">Add doctor</a></x-empty-state>
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:8">
    <div class="card-head"><div><h3>Recent patients</h3></div><a href="{{ route('patients.index') }}" class="card-link">All patients <x-icon name="arrow-right" :size="15" /></a></div>
    <div class="list">
      @forelse ($recentPatients as $p)
        <a class="list-item" href="{{ route('patients.show', $p) }}"><x-avatar :name="$p->name" size="sm" /><div class="grow"><b>{{ $p->name }}</b><small>{{ $p->code() }} · {{ $p->phone }}</small></div><span class="faint" style="font-size:12px">{{ $p->created_at->diffForHumans() }}</span></a>
      @empty
        <x-empty-state icon="users" title="No patients yet" text="A patient file is created automatically at their first check-in." />
      @endforelse
    </div>
  </section>
</div>
@endsection
