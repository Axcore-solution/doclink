@extends('layouts.guest')
@section('title', __('guest.login.title'))
@section('content')
<div class="auth-card {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Doclink" width="52" height="52">
  <h1>{{ __('guest.login.heading') }}</h1>
  <p class="sub">{{ __('guest.login.sub') }}</p>

  @if ($errors->any())
    <div class="callout danger" role="alert" style="margin-bottom:18px">
      {!! \App\Support\Icons::svg('alert', 18) !!}
      <div>{{ $errors->first() }}</div>
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="field">
      <label class="label" for="email">{{ __('common.email') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="{{ __('guest.email_placeholder') }}">
      </div>
    </div>
    <div class="field">
      <label class="label" for="password">{{ __('guest.password') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('lock', 17) !!}</span>
        <input class="input" id="password" type="password" name="password" autocomplete="current-password" required placeholder="{{ __('guest.login.password_placeholder') }}" style="padding-right:46px">
        <span class="trail"><button type="button" class="pw-toggle" data-toggle-password="#password" aria-label="{{ __('guest.show_password') }}" aria-pressed="false">{!! \App\Support\Icons::svg('eye', 18) !!}</button></span>
      </div>
    </div>
    <div class="row">
      <label class="check"><input type="checkbox" name="remember" value="1"> {{ __('guest.login.remember') }}</label>
      <a href="{{ route('password.request') }}">{{ __('guest.login.forgot') }}</a>
    </div>
    <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('guest.login.submit') }} {!! \App\Support\Icons::svg('arrow-right', 18) !!}</button>
  </form>

  <p class="alt">{{ __('guest.login.new_here') }} <a href="{{ route('signup') }}">{{ __('guest.login.start_trial') }}</a><br><a href="/#demo">{{ __('guest.login.request_demo') }}</a></p>
</div>
@endsection
