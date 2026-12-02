@extends('layouts.app')
@section('title', 'Edit patient')
@section('content')
<a href="{{ route('patients.show', $patient) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $patient->name }}</a>
<div class="page-head" data-animate><div><h1>Patient details</h1><p>The phone number ({{ $patient->phone }}) identifies this file and cannot be changed. A new number creates a new file.</p></div></div>
<form method="POST" action="{{ route('patients.update', $patient) }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf @method('PUT')
  <div class="form-section"><div class="fields">
    <div class="field full @error('name') has-error @enderror"><label class="label" for="name">Full name</label><input class="input" id="name" name="name" value="{{ old('name', $patient->name) }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field @error('email') has-error @enderror"><label class="label" for="email">Email</label><input class="input" id="email" type="email" name="email" value="{{ old('email', $patient->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label class="label" for="gender">Gender</label><select class="select" id="gender" name="gender"><option value="">Not set</option>@foreach (['female' => 'Female', 'male' => 'Male', 'other' => 'Other'] as $k => $l)<option value="{{ $k }}" @selected(old('gender', $patient->gender) === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field @error('dob') has-error @enderror"><label class="label" for="dob">Date of birth</label><input class="input" id="dob" type="date" name="dob" value="{{ old('dob', $patient->dob?->toDateString()) }}">@error('dob')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label class="label" for="address">Address</label><input class="input" id="address" name="address" value="{{ old('address', $patient->address) }}"></div>
    <div class="field full"><label class="label" for="alerts">Medical alerts <span class="opt">(allergies, chronic conditions)</span></label><textarea class="textarea" id="alerts" name="alerts" rows="3">{{ old('alerts', $patient->alerts) }}</textarea></div>
  </div></div>
  <div class="form-actions"><a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">Cancel</a><button class="btn btn-primary" type="submit"><x-icon name="check" :size="17" /> Save</button></div>
</form>
@endsection
