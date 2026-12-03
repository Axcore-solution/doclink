<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#ffffff">
@include('partials.theme-head')
<title>@yield('title') · Doclink</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
</head>
<body>
<div class="auth">
  <section class="auth-art" aria-hidden="true">
    <span class="shape s1"></span><span class="shape s2"></span><span class="shape s3"></span><span class="stripe"></span>
    <a class="logo" href="/"><img src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="168" height="56"></a>
    <h2>{{ __('guest.art.title_a') }} <span>{{ __('guest.art.title_b') }}</span></h2>
    <p class="lead">{{ __('guest.art.lead') }}</p>
    <div class="auth-points">
      <div><span class="ic">{!! \App\Support\Icons::svg('user-plus', 18) !!}</span>{{ __('guest.art.point1') }}</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('alert', 18) !!}</span>{{ __('guest.art.point2') }}</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('id-card', 18) !!}</span>{{ __('guest.art.point3') }}</div>
    </div>
    <div class="made">
      <img src="/assets/brand/axcore-mark-white.png" alt="" width="20" height="20">
      <span>{{ __('guest.art.built_by') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions</a></span>
    </div>
  </section>

  <main class="auth-main">
    <div class="auth-top">
      <a class="auth-logo" href="/" aria-label="Doclink"><img class="brand-on-light" src="/assets/brand/doclink-logo.png" alt="Doclink" width="104" height="34"><img class="brand-on-dark" src="/assets/brand/doclink-logo-white.png" alt="" width="104" height="34"></a>
      <span class="auth-tools"><x-theme-toggle /><x-lang-switch /></span>
    </div>
    @yield('content')
    <div class="auth-foot">
      © {{ date('Y') }} Doclink · {{ __('public.layout.powered_by') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a>
      · <a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">{{ __('guest.privacy') }}</a>
    </div>
  </main>
</div>
@php
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => null];
@endphp
<div class="toasts" aria-live="polite"></div>
@php $i18n = ['locale' => \Axcore\CoreSaas\Support\Locales::htmlLang(), 'dismiss' => __('app.js.dismiss'), 'cancel' => __('app.js.cancel'), 'confirm' => __('app.js.confirm'), 'areYouSure' => __('app.js.are_you_sure'), 'close' => __('app.js.close'), 'loading' => __('app.js.loading'), 'signed' => __('app.js.signed')]; @endphp
<script>window.I18N = @json($i18n);</script>
<script type="application/json" id="flash-data">@json($flash)</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
</body>
</html>
