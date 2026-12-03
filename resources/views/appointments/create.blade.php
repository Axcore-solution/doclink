@extends('layouts.app')
@section('title', __('appointments.create.title'))
@section('content')
<a href="{{ route('appointments.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('appointments.create.back') }}</a>
<div class="page-head" data-animate><div><h1>{{ __('appointments.create.heading') }}</h1><p>{{ __('appointments.create.sub') }}</p></div></div>
@if ($doctors->isEmpty())
  <div class="card"><x-empty-state icon="user-check" :title="__('appointments.create.add_doctor_title')" :text="__('appointments.create.add_doctor_text')">@if (auth()->user()->hasRole('owner'))<a class="btn btn-primary" href="{{ route('doctors.create') }}"><x-icon name="plus" :size="17" /> {{ __('appointments.create.add_doctor') }}</a>@endif</x-empty-state></div>
@else
<form method="POST" action="{{ route('appointments.store') }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf
  <div class="form-section">
    <h3>{{ __('appointments.create.section_appt') }}</h3>
    <div class="fields">
      <div class="field @error('doctor_id') has-error @enderror"><label class="label" for="doctor_id">{{ __('appointments.create.doctor') }}</label>
        <select class="select" id="doctor_id" name="doctor_id" required>@foreach ($doctors as $d)<option value="{{ $d->id }}" @selected((int) old('doctor_id', $prefill['doctor'] ?? 0) === $d->id)>{{ $d->name }}{{ $d->specialty ? ' ('.$d->specialty.')' : '' }}</option>@endforeach</select>@error('doctor_id')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field @error('starts_at') has-error @enderror"><label class="label" for="starts_at">{{ __('appointments.create.datetime') }}</label>
        <input class="input" id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', now()->addHour()->minute(0)->format('Y-m-d\TH:i')) }}" required>@error('starts_at')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field full"><span class="label" id="type-label">{{ __('appointments.create.visit_type') }}</span>
        <div class="choice-grid two" role="radiogroup" aria-labelledby="type-label">
          <label class="choice"><input type="radio" name="type" value="clinic" {{ old('type', 'clinic') === 'clinic' ? 'checked' : '' }}><span class="box"><span class="choice-ic"><x-icon name="building" :size="18" /></span><b>{{ __('appointments.create.in_clinic') }}</b></span></label>
          <label class="choice"><input type="radio" name="type" value="online" {{ old('type') === 'online' ? 'checked' : '' }}><span class="box"><span class="choice-ic"><x-icon name="video" :size="18" /></span><b>{{ __('appointments.create.online') }}</b></span></label>
        </div></div>
    </div>
  </div>
  <div class="form-section">
    <h3>{{ __('appointments.create.section_patient') }}</h3>
    <div class="fields">
      <div class="field full @error('name') has-error @enderror"><label class="label" for="name">{{ __('appointments.create.name') }}</label><input class="input" id="name" name="name" value="{{ old('name', $prefill['name'] ?? '') }}" required autocomplete="off" autocapitalize="words" enterkeyhint="next">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field @error('phone') has-error @enderror"><label class="label" for="phone">{{ __('appointments.create.phone') }} <span class="opt">{{ __('appointments.create.phone_hint') }}</span></label><input class="input" id="phone" type="tel" inputmode="tel" name="phone" value="{{ old('phone', $prefill['phone'] ?? '') }}" required autocomplete="off" enterkeyhint="next">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field @error('email') has-error @enderror"><label class="label" for="email">{{ __('appointments.create.email') }} <span class="opt">{{ __('appointments.create.optional') }}</span></label><input class="input" id="email" type="email" inputmode="email" name="email" value="{{ old('email', $prefill['email'] ?? '') }}" autocomplete="off" autocapitalize="off" enterkeyhint="next">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field full"><label class="label" for="reason">{{ __('appointments.create.reason') }} <span class="opt">{{ __('appointments.create.optional') }}</span></label><input class="input" id="reason" name="reason" value="{{ old('reason') }}" autocapitalize="sentences" enterkeyhint="done"></div>
    </div>
  </div>
  <div class="form-actions sticky-actions"><a href="{{ route('appointments.index') }}" class="btn btn-secondary">{{ __('appointments.create.cancel') }}</a><button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('appointments.create.title') }}</button></div>
</form>
@endif
@endsection
