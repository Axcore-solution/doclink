@extends('layouts.app')
@section('title', 'Patients')
@section('content')
<div class="page-head" data-animate>
  <div><h1>Patients</h1><p>{{ $total }} patient files. Each file is tied to the patient's phone number.</p></div>
  <div class="page-actions"><x-export-menu dataset="patients" :params="['q' => $q]" /><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Book appointment</a></div>
</div>
<section class="card" data-animate style="--i:1">
  <div class="toolbar"><form class="search-inline" method="GET" role="search"><x-icon name="search" :size="16" /><input type="search" name="q" value="{{ $q }}" placeholder="Search name, phone, email or patient ID" aria-label="Search patients"></form></div>
  @if ($patients->count())
    <div class="table-wrap"><table class="table responsive">
      <thead><tr><th>Patient</th><th>ID</th><th>Phone</th><th>First visit</th><th class="num">Visits</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>@foreach ($patients as $p)
        <tr>
          <td class="primary"><a class="cell-user" href="{{ route('patients.show', $p) }}"><x-avatar :name="$p->name" /><span style="min-width:0"><b>{{ $p->name }}</b><small>{{ $p->email ?: 'No email' }}</small></span></a></td>
          <td data-label="ID"><span class="code">{{ $p->code() }}</span></td>
          <td data-label="Phone" class="nowrap">{{ $p->phone }}</td>
          <td data-label="First visit" class="nowrap">{{ $p->first_visit_on?->format('M j, Y') ?? '-' }}</td>
          <td data-label="Visits" class="num">{{ $p->visits_count }}</td>
          <td><div class="row-actions"><a class="btn btn-ghost btn-sm btn-icon" href="{{ route('patients.card', $p) }}" title="Patient card" aria-label="Card for {{ $p->name }}"><x-icon name="id-card" :size="17" /></a><a class="btn btn-secondary btn-sm" href="{{ route('patients.show', $p) }}">Open file <x-icon name="chevron-right" :size="15" /></a></div></td>
        </tr>@endforeach</tbody>
    </table></div>
    {{ $patients->links('pagination.gymnast') }}
  @elseif ($q !== '')
    <x-empty-state icon="search" title="No patient matches" text="Try the phone number, or the patient ID printed on their card."><a href="{{ route('patients.index') }}" class="btn btn-secondary">Clear search</a></x-empty-state>
  @else
    <x-empty-state icon="users" title="No patients yet" text="A patient file is created automatically when a booked patient is checked in at the counter."><a href="{{ route('appointments.create') }}" class="btn btn-primary">Book appointment</a></x-empty-state>
  @endif
</section>
@endsection
