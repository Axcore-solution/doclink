@extends('layouts.app')
@section('title', __('patients.edit.title'))
@section('content')
<a href="{{ route('patients.show', $patient) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $patient->name }}</a>
<div class="page-head" data-animate><div><h1>{{ __('patients.edit.heading') }}</h1><p>{{ __('patients.edit.sub', ['phone' => $patient->phone]) }}</p></div></div>
<form method="POST" action="{{ route('patients.update', $patient) }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf @method('PUT')
  <div class="form-section"><div class="fields">
    <div class="field full @error('name') has-error @enderror"><label class="label" for="name">{{ __('patients.edit.name') }}</label><input class="input" id="name" name="name" value="{{ old('name', $patient->name) }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field @error('email') has-error @enderror"><label class="label" for="email">{{ __('patients.edit.email') }}</label><input class="input" id="email" type="email" name="email" value="{{ old('email', $patient->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label class="label" for="gender">{{ __('patients.edit.gender') }}</label><select class="select" id="gender" name="gender"><option value="">{{ __('patients.edit.not_set') }}</option>@foreach (['female', 'male', 'other'] as $k)<option value="{{ $k }}" @selected(old('gender', $patient->gender) === $k)>{{ __('common.gender.'.$k) }}</option>@endforeach</select></div>
    <div class="field @error('dob') has-error @enderror"><label class="label" for="dob">{{ __('patients.edit.dob') }}</label><input class="input" id="dob" type="date" name="dob" value="{{ old('dob', $patient->dob?->toDateString()) }}">@error('dob')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label class="label" for="address">{{ __('patients.edit.address') }}</label><input class="input" id="address" name="address" value="{{ old('address', $patient->address) }}"></div>
    <div class="field full"><label class="label" for="alerts">{{ __('patients.edit.alerts') }} <span class="opt">{{ __('patients.edit.alerts_hint') }}</span></label><textarea class="textarea" id="alerts" name="alerts" rows="3">{{ old('alerts', $patient->alerts) }}</textarea></div>
  </div></div>
  <div class="form-actions sticky-actions"><a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">{{ __('patients.edit.cancel') }}</a><button class="btn btn-primary" type="submit"><x-icon name="check" :size="17" /> {{ __('patients.edit.save') }}</button></div>
</form>
@endsection
