@extends('layouts.app')
@section('title', __('appointments.index.title'))
@section('content')
@php
  $isDoc = auth()->user()->isDoctorOnly();
  $q = fn ($d, $doc = null) => route('appointments.index', array_filter(['date' => $d?->toDateString(), 'doctor' => $doc ?? $doctorId]));
  $qUpcoming = route('appointments.index', array_filter(['doctor' => $doctorId]));
  $relDay = fn ($d) => $d->isToday() ? __('appointments.index.today') : ($d->isTomorrow() ? __('appointments.index.tomorrow') : ($d->isYesterday() ? __('appointments.index.yesterday') : \App\Support\Fmt::weekday($d)));
  $dayLabel = fn ($d) => $relDay($d).', '.($d->year === now()->year ? \App\Support\Fmt::dayMonth($d) : \App\Support\Fmt::date($d));
  $chip = $upcoming ? __('appointments.index.all_upcoming') : $dayLabel($date);
  $currentDoctor = $doctorId ? $doctors->firstWhere('id', $doctorId) : null;
  $prevDay = null;
@endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('appointments.index.title') }}</h1><p class="hide-phone">{{ $upcoming ? __('appointments.index.sub_upcoming') : ($date->isToday() ? __('appointments.index.today_date', ['date' => \App\Support\Fmt::longDate($date)]) : \App\Support\Fmt::longDate($date)) }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="appointments" :params="['period' => 'this_month']" />
  </div>
</div>

<div class="grid grid-4 kpis kpi-strip">
  <x-kpi :label="__('appointments.index.kpi_total')" :value="$counts['total']" icon="calendar" tone="indigo" :i="1" />
  <x-kpi :label="__('appointments.index.kpi_open')" :value="$counts['open']" icon="clock" tone="amber" :i="2" />
  <x-kpi :label="__('appointments.index.kpi_waiting')" :value="$counts['waiting']" icon="user-check" tone="teal" :i="3" :alert="$counts['waiting'] > 0" />
  <x-kpi :label="__('appointments.index.kpi_done')" :value="$counts['done']" icon="check-circle" tone="green" :i="4" />
</div>

<section class="card list-card" data-animate style="--i:5">
  <div class="toolbar appt-toolbar">
    <div class="date-nav">
      <a class="btn btn-secondary btn-icon" href="{{ $q($date->copy()->subDay()) }}" aria-label="{{ __('appointments.index.prev_day') }}" title="{{ __('appointments.index.prev_day') }}"><x-icon name="chevron-left" :size="18" /></a>
      <form method="GET" class="date-chip-form" action="{{ route('appointments.index') }}">
        @if ($doctorId)<input type="hidden" name="doctor" value="{{ $doctorId }}">@endif
        <label class="date-chip {{ ! $upcoming && $date->isToday() ? 'is-today' : '' }}">
          <x-icon name="calendar" :size="17" />
          <span class="date-chip-text">{{ $chip }}</span>
          <x-icon name="chevron-down" :size="15" class="faint" />
          <input type="date" name="date" value="{{ $upcoming ? '' : $date->toDateString() }}" data-autosubmit data-date-chip aria-label="{{ __('appointments.index.pick_date') }}">
        </label>
      </form>
      <a class="btn btn-secondary btn-icon" href="{{ $q($date->copy()->addDay()) }}" aria-label="{{ __('appointments.index.next_day') }}" title="{{ __('appointments.index.next_day') }}"><x-icon name="chevron-right" :size="18" /></a>
      @if ($upcoming || ! $date->isToday())<a class="btn btn-ghost hide-phone" href="{{ $q(today()) }}">{{ __('appointments.index.today') }}</a>@endif
      @unless ($upcoming)<a class="btn btn-ghost hide-phone" href="{{ $qUpcoming }}">{{ __('appointments.index.all_upcoming') }}</a>@endunless
    </div>
    @unless ($isDoc)
      <form method="GET" class="doctor-filter hide-phone" action="{{ route('appointments.index') }}">
        @unless ($upcoming)<input type="hidden" name="date" value="{{ $date->toDateString() }}">@endunless
        <select class="select" name="doctor" data-autosubmit aria-label="{{ __('appointments.index.doctor') }}">
          <option value="">{{ __('appointments.index.all_doctors') }}</option>
          @foreach ($doctors as $d)<option value="{{ $d->id }}" @selected($doctorId === $d->id)>{{ $d->name }}</option>@endforeach
        </select>
      </form>
    @endunless
    <div class="dropdown phone-only" data-sheet-title="{{ __('appointments.index.view_title') }}">
      <button type="button" class="btn btn-secondary btn-icon filter-btn {{ $currentDoctor ? 'is-active' : '' }}" data-dropdown-toggle aria-label="{{ __('appointments.index.view_title') }}" title="{{ __('appointments.index.view_title') }}"><x-icon name="filter" :size="18" /></button>
      <div class="menu" role="menu">
        <div class="hd">{{ __('appointments.index.show') }}</div>
        <a role="menuitemradio" href="{{ $q(today()) }}" aria-checked="{{ ! $upcoming && $date->isToday() ? 'true' : 'false' }}"><x-icon name="calendar" :size="17" /> {{ __('appointments.index.today') }}</a>
        <a role="menuitemradio" href="{{ $q(today()->addDay()) }}" aria-checked="{{ ! $upcoming && $date->isTomorrow() ? 'true' : 'false' }}"><x-icon name="arrow-right" :size="17" /> {{ __('appointments.index.tomorrow') }}</a>
        <a role="menuitemradio" href="{{ $qUpcoming }}" aria-checked="{{ $upcoming ? 'true' : 'false' }}"><x-icon name="hourglass" :size="17" /> {{ __('appointments.index.all_upcoming') }}</a>
        @unless ($isDoc)
          <div class="hd">{{ __('appointments.index.doctor') }}</div>
          <a role="menuitemradio" href="{{ route('appointments.index', array_filter(['date' => $upcoming ? null : $date->toDateString()])) }}" aria-checked="{{ $currentDoctor ? 'false' : 'true' }}"><x-icon name="users" :size="17" /> {{ __('appointments.index.all_doctors') }}</a>
          @foreach ($doctors as $d)
            <a role="menuitemradio" href="{{ route('appointments.index', array_filter(['date' => $upcoming ? null : $date->toDateString(), 'doctor' => $d->id])) }}" aria-checked="{{ $doctorId === $d->id ? 'true' : 'false' }}"><x-icon name="user-check" :size="17" /> {{ $d->name }}</a>
          @endforeach
        @endunless
      </div>
    </div>
  </div>
  @if ($currentDoctor)
    <div class="filter-note phone-only"><x-icon name="user-check" :size="15" /> <span>{{ $currentDoctor->name }}</span> <a href="{{ $upcoming ? route('appointments.index') : route('appointments.index', ['date' => $date->toDateString()]) }}" aria-label="{{ __('appointments.index.all_doctors') }}"><x-icon name="x" :size="15" /></a></div>
  @endif
  @if ($appointments->count())
    <div class="table-wrap">
      <table class="table appt-table">
        <thead><tr><th>{{ $upcoming ? __('appointments.index.col_datetime') : __('appointments.index.col_time') }}</th><th>{{ __('appointments.index.col_patient') }}</th><th>{{ __('appointments.index.col_doctor') }}</th><th>{{ __('appointments.index.col_type') }}</th><th class="num">{{ __('appointments.index.col_fee') }}</th><th>{{ __('appointments.index.col_status') }}</th><th><span class="sr-only">{{ __('appointments.index.col_actions') }}</span></th></tr></thead>
        <tbody>
          @foreach ($appointments as $a)
            @php $day = $a->starts_at->toDateString(); $fee = $a->fee_cents ? \App\Support\Money::format($a->fee()) : null; $type = __('common.type_short.'.($a->type === 'online' ? 'online' : 'clinic')); @endphp
            @if ($upcoming && $day !== $prevDay)
              <tr class="day-sep"><td colspan="7">{{ $dayLabel($a->starts_at) }}</td></tr>
              @php $prevDay = $day; @endphp
            @endif
            <tr class="appt-row st-{{ $a->status }}">
              <td class="c-time nowrap"><b class="tabular">{{ \App\Support\Fmt::time($a->starts_at) }}</b></td>
              <td class="primary c-who">
                <div class="cell-user"><x-avatar :name="$a->name" />
                  <span class="who"><b>{{ $a->name }}</b>
                    <small><span class="nowrap tabular">{{ $a->phone }}</span>{{ $a->reason ? ' · '.$a->reason : '' }}</small>
                    <small class="m-meta">{{ $isDoc ? '' : $a->doctor->name.' · ' }}{{ $type }}{{ $fee ? ' · '.$fee : '' }}</small></span></div>
              </td>
              <td class="c-doc">{{ $a->doctor->name }}</td>
              <td class="c-type"><span class="badge plain {{ $a->type === 'online' ? 'badge-info' : 'badge-neutral' }}">{{ $type }}</span></td>
              <td class="c-fee num nowrap">{{ $fee ?? '-' }}</td>
              <td class="c-status"><x-appt-status :a="$a" /></td>
              <td class="c-act">
                <div class="row-actions">
                  <a class="btn btn-ghost btn-sm btn-icon" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp {{ $a->name }}" href="https://wa.me/{{ $a->phone_key }}?text={{ rawurlencode(__('appointments.index.whatsapp_text', ['name' => $a->name, 'org' => $org->name, 'date' => \App\Support\Fmt::dayMonth($a->starts_at), 'time' => \App\Support\Fmt::time($a->starts_at)])) }}"><x-icon name="phone" :size="16" /></a>
                  @if ($isDoc)
                    @if ($a->visit && $a->status !== 'cancelled')
                      <a class="btn btn-primary btn-sm" href="{{ route('visits.edit', $a->visit) }}"><x-icon name="edit" :size="15" /> {{ __('dashboard.doctor.open_visit') }}</a>
                    @elseif ($a->status === 'booked')
                      <span class="badge plain badge-neutral">{{ __('dashboard.doctor.awaiting') }}</span>
                    @endif
                  @elseif ($a->status === 'booked')
                    <div class="dropdown" data-sheet-title="{{ $a->name }} · {{ \App\Support\Fmt::time($a->starts_at) }}"><button type="button" class="btn btn-ghost btn-sm btn-icon" data-dropdown-toggle aria-label="{{ __('appointments.index.more') }}" title="{{ __('appointments.index.more') }}"><x-icon name="more" :size="17" /></button>
                      <div class="menu"><form method="POST" action="{{ route('appointments.noshow', $a) }}">@csrf<button type="submit"><x-icon name="ban" :size="16" /> {{ __('appointments.index.no_show') }}</button></form>
                        <form method="POST" action="{{ route('appointments.cancel', $a) }}" data-confirm="{{ __('appointments.index.cancel_confirm') }}" data-confirm-title="{{ __('appointments.index.cancel_title') }}" data-confirm-label="{{ __('appointments.index.cancel_label') }}">@csrf<button type="submit" class="danger-item"><x-icon name="x" :size="16" /> {{ __('appointments.index.cancel') }}</button></form></div></div>
                    <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}"><x-icon name="check" :size="15" /> {{ __('appointments.index.check_in') }}</a>
                  @elseif ($a->patient_id)
                    <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $a->patient_id) }}">{{ __('appointments.index.open_file') }} <x-icon name="chevron-right" :size="15" /></a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state icon="calendar" :title="$upcoming ? __('appointments.index.empty_upcoming_title') : __('appointments.index.empty_title')" :text="__('appointments.index.empty_text')"><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('appointments.index.book') }}</a></x-empty-state>
  @endif
</section>
@endsection
