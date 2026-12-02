<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#0a0e23">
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
    <a class="logo" href="/"><img src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="158" height="34"></a>
    <h2>Run your clinic, <span>not your paperwork.</span></h2>
    <p class="lead">Appointments, patient files, prescriptions and billing in one place, on your phone or desktop.</p>
    <div class="auth-points">
      <div><span class="ic">{!! \App\Support\Icons::svg('user-plus', 18) !!}</span>Online booking page for every doctor</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('alert', 18) !!}</span>Patient files and prescriptions in one tap</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('id-card', 18) !!}</span>Letterhead PDFs, invoices and clear accounts</div>
    </div>
    <div class="made">
      <img src="/assets/brand/axcore-mark-white.png" alt="" width="20" height="20">
      <span>Doclink is built by <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions</a></span>
    </div>
  </section>

  <main class="auth-main">
    @yield('content')
    <div class="auth-foot">
      © {{ date('Y') }} Doclink · Powered by <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a>
      · <a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">Privacy</a>
    </div>
  </main>
</div>
@php
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => null];
@endphp
<div class="toasts" aria-live="polite"></div>
<script type="application/json" id="flash-data">@json($flash)</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
</body>
</html>
