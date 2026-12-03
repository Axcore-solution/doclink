@extends('layouts.app')
@section('title', $doctor->exists ? __('doctors.form.title_edit') : __('doctors.form.title_add'))
@section('content')
@php
  $ownerEdit = auth()->user()->hasRole('owner');
  $hours = old('hours', $doctor->working_hours ?? []);
  $dayLabels = \App\Models\Doctor::dayLabels();
  $step = \Axcore\CoreSaas\Support\Currencies::ALL[\App\Support\Fmt::currency()][3] === 0 ? '1' : '0.01';
  $sym = \App\Support\Fmt::symbol();
@endphp
@if ($ownerEdit)<a href="{{ route('doctors.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('doctors.index.title') }}</a>@endif
<div class="page-head" data-animate><div><h1>{{ $doctor->exists ? __('doctors.form.heading_edit', ['name' => $doctor->name]) : __('doctors.form.heading_add') }}</h1><p>{{ $ownerEdit ? __('doctors.form.subtitle') : __('doctors.login.my_profile_sub') }}</p></div></div>
<form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}" enctype="multipart/form-data" class="card form-card" style="max-width:860px" data-animate style="--i:1" novalidate>
  @csrf @if ($doctor->exists) @method('PUT') @endif
  <div class="form-section">
    <h3>{{ __('doctors.form.profile') }}</h3>
    <label class="dropzone" data-dropzone style="margin-bottom:16px"><span class="preview" style="border-radius:50%">@if ($doctor->photoUrl())<img src="{{ $doctor->photoUrl() }}" alt="">@else<img hidden alt=""><span class="ph" style="color:var(--ink-300)"><x-icon name="user-check" :size="30" :stroke="1.6" /></span>@endif</span>
      <span style="display:flex;flex-direction:column;gap:4px"><b style="font-size:14px">{{ __('doctors.form.photo_prefix') }} <span style="color:var(--indigo-600)">{{ __('doctors.form.browse') }}</span></b><span class="help" data-file-name>{{ __('doctors.form.photo_help') }}</span><input type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="sr-only"></span></label>
    @error('photo')<span class="error">{{ $message }}</span>@enderror
    <div class="fields">
      <div class="field full @error('name') has-error @enderror"><label class="label" for="name">{{ __('doctors.form.name') }}</label><input class="input" id="name" name="name" value="{{ old('name', $doctor->name) }}" required placeholder="{{ __('doctors.form.name_ph') }}" @disabled(! $ownerEdit)>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field"><label class="label" for="specialty">{{ __('doctors.form.specialty') }}</label><input class="input" id="specialty" name="specialty" value="{{ old('specialty', $doctor->specialty) }}" placeholder="{{ __('doctors.form.specialty_ph') }}"></div>
      <div class="field"><label class="label" for="qualification">{{ __('doctors.form.qualification') }}</label><input class="input" id="qualification" name="qualification" value="{{ old('qualification', $doctor->qualification) }}" placeholder="{{ __('doctors.form.qualification_ph') }}"></div>
      <div class="field"><label class="label" for="registration_no">{{ __('doctors.form.registration') }}</label><input class="input" id="registration_no" name="registration_no" value="{{ old('registration_no', $doctor->registration_no) }}"></div>
      <div class="field"><label class="label" for="languages">{{ __('doctors.form.languages') }}</label><input class="input" id="languages" name="languages" value="{{ old('languages', $doctor->languages) }}" placeholder="{{ __('doctors.form.languages_ph') }}"></div>
      <div class="field"><label class="label" for="phone">{{ __('doctors.form.phone') }} <span class="opt">{{ __('doctors.form.optional') }}</span></label><input class="input" id="phone" type="tel" inputmode="tel" autocomplete="tel" name="phone" value="{{ old('phone', $doctor->phone) }}"></div>
      <div class="field full"><label class="label" for="bio">{{ __('doctors.form.about') }}</label><textarea class="textarea" id="bio" name="bio" rows="4" placeholder="{{ __('doctors.form.about_ph') }}">{{ old('bio', $doctor->bio) }}</textarea></div>
    </div>
  </div>
  @unless ($doctor->exists)
  <div class="form-section">
    <h3>{{ __('doctors.form.login') }}</h3>
    @if ($canLinkSelf)<label class="check"><input type="checkbox" name="is_me" value="1" {{ old('is_me') ? 'checked' : '' }} id="is_me"> {{ __('doctors.form.is_me') }}</label>@endif
    <div class="field mt-3 @error('email') has-error @enderror" id="email-box"><label class="label" for="email">{{ __('doctors.form.doctor_email') }}</label><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="doctor@email.com"><span class="help">{{ __('doctors.form.email_help') }}</span>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
  </div>
  @endunless
  @if ($ownerEdit)
  <div class="form-section">
    <h3>{{ __('doctors.form.booking') }}</h3>
    <div class="fields">
      <div class="field"><label class="label" for="slot_minutes">{{ __('doctors.form.slot_minutes') }}</label><input class="input" id="slot_minutes" type="number" inputmode="numeric" name="slot_minutes" min="5" max="120" step="5" value="{{ old('slot_minutes', $doctor->slot_minutes ?: 20) }}"></div>
      <div class="field"><label class="label" for="fee">{{ __('doctors.form.clinic_fee') }}</label><div class="input-group"><span class="lead">{{ $sym }}</span><input class="input" id="fee" type="number" inputmode="decimal" step="{{ $step }}" min="0" name="fee" value="{{ old('fee', $doctor->exists ? \App\Support\Fmt::raw($doctor->fee()) : '') }}"></div></div>
      <div class="field"><label class="label" for="online_fee">{{ __('doctors.form.online_fee') }}</label><div class="input-group"><span class="lead">{{ $sym }}</span><input class="input" id="online_fee" type="number" inputmode="decimal" step="{{ $step }}" min="0" name="online_fee" value="{{ old('online_fee', $doctor->exists ? \App\Support\Fmt::raw($doctor->onlineFee()) : '') }}"></div></div>
      <div class="field" style="justify-content:flex-end;gap:10px"><label class="check"><input type="checkbox" name="accepts_clinic" value="1" {{ old('accepts_clinic', $doctor->accepts_clinic) ? 'checked' : '' }}> {{ __('doctors.form.accepts_clinic') }}</label><label class="check"><input type="checkbox" name="accepts_online" value="1" {{ old('accepts_online', $doctor->accepts_online) ? 'checked' : '' }}> {{ __('doctors.form.accepts_online') }}</label><label class="check"><input type="checkbox" name="public" value="1" {{ old('public', $doctor->exists ? $doctor->public : true) ? 'checked' : '' }}> {{ __('doctors.form.public_visible') }}</label></div>
    </div>
  </div>
  <div class="form-section">
    <h3>{{ __('doctors.form.timings') }}</h3><p>{{ __('doctors.form.timings_help') }}</p>
    @foreach ($dayLabels as $k => $label)
      @php $w = $hours[$k] ?? []; @endphp
      <div class="hrs-row" style="display:grid;grid-template-columns:110px 1fr 1fr;gap:10px;align-items:center;margin-bottom:10px">
        <b style="font-size:14px">{{ $label }}</b>
        @foreach ([0, 1] as $s)
          <div class="hrs-cell" style="display:flex;gap:6px;align-items:center"><input class="input" type="time" name="hours[{{ $k }}][{{ $s }}][0]" value="{{ $w[$s][0] ?? '' }}" aria-label="{{ __('doctors.form.from_aria', ['day' => $label]) }}"><span class="muted">{{ __('doctors.form.to') }}</span><input class="input" type="time" name="hours[{{ $k }}][{{ $s }}][1]" value="{{ $w[$s][1] ?? '' }}" aria-label="{{ __('doctors.form.until_aria', ['day' => $label]) }}"></div>
        @endforeach
      </div>
    @endforeach
    @error('hours.*')<span class="error">{{ __('doctors.form.timings_error') }}</span>@enderror
  </div>
  @else
  <div class="form-section">
    <div class="field"><span class="label">{{ __('doctors.index.public_link') }}</span><input class="input" readonly value="{{ route('doctor.public', $doctor->slug) }}" onclick="this.select()" aria-label="{{ __('doctors.index.public_link') }}"></div>
    <div class="field mt-3"><span class="label">{{ __('doctors.index.calendar_feed') }} <span class="opt">({{ __('doctors.index.calendar_feed_hint') }})</span></span><input class="input" readonly value="{{ route('calendar.feed', $doctor->calendar_token) }}" onclick="this.select()" aria-label="{{ __('doctors.index.calendar_feed') }}"></div>
  </div>
  @endif
  <div class="form-actions"><a href="{{ $ownerEdit ? route('doctors.index') : route('dashboard') }}" class="btn btn-secondary">{{ __('doctors.form.cancel') }}</a><button class="btn btn-primary" type="submit"><x-icon name="check" :size="17" /> {{ __('doctors.form.save') }}</button></div>
</form>
@endsection
@push('scripts')<script>(function(){var c=document.getElementById('is_me'),b=document.getElementById('email-box');if(!c||!b)return;function s(){b.hidden=c.checked}c.addEventListener('change',s);s();})();</script>@endpush
