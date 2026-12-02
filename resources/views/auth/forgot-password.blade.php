@extends('layouts.guest')
@section('title', __('guest.forgot.title'))
@section('content')
<div class="auth-card {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Doclink" width="52" height="52">
  <h1>{{ __('guest.forgot.heading') }}</h1>
  <p class="sub">{{ __('guest.forgot.sub') }}</p>

  @if (session('sent'))
    <div class="callout info" role="status" style="margin-bottom:18px">
      {!! \App\Support\Icons::svg('mail', 18) !!}
      <div><b>{{ __('guest.forgot.sent_title') }}</b> {{ __('guest.forgot.sent_text') }}</div>
    </div>
  @endif
  @error('email')
    <div class="callout danger" role="alert" style="margin-bottom:18px">{!! \App\Support\Icons::svg('alert', 18) !!}<div>{{ $message }}</div></div>
  @enderror

  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field">
      <label class="label" for="email">{{ __('common.email') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="{{ __('guest.email_placeholder') }}">
      </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:22px">{{ __('guest.forgot.submit') }}</button>
  </form>
  <p class="alt"><a href="{{ route('login') }}">{{ __('guest.forgot.back') }}</a></p>
</div>
@endsection
