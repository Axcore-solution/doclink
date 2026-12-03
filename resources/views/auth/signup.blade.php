@extends('layouts.guest')
@section('title', __('guest.signup.title'))
@section('content')
@php
  $err = fn ($f) => $errors->has($f) ? 'has-error' : '';
  $ico = fn ($n, $s = 17) => \App\Support\Icons::svg($n, $s);
@endphp
<div class="auth-card signup-card {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Doclink" width="52" height="52">
  <h1>{{ __('guest.signup.heading') }}</h1>
  <p class="sub">{{ __('guest.signup.sub') }}</p>
  <p class="trial-line">{!! $ico('check', 16) !!} {{ __('guest.signup.trial_line') }}</p>

  @if ($errors->any())
    <div class="callout danger" role="alert" style="margin-bottom:18px">
      {!! $ico('alert', 18) !!}
      <div>{{ $errors->first() }}</div>
    </div>
  @endif

  <form method="POST" action="{{ route('signup') }}" novalidate data-signup>
    @csrf
    <input type="hidden" name="_trap" value="{{ $trap }}">
    <input type="hidden" name="timezone" value="{{ old('timezone') }}" data-tz>
    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" value=""></label></div>

    <div class="field {{ $err('business_name') }}">
      <label class="label" for="business_name">{{ __('guest.signup.clinic_name') }}</label>
      <div class="input-group">
        <span class="lead">{!! $ico('building', 17) !!}</span>
        <input class="input" id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" maxlength="120" autocomplete="organization" required autofocus placeholder="{{ __('guest.signup.clinic_placeholder') }}">
      </div>
      @error('business_name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field {{ $err('name') }}">
      <label class="label" for="name">{{ __('guest.signup.your_name') }}</label>
      <div class="input-group">
        <span class="lead">{!! $ico('id-card', 17) !!}</span>
        <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required placeholder="{{ __('guest.signup.name_placeholder') }}">
      </div>
      @error('name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field {{ $err('email') }}">
      <label class="label" for="email">{{ __('common.email') }}</label>
      <div class="input-group">
        <span class="lead">{!! $ico('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" maxlength="160" autocomplete="email" inputmode="email" autocapitalize="none" required placeholder="{{ __('guest.email_placeholder') }}">
      </div>
      @error('email')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field {{ $err('password') }}">
      <label class="label" for="password">{{ __('guest.password') }}</label>
      <div class="input-group">
        <span class="lead">{!! $ico('lock', 17) !!}</span>
        <input class="input" id="password" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="128" required placeholder="{{ __('guest.signup.password_placeholder') }}" style="padding-right:46px">
        <span class="trail"><button type="button" class="pw-toggle" data-toggle-password="#password" aria-label="{{ __('guest.show_password') }}" aria-pressed="false">{!! $ico('eye', 18) !!}</button></span>
      </div>
      @error('password')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field {{ $err('phone') }}">
      <label class="label" for="phone">{{ __('guest.signup.phone') }} <span class="faint">({{ __('guest.signup.optional') }})</span></label>
      <div class="input-group">
        <span class="lead">{!! $ico('phone', 17) !!}</span>
        <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" inputmode="tel">
      </div>
      @error('phone')<span class="error">{{ $message }}</span>@enderror
    </div>

    <label class="check signup-check"><input type="checkbox" name="is_doctor" value="1" @checked(old('is_doctor'))> <span>{{ __('guest.signup.also_doctor') }}</span></label>
    <div class="{{ $err('terms') }}">
      <label class="check signup-check"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))> <span>{!! __('guest.signup.agree', ['terms' => '<a href="https://axcore.org/terms-conditions/" target="_blank" rel="noopener">'.e(__('guest.signup.terms')).'</a>', 'privacy' => '<a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">'.e(__('guest.signup.privacy')).'</a>']) !!}</span></label>
      @error('terms')<span class="error">{{ $message }}</span>@enderror
    </div>

    <div class="signup-cta">
      <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('guest.signup.submit') }} {!! $ico('arrow-right', 18) !!}</button>
      <p class="fine">{{ __('guest.signup.fine') }}</p>
    </div>
  </form>

  <p class="alt">{{ __('guest.signup.have_account') }} <a href="{{ route('login') }}">{{ __('guest.login.submit') }}</a></p>
</div>
<script>(function(){try{var z=Intl.DateTimeFormat().resolvedOptions().timeZone;var i=document.querySelector('[data-tz]');if(z&&i)i.value=z;}catch(e){}})();</script>
@endsection
