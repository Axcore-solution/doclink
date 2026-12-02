@extends('layouts.app')
@section('title', $doctor->exists ? 'Edit doctor' : 'Add doctor')
@section('content')
@php $hours = old('hours', $doctor->working_hours ?? []); @endphp
<a href="{{ route('doctors.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Doctors</a>
<div class="page-head" data-animate><div><h1>{{ $doctor->exists ? 'Edit '.$doctor->name : 'Add a doctor' }}</h1><p>This appears on their public page, so patients can see who they are booking.</p></div></div>
<form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}" enctype="multipart/form-data" class="card form-card" style="max-width:860px" data-animate style="--i:1" novalidate>
  @csrf @if ($doctor->exists) @method('PUT') @endif
  <div class="form-section">
    <h3>Profile</h3>
    <label class="dropzone" data-dropzone style="margin-bottom:16px"><span class="preview" style="border-radius:50%">@if ($doctor->photoUrl())<img src="{{ $doctor->photoUrl() }}" alt="">@else<img hidden alt=""><span class="ph" style="color:var(--ink-300)"><x-icon name="user-check" :size="30" :stroke="1.6" /></span>@endif</span>
      <span style="display:flex;flex-direction:column;gap:4px"><b style="font-size:14px">Photo: drop here, or <span style="color:var(--indigo-600)">browse</span></b><span class="help" data-file-name>A clear, front-facing photo works best. JPG or PNG, up to 4 MB</span><input type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="sr-only"></span></label>
    @error('photo')<span class="error">{{ $message }}</span>@enderror
    <div class="fields">
      <div class="field full @error('name') has-error @enderror"><label class="label" for="name">Name</label><input class="input" id="name" name="name" value="{{ old('name', $doctor->name) }}" required placeholder="e.g. Dr. Sara Rossi">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
      <div class="field"><label class="label" for="specialty">Speciality</label><input class="input" id="specialty" name="specialty" value="{{ old('specialty', $doctor->specialty) }}" placeholder="e.g. Dentist, Cardiologist"></div>
      <div class="field"><label class="label" for="qualification">Qualifications</label><input class="input" id="qualification" name="qualification" value="{{ old('qualification', $doctor->qualification) }}" placeholder="e.g. MD, MSc"></div>
      <div class="field"><label class="label" for="registration_no">Registration number</label><input class="input" id="registration_no" name="registration_no" value="{{ old('registration_no', $doctor->registration_no) }}"></div>
      <div class="field"><label class="label" for="languages">Languages</label><input class="input" id="languages" name="languages" value="{{ old('languages', $doctor->languages) }}" placeholder="English, Italian"></div>
      <div class="field"><label class="label" for="phone">Phone <span class="opt">(optional)</span></label><input class="input" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}"></div>
      <div class="field full"><label class="label" for="bio">About</label><textarea class="textarea" id="bio" name="bio" rows="4" placeholder="Experience, areas of focus, approach to patients">{{ old('bio', $doctor->bio) }}</textarea></div>
    </div>
  </div>
  @unless ($doctor->exists)
  <div class="form-section">
    <h3>Login</h3>
    @if ($canLinkSelf)<label class="check"><input type="checkbox" name="is_me" value="1" {{ old('is_me') ? 'checked' : '' }} id="is_me"> This doctor is me (use my own login)</label>@endif
    <div class="field mt-3 @error('email') has-error @enderror" id="email-box"><label class="label" for="email">Doctor's email</label><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="doctor@email.com"><span class="help">They log in with this email. Appointment notifications are sent here. A temporary password is shown after saving.</span>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
  </div>
  @endunless
  <div class="form-section">
    <h3>Booking</h3>
    <div class="fields">
      <div class="field"><label class="label" for="slot_minutes">Minutes per appointment</label><input class="input" id="slot_minutes" type="number" name="slot_minutes" min="5" max="120" step="5" value="{{ old('slot_minutes', $doctor->slot_minutes ?: 20) }}"></div>
      <div class="field"><label class="label" for="fee">Clinic visit fee</label><div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span><input class="input" id="fee" type="number" step="0.01" min="0" name="fee" value="{{ old('fee', $doctor->exists ? number_format($doctor->fee(), 2, '.', '') : '') }}"></div></div>
      <div class="field"><label class="label" for="online_fee">Online consultation fee</label><div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span><input class="input" id="online_fee" type="number" step="0.01" min="0" name="online_fee" value="{{ old('online_fee', $doctor->exists ? number_format($doctor->onlineFee(), 2, '.', '') : '') }}"></div></div>
      <div class="field" style="justify-content:flex-end;gap:10px"><label class="check"><input type="checkbox" name="accepts_clinic" value="1" {{ old('accepts_clinic', $doctor->accepts_clinic) ? 'checked' : '' }}> Accepts clinic visits</label><label class="check"><input type="checkbox" name="accepts_online" value="1" {{ old('accepts_online', $doctor->accepts_online) ? 'checked' : '' }}> Accepts online consultations</label><label class="check"><input type="checkbox" name="public" value="1" {{ old('public', $doctor->exists ? $doctor->public : true) ? 'checked' : '' }}> Public page is visible</label></div>
    </div>
  </div>
  <div class="form-section">
    <h3>Weekly timings</h3><p>Up to two sessions per day (for example morning and evening). Leave a day empty if the doctor does not work.</p>
    @foreach (\App\Models\Doctor::DAYS as $k => $label)
      @php $w = $hours[$k] ?? []; @endphp
      <div style="display:grid;grid-template-columns:110px 1fr 1fr;gap:10px;align-items:center;margin-bottom:10px">
        <b style="font-size:14px">{{ $label }}</b>
        @foreach ([0, 1] as $s)
          <div style="display:flex;gap:6px;align-items:center"><input class="input" style="height:40px" type="time" name="hours[{{ $k }}][{{ $s }}][0]" value="{{ $w[$s][0] ?? '' }}" aria-label="{{ $label }} from"><span class="muted">to</span><input class="input" style="height:40px" type="time" name="hours[{{ $k }}][{{ $s }}][1]" value="{{ $w[$s][1] ?? '' }}" aria-label="{{ $label }} until"></div>
        @endforeach
      </div>
    @endforeach
    @error('hours.*')<span class="error">Please check the timings: each end time must be after its start time.</span>@enderror
  </div>
  <div class="form-actions"><a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a><button class="btn btn-primary" type="submit"><x-icon name="check" :size="17" /> Save doctor</button></div>
</form>
@endsection
@push('scripts')<script>(function(){var c=document.getElementById('is_me'),b=document.getElementById('email-box');if(!c||!b)return;function s(){b.hidden=c.checked}c.addEventListener('change',s);s();})();</script>@endpush
