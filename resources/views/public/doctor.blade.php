@extends('layouts.public')
@section('title', $doctor->name)
@section('description', trim(($doctor->specialty ? $doctor->specialty.': ' : '').__('public.doctor.meta', ['doctor' => $doctor->name, 'clinic' => $org->name])))
@section('head')
<link rel="canonical" href="{{ route('doctor.public', $doctor->slug) }}">
<meta property="og:title" content="{{ $doctor->name }}{{ $doctor->specialty ? ', '.$doctor->specialty : '' }}">
<meta property="og:description" content="{{ __('public.layout.description', ['clinic' => $org->name]) }}">
@if ($doctor->photoUrl())<meta property="og:image" content="{{ $doctor->photoUrl() }}">@endif
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'Physician', 'name' => $doctor->name, 'medicalSpecialty' => $doctor->specialty, 'description' => $doctor->bio, 'image' => $doctor->photoUrl(), 'url' => route('doctor.public', $doctor->slug), 'telephone' => $doctor->phone ?: $org->phone, 'worksFor' => ['@type' => 'MedicalClinic', 'name' => $org->name, 'address' => $org->address]]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<style>
  .doc-hero{display:grid;grid-template-columns:auto 1fr;gap:26px;align-items:center;padding:26px;margin-bottom:18px}
  .doc-photo{width:150px;height:150px;border-radius:28px;object-fit:cover;box-shadow:var(--shadow-md);background:linear-gradient(135deg,var(--indigo-100),var(--teal-100))}
  .doc-photo.ph{display:grid;place-items:center;font:700 46px var(--font-display);color:#fff;background:linear-gradient(135deg,#0f8f80,#1675b8)}
  .doc-hero h1{font-size:30px;line-height:1.15}
  .chips{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
  .chip{display:inline-flex;align-items:center;gap:7px;padding:6px 12px;border-radius:999px;background:var(--indigo-50);color:var(--indigo-700);font-size:13px;font-weight:600}
  .book-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:18px;align-items:start}
  .dates{display:flex;gap:8px;overflow-x:auto;padding:4px 2px 10px;scrollbar-width:thin}
  .date-btn{flex:none;width:64px;min-height:68px;padding:10px 0;border-radius:14px;border:1.5px solid var(--border-strong);background:var(--input-bg);color:var(--ink-900);cursor:pointer;text-align:center;transition:all .2s var(--ease)}
  .date-btn small{display:block;font-size:11px;font-weight:600;color:var(--ink-400);text-transform:uppercase}
  .date-btn b{font:600 19px var(--font-display)}
  .date-btn:hover{border-color:var(--indigo-300)}
  .date-btn.on{background:var(--btn-to);border-color:var(--btn-to);color:#fff}
  .date-btn.on small{color:rgba(255,255,255,.88)}.date-btn.on b{color:#fff}.date-btn b{color:inherit}
  .date-btn.off{opacity:.4}
  .slots{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:10px;min-height:60px}
  .slot{min-height:48px;padding:10px 0;border-radius:11px;border:1.5px solid var(--border-strong);background:var(--input-bg);color:var(--ink-900);font-weight:600;font-size:15px;cursor:pointer;transition:all .15s}
  .slot:hover{border-color:var(--indigo-400)}
  .slot.on{background:var(--btn-to);color:#fff;border-color:var(--btn-to);box-shadow:0 8px 18px -8px rgba(15,143,128,.7)}
  .hours-row{display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid var(--ink-100);font-size:14px}
  .hours-row:last-child{border:0}
  @media (max-width:820px){.doc-hero{grid-template-columns:1fr;text-align:left}.doc-photo{width:110px;height:110px;border-radius:22px}.book-grid{grid-template-columns:minmax(0,1fr)}}
</style>
@endsection
@section('content')
@php
  $days = [];
  for ($i = 0; $i <= 20; $i++) { $d = today()->addDays($i); $days[] = ['date' => $d->toDateString(), 'dow' => \App\Support\Fmt::weekday($d), 'day' => $d->format('j'), 'mon' => \App\Support\Fmt::month($d), 'open' => count($doctor->windowsFor($d)) > 0]; }
@endphp
<section class="card doc-hero" data-animate>
  @if ($doctor->photoUrl())<img class="doc-photo" src="{{ $doctor->photoUrl() }}" alt="{{ $doctor->name }}">@else<span class="doc-photo ph">{{ mb_strtoupper(mb_substr(preg_replace('/^(dr\.?|prof\.?)\s+/i', '', $doctor->name), 0, 1)) }}</span>@endif
  <div>
    <h1>{{ $doctor->name }}</h1>
    @if ($doctor->qualification)<p class="muted mt-1">{{ $doctor->qualification }}</p>@endif
    <div class="chips">
      @if ($doctor->specialty)<span class="chip"><x-icon name="sparkles" :size="15" /> {{ $doctor->specialty }}</span>@endif
      @if ($doctor->languages)<span class="chip"><x-icon name="users" :size="15" /> {{ $doctor->languages }}</span>@endif
      @if ($doctor->registration_no)<span class="chip"><x-icon name="shield" :size="15" /> {{ __('public.doctor.reg') }} {{ $doctor->registration_no }}</span>@endif
      @if ($doctor->accepts_clinic)<span class="chip"><x-icon name="building" :size="15" /> {{ __('public.doctor.clinic_visit') }} {{ $doctor->fee_cents ? \App\Support\Money::format($doctor->fee()) : '' }}</span>@endif
      @if ($doctor->accepts_online)<span class="chip"><x-icon name="eye" :size="15" /> {{ __('public.doctor.online') }} {{ $doctor->online_fee_cents ? \App\Support\Money::format($doctor->onlineFee()) : '' }}</span>@endif
    </div>
  </div>
</section>

<div class="book-grid">
  <div class="stack">
    @if ($doctor->bio)
      <section class="card card-pad" data-animate style="--i:1"><h3>{{ __('public.doctor.about') }}</h3><p class="muted mt-2" style="white-space:pre-line">{{ $doctor->bio }}</p></section>
    @endif
    <section class="card card-pad" data-animate style="--i:2">
      <h3>{{ __('public.doctor.timings') }}</h3>
      <div class="mt-2">@foreach ($hours as $day => $t)<div class="hours-row"><span>{{ $day }}</span><b style="font-weight:{{ $t === __('common.closed') ? 500 : 600 }};color:{{ $t === __('common.closed') ? 'var(--ink-400)' : 'inherit' }}">{{ $t }}</b></div>@endforeach</div>
    </section>
    <section class="card card-pad" data-animate style="--i:3">
      <h3>{{ __('public.doctor.location') }}</h3>
      <p class="muted mt-2">{{ $org->name }}<br>{{ $org->address }}{{ $org->phone ? ' · '.$org->phone : '' }}</p>
    </section>
  </div>

  <form method="POST" action="{{ route('doctor.book', $doctor->slug) }}" class="card" id="book" data-animate style="--i:2" novalidate>
    @csrf
    <input type="hidden" name="starts_at" id="starts_at" value="{{ old('starts_at') }}">
    <div class="form-section">
      <h3>{{ __('public.doctor.book_title') }}</h3>
      <p>{{ __('public.doctor.book_sub') }}</p>
      <div class="dates" id="dates" role="tablist"></div>
      <div class="slots" id="slots" aria-live="polite"><span class="muted">{{ __('public.doctor.select_day') }}</span></div>
      @error('starts_at')<span class="error mt-2">{{ $message }}</span>@enderror
    </div>
    <div class="form-section">
      <div class="fields">
        @if ($doctor->accepts_online && $doctor->accepts_clinic)
          <div class="field full">
            <span class="label">{{ __('public.doctor.visit_type') }}</span>
            <div class="choice-grid" style="grid-template-columns:1fr 1fr">
              <label class="choice"><input type="radio" name="type" value="clinic" {{ old('type', 'clinic') === 'clinic' ? 'checked' : '' }}><span class="box"><b>{{ __('public.doctor.in_clinic') }}</b><small>{{ __('public.doctor.visit_clinic', ['clinic' => $org->name]) }}</small></span></label>
              <label class="choice"><input type="radio" name="type" value="online" {{ old('type') === 'online' ? 'checked' : '' }}><span class="box"><b>{{ __('public.doctor.online') }}</b><small>{{ __('public.doctor.online_hint') }}</small></span></label>
            </div>
          </div>
        @elseif ($doctor->accepts_online)<input type="hidden" name="type" value="online">@else<input type="hidden" name="type" value="clinic">@endif
        <div class="field full @error('name') has-error @enderror"><label class="label" for="name">{{ __('public.doctor.your_name') }}</label><input class="input" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" autocapitalize="words">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('phone') has-error @enderror"><label class="label" for="phone">{{ __('common.phone') }}</label><input class="input" id="phone" type="tel" inputmode="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="+39 ...">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('email') has-error @enderror"><label class="label" for="email">{{ __('common.email') }} <span class="opt">({{ __('public.doctor.for_confirmation') }})</span></label><input class="input" id="email" type="email" inputmode="email" name="email" value="{{ old('email') }}" autocomplete="email" autocapitalize="off">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field full"><label class="label" for="reason">{{ __('public.doctor.reason') }} <span class="opt">({{ __('common.optional') }})</span></label><input class="input" id="reason" name="reason" value="{{ old('reason') }}" placeholder="{{ __('public.doctor.reason_placeholder') }}"></div>
      </div>
    </div>
    <div class="form-actions"><button type="submit" class="btn btn-primary btn-lg btn-block" id="submit" disabled><x-icon name="calendar" :size="18" /> {{ __('public.doctor.confirm') }}</button></div>
  </form>
</div>
@endsection
@section('scripts')
<script>
(function () {
  var open = {!! json_encode($days) !!};
  var L = {!! json_encode(['loading' => __('public.doctor.js_loading'), 'none' => __('public.doctor.js_none'), 'error' => __('public.doctor.js_error')], JSON_UNESCAPED_UNICODE) !!};
  var url = {!! json_encode(route('doctor.slots', $doctor->slug)) !!};
  var dates = document.getElementById('dates'), slots = document.getElementById('slots'), field = document.getElementById('starts_at'), submit = document.getElementById('submit');
  var current = null;
  function pick(d, btn, auto) {
    [].forEach.call(dates.children, function (b) { b.classList.remove('on'); }); btn.classList.add('on');
    slots.innerHTML = '<span class="muted">' + L.loading + '</span>'; field.value = ''; submit.disabled = true;
    fetch(url + '?date=' + d.date, { headers: { Accept: 'application/json' } }).then(function (r) { return r.json(); }).then(function (j) {
      slots.innerHTML = '';
      if (!j.slots.length) {
        if (auto) { var nxt = open.slice(open.indexOf(d) + 1).find(function (x) { return x.open; }); if (nxt) { pick(nxt, dates.children[open.indexOf(nxt)], true); return; } }
        slots.innerHTML = '<span class="muted">' + L.none + '</span>'; return;
      }
      j.slots.forEach(function (s) {
        var b = document.createElement('button'); b.type = 'button'; b.className = 'slot'; b.textContent = s.label; b.setAttribute('aria-pressed', 'false');
        b.addEventListener('click', function () { [].forEach.call(slots.children, function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); }); b.classList.add('on'); b.setAttribute('aria-pressed', 'true'); field.value = s.value; submit.disabled = false; });
        slots.appendChild(b);
      });
    }).catch(function () { slots.innerHTML = '<span class="error">' + L.error + '</span>'; });
  }
  var first = null;
  open.forEach(function (d) {
    var b = document.createElement('button'); b.type = 'button'; b.className = 'date-btn' + (d.open ? '' : ' off');
    b.innerHTML = '<small>' + d.dow + '</small><b>' + d.day + '</b><small>' + d.mon + '</small>';
    b.addEventListener('click', function () { pick(d, b); });
    dates.appendChild(b); if (d.open && !first) first = [d, b];
  });
  if (first) pick(first[0], first[1], true);
  @if ($errors->any()) document.getElementById('book').scrollIntoView(); @endif
})();
</script>
@endsection
