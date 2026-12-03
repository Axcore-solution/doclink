@extends('layouts.app')
@section('title', __('appointments.index.title'))
@section('content')
@php $q = fn ($d) => route('appointments.index', array_filter(['date' => $d->toDateString(), 'doctor' => $doctorId])); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('appointments.index.title') }}</h1><p>{{ $upcoming ? __('appointments.index.sub_upcoming') : ($date->isToday() ? __('appointments.index.today_date', ['date' => \App\Support\Fmt::longDate($date)]) : \App\Support\Fmt::longDate($date)) }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="appointments" :params="['period' => 'this_month']" />
    <a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('appointments.index.book') }}</a>
  </div>
</div>

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi :label="__('appointments.index.kpi_total')" :value="$counts['total']" icon="calendar" tone="indigo" :i="1" />
  <x-kpi :label="__('appointments.index.kpi_open')" :value="$counts['open']" icon="clock" tone="amber" :i="2" />
  <x-kpi :label="__('appointments.index.kpi_waiting')" :value="$counts['waiting']" icon="user-check" tone="teal" :i="3" :alert="$counts['waiting'] > 0" />
  <x-kpi :label="__('appointments.index.kpi_done')" :value="$counts['done']" icon="check-circle" tone="green" :i="4" />
</div>

<section class="card" data-animate style="--i:5">
  <div class="toolbar">
    <div class="page-actions">
      <a class="btn btn-secondary btn-sm btn-icon" href="{{ $q($date->copy()->subDay()) }}" aria-label="{{ __('appointments.index.prev_day') }}"><x-icon name="arrow-left" :size="16" /></a>
      <form method="GET" style="display:flex;gap:8px;align-items:center">
        @if ($doctorId)<input type="hidden" name="doctor" value="{{ $doctorId }}">@endif
        <input class="input input-sm" style="width:170px" type="date" name="date" value="{{ $upcoming ? '' : $date->toDateString() }}" data-autosubmit aria-label="{{ __('appointments.index.pick_date') }}">
      </form>
      <a class="btn btn-secondary btn-sm btn-icon" href="{{ $q($date->copy()->addDay()) }}" aria-label="{{ __('appointments.index.next_day') }}"><x-icon name="arrow-right" :size="16" /></a>
      @unless ($upcoming)<a class="btn btn-ghost btn-sm" href="{{ route('appointments.index', array_filter(['doctor' => $doctorId])) }}">{{ __('appointments.index.all_upcoming') }}</a>@endunless
    </div>
    @unless (auth()->user()->isDoctorOnly())
    <form method="GET" style="display:flex">
      @unless ($upcoming)<input type="hidden" name="date" value="{{ $date->toDateString() }}">@endunless
      <select class="select input-sm" name="doctor" style="min-width:200px" data-autosubmit aria-label="{{ __('appointments.index.doctor') }}">
        <option value="">{{ __('appointments.index.all_doctors') }}</option>
        @foreach ($doctors as $d)<option value="{{ $d->id }}" @selected($doctorId === $d->id)>{{ $d->name }}</option>@endforeach
      </select>
    </form>
    @endunless
  </div>
  @if ($appointments->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>{{ $upcoming ? __('appointments.index.col_datetime') : __('appointments.index.col_time') }}</th><th>{{ __('appointments.index.col_patient') }}</th><th>{{ __('appointments.index.col_doctor') }}</th><th>{{ __('appointments.index.col_type') }}</th><th>{{ __('appointments.index.col_fee') }}</th><th>{{ __('appointments.index.col_status') }}</th><th><span class="sr-only">{{ __('appointments.index.col_actions') }}</span></th></tr></thead>
        <tbody>
          @foreach ($appointments as $a)
            <tr>
              <td data-label="{{ __('appointments.index.col_time') }}" class="nowrap"><span>@if ($upcoming)<div class="faint" style="font-size:12px">{{ $a->starts_at->isToday() ? __('appointments.index.today') : ($a->starts_at->isTomorrow() ? __('appointments.index.tomorrow') : \App\Support\Fmt::weekday($a->starts_at).', '.\App\Support\Fmt::dayMonth($a->starts_at)) }}</div>@endif<b>{{ \App\Support\Fmt::time($a->starts_at) }}</b></span></td>
              <td class="primary">
                <div class="cell-user"><x-avatar :name="$a->name" />
                  <span style="min-width:0"><b>{{ $a->patient_id ? '' : '' }}{{ $a->name }}</b>
                    <small>{{ $a->phone }}{{ $a->reason ? ' · '.$a->reason : '' }}</small></span></div>
              </td>
              <td data-label="{{ __('appointments.index.col_doctor') }}">{{ $a->doctor->name }}</td>
              <td data-label="{{ __('appointments.index.col_type') }}"><span class="badge plain {{ $a->type === 'online' ? 'badge-info' : 'badge-neutral' }}">{{ __('common.type_short.'.($a->type === 'online' ? 'online' : 'clinic')) }}</span></td>
              <td data-label="{{ __('appointments.index.col_fee') }}" class="nowrap">{{ $a->fee_cents ? \App\Support\Money::format($a->fee()) : '-' }}</td>
              <td data-label="{{ __('appointments.index.col_status') }}"><x-appt-status :a="$a" /></td>
              <td>
                <div class="row-actions">
                  <a class="btn btn-ghost btn-sm btn-icon" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp {{ $a->name }}" href="https://wa.me/{{ $a->phone_key }}?text={{ rawurlencode(__('appointments.index.whatsapp_text', ['name' => $a->name, 'org' => $org->name, 'date' => \App\Support\Fmt::dayMonth($a->starts_at), 'time' => \App\Support\Fmt::time($a->starts_at)])) }}"><x-icon name="phone" :size="16" /></a>
                  @if (auth()->user()->isDoctorOnly())
                    @if ($a->visit && $a->status !== 'cancelled')
                      <a class="btn btn-primary btn-sm" href="{{ route('visits.edit', $a->visit) }}"><x-icon name="edit" :size="15" /> {{ __('dashboard.doctor.open_visit') }}</a>
                    @elseif ($a->status === 'booked')
                      <span class="badge plain badge-neutral">{{ __('dashboard.doctor.awaiting') }}</span>
                    @endif
                  @elseif ($a->status === 'booked')
                    <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}"><x-icon name="check" :size="15" /> {{ __('appointments.index.check_in') }}</a>
                    <div class="dropdown"><button type="button" class="btn btn-ghost btn-sm btn-icon" data-dropdown-toggle aria-label="{{ __('appointments.index.more') }}"><x-icon name="more" :size="17" /></button>
                      <div class="menu"><form method="POST" action="{{ route('appointments.noshow', $a) }}">@csrf<button type="submit"><x-icon name="ban" :size="16" /> {{ __('appointments.index.no_show') }}</button></form>
                        <form method="POST" action="{{ route('appointments.cancel', $a) }}" data-confirm="{{ __('appointments.index.cancel_confirm') }}" data-confirm-title="{{ __('appointments.index.cancel_title') }}" data-confirm-label="{{ __('appointments.index.cancel_label') }}">@csrf<button type="submit" style="color:var(--red-600)"><x-icon name="x" :size="16" /> {{ __('appointments.index.cancel') }}</button></form></div></div>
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
    <x-empty-state icon="calendar" :title="__('appointments.index.empty_title')" :text="__('appointments.index.empty_text')"><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('appointments.index.book') }}</a></x-empty-state>
  @endif
</section>
@endsection
