@extends('layouts.guest')
@section('title', 'Reset your password')
@section('content')
<div class="auth-card {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Doclink" width="52" height="52">
  <h1>Forgot your password?</h1>
  <p class="sub">Enter your email and we'll send you a link to choose a new one.</p>

  @if (session('sent'))
    <div class="callout info" role="status" style="margin-bottom:18px">
      {!! \App\Support\Icons::svg('mail', 18) !!}
      <div><b>Check your inbox.</b> If an account exists for that email, a reset link is on its way.</div>
    </div>
  @endif
  @error('email')
    <div class="callout danger" role="alert" style="margin-bottom:18px">{!! \App\Support\Icons::svg('alert', 18) !!}<div>{{ $message }}</div></div>
  @enderror

  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field">
      <label class="label" for="email">Email</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="you@yourclinic.com">
      </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:22px">Send reset link</button>
  </form>
  <p class="alt"><a href="{{ route('login') }}">Back to sign in</a></p>
</div>
@endsection
