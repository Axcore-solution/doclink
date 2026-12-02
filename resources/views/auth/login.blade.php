@extends('layouts.guest')
@section('title', 'Sign in')
@section('content')
<div class="auth-card {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Doclink" width="52" height="52">
  <h1>Welcome back</h1>
  <p class="sub">Sign in to manage your clinic.</p>

  @if ($errors->any())
    <div class="callout danger" role="alert" style="margin-bottom:18px">
      {!! \App\Support\Icons::svg('alert', 18) !!}
      <div>{{ $errors->first() }}</div>
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="field">
      <label class="label" for="email">Email</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="you@yourclinic.com">
      </div>
    </div>
    <div class="field">
      <label class="label" for="password">Password</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('lock', 17) !!}</span>
        <input class="input" id="password" type="password" name="password" autocomplete="current-password" required placeholder="Your password" style="padding-right:46px">
        <span class="trail"><button type="button" class="pw-toggle" data-toggle-password="#password" aria-label="Show password" aria-pressed="false">{!! \App\Support\Icons::svg('eye', 18) !!}</button></span>
      </div>
    </div>
    <div class="row">
      <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
      <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-primary btn-lg btn-block">Sign in {!! \App\Support\Icons::svg('arrow-right', 18) !!}</button>
  </form>

  <p class="alt">New to Doclink? <a href="/#demo">Request a free demo</a></p>
</div>
@endsection
