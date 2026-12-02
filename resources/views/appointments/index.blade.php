@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
@php $q = fn ($d) => route('appointments.index', array_filter(['date' => $d->toDateString(), 'doctor' => $doctorId])); @endphp
<div class="page-head" data-animate>
  <div><h1>Appointments</h1><p>{{ $upcoming ? 'Today and all upcoming appointments' : ($date->isToday() ? 'Today, ' : '').$date->format('l, F j, Y') }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="appointments" :params="['period' => 'this_month']" />
    <a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Book appointment</a>
  </div>
</div>

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi label="Total" :value="$counts['total']" icon="calendar" tone="indigo" :i="1" />
  <x-kpi label="Not arrived yet" :value="$counts['open']" icon="clock" tone="amber" :i="2" />
  <x-kpi label="Waiting / with doctor" :value="$counts['waiting']" icon="user-check" tone="teal" :i="3" :alert="$counts['waiting'] > 0" />
  <x-kpi label="Completed" :value="$counts['done']" icon="check-circle" tone="green" :i="4" />
</div>

<section class="card" data-animate style="--i:5">
  <div class="toolbar">
    <div class="page-actions">
      <a class="btn btn-secondary btn-sm btn-icon" href="{{ $q($date->copy()->subDay()) }}" aria-label="Previous day"><x-icon name="arrow-left" :size="16" /></a>
      <form method="GET" style="display:flex;gap:8px;align-items:center">
        @if ($doctorId)<input type="hidden" name="doctor" value="{{ $doctorId }}">@endif
        <input class="input" style="height:36px;width:160px" type="date" name="date" value="{{ $upcoming ? '' : $date->toDateString() }}" data-autosubmit aria-label="Pick a date">
      </form>
      <a class="btn btn-secondary btn-sm btn-icon" href="{{ $q($date->copy()->addDay()) }}" aria-label="Next day"><x-icon name="arrow-right" :size="16" /></a>
      @unless ($upcoming)<a class="btn btn-ghost btn-sm" href="{{ route('appointments.index', array_filter(['doctor' => $doctorId])) }}">All upcoming</a>@endunless
    </div>
    <form method="GET" style="display:flex">
      @unless ($upcoming)<input type="hidden" name="date" value="{{ $date->toDateString() }}">@endunless
      <select class="select" name="doctor" style="height:36px;min-width:200px" data-autosubmit aria-label="Doctor">
        <option value="">All doctors</option>
        @foreach ($doctors as $d)<option value="{{ $d->id }}" @selected($doctorId === $d->id)>{{ $d->name }}</option>@endforeach
      </select>
    </form>
  </div>
  @if ($appointments->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>{{ $upcoming ? 'Date and time' : 'Time' }}</th><th>Patient</th><th>Doctor</th><th>Type</th><th>Fee</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
          @foreach ($appointments as $a)
            <tr>
              <td data-label="Time" class="nowrap">@if ($upcoming)<div class="faint" style="font-size:12px">{{ $a->starts_at->isToday() ? 'Today' : ($a->starts_at->isTomorrow() ? 'Tomorrow' : $a->starts_at->format('D, M j')) }}</div>@endif<b>{{ $a->starts_at->format('g:i A') }}</b></td>
              <td class="primary">
                <div class="cell-user"><x-avatar :name="$a->name" />
                  <span style="min-width:0"><b>{{ $a->patient_id ? '' : '' }}{{ $a->name }}</b>
                    <small>{{ $a->phone }}{{ $a->reason ? ' · '.$a->reason : '' }}</small></span></div>
              </td>
              <td data-label="Doctor">{{ $a->doctor->name }}</td>
              <td data-label="Type"><span class="badge plain {{ $a->type === 'online' ? 'badge-info' : 'badge-neutral' }}">{{ $a->type === 'online' ? 'Online' : 'Clinic' }}</span></td>
              <td data-label="Fee" class="nowrap">{{ $a->fee_cents ? \App\Support\Money::format($a->fee()) : '-' }}</td>
              <td data-label="Status"><x-appt-status :a="$a" /></td>
              <td>
                <div class="row-actions">
                  <a class="btn btn-ghost btn-sm btn-icon" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp {{ $a->name }}" href="https://wa.me/{{ $a->phone_key }}?text={{ rawurlencode('Hello '.$a->name.', this is '.$org->name.' regarding your appointment on '.$a->starts_at->format('M j').' at '.$a->starts_at->format('g:i A').'.') }}"><x-icon name="phone" :size="16" /></a>
                  @if ($a->status === 'booked')
                    <a class="btn btn-primary btn-sm" href="{{ route('appointments.checkin', $a) }}"><x-icon name="check" :size="15" /> Check in</a>
                    <div class="dropdown"><button type="button" class="btn btn-ghost btn-sm btn-icon" data-dropdown-toggle aria-label="More"><x-icon name="more" :size="17" /></button>
                      <div class="menu"><form method="POST" action="{{ route('appointments.noshow', $a) }}">@csrf<button type="submit"><x-icon name="ban" :size="16" /> Mark no show</button></form>
                        <form method="POST" action="{{ route('appointments.cancel', $a) }}" data-confirm="The patient is emailed about the cancellation." data-confirm-title="Cancel appointment?" data-confirm-label="Cancel appointment">@csrf<button type="submit" style="color:var(--red-600)"><x-icon name="x" :size="16" /> Cancel</button></form></div></div>
                  @elseif ($a->patient_id)
                    <a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $a->patient_id) }}">Open file <x-icon name="chevron-right" :size="15" /></a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state icon="calendar" title="No appointments on this day" text="Patients can book from a doctor's public page, or you can book for them."><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Book appointment</a></x-empty-state>
  @endif
</section>
@endsection
