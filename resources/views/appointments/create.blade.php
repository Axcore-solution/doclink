@extends('layouts.app')
@section('title', 'Book appointment')
@section('content')
<a href="{{ route('appointments.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Appointments</a>
<div class="page-head" data-animate><div><h1>Book an appointment</h1><p>For a patient calling or walking in. They receive an email confirmation if you add one.</p></div></div>
@if ($doctors->isEmpty())
  <div class="card"><x-empty-state icon="user-check" title="Add a doctor first" text="Appointments are booked with a doctor."><a class="btn btn-primary" href="{{ route('doctors.create') }}">Add doctor</a></x-empty-state></div>
@else
<form method="POST" action="{{ route('appointments.store') }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf
  <div class="form-section">
    <h3>Appointment</h3>
    <div class="fields">
      <div class="field @error('doctor_id') has-error @enderror"><label class="label" for="doctor_id">Doctor</label>
        <select class="select" id="doctor_id" name="doctor_id" required>@foreach ($doctors as $d)<option value="{{ $d->id }}" @selected((int) old('doctor_id', $prefill['doctor'] ?? 0) === $d->id)>{{ $d->name }}{{ $d->specialty ? ' ('.$d->specialty.')' : '' }}</option>@endforeach</select></div>
      <div class="field @error('starts_at') has-error @enderror"><label class="label" for="starts_at">Date and time</label>
        <input class="input" id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', now()->addHour()->minute(0)->format('Y-m-d\TH:i')) }}" required>@error('starts_at')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field full"><span class="label">Visit type</span>
        <div class="choice-grid" style="grid-template-columns:1fr 1fr">
          <label class="choice"><input type="radio" name="type" value="clinic" {{ old('type', 'clinic') === 'clinic' ? 'checked' : '' }}><span class="box"><b>In clinic</b></span></label>
          <label class="choice"><input type="radio" name="type" value="online" {{ old('type') === 'online' ? 'checked' : '' }}><span class="box"><b>Online</b></span></label>
        </div></div>
    </div>
  </div>
  <div class="form-section">
    <h3>Patient</h3>
    <div class="fields">
      <div class="field full @error('name') has-error @enderror"><label class="label" for="name">Name</label><input class="input" id="name" name="name" value="{{ old('name', $prefill['name'] ?? '') }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field @error('phone') has-error @enderror"><label class="label" for="phone">Phone <span class="opt">(identifies the patient file)</span></label><input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', $prefill['phone'] ?? '') }}" required>@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field @error('email') has-error @enderror"><label class="label" for="email">Email <span class="opt">(optional)</span></label><input class="input" id="email" type="email" name="email" value="{{ old('email', $prefill['email'] ?? '') }}">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field full"><label class="label" for="reason">Reason <span class="opt">(optional)</span></label><input class="input" id="reason" name="reason" value="{{ old('reason') }}"></div>
    </div>
  </div>
  <div class="form-actions"><a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> Book appointment</button></div>
</form>
@endif
@endsection
