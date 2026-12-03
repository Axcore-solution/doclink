<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title') · {{ $org->name }}</title>
<meta name="description" content="@yield('description', __('public.layout.description', ['clinic' => $org->name]))">
<meta name="theme-color" content="#f3f4f9">
@include('partials.theme-head')
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
@yield('head')
<style>
  body{background:radial-gradient(60% 40% at 0% 0%,rgba(20,163,146,.14),transparent 60%),radial-gradient(50% 40% at 100% 0%,rgba(30,143,220,.12),transparent 60%),var(--bg)}
  .pub-top{display:flex;align-items:center;gap:12px;max-width:1080px;margin:0 auto;padding:20px 20px 0;padding-top:max(20px,env(safe-area-inset-top))}
  .pub-top img{max-height:42px;max-width:180px;width:auto;height:auto;background:var(--logo-tile);border-radius:8px;padding:2px}
  .pub-top b{font:600 16px var(--font-display);min-width:0;overflow-wrap:anywhere}
  .pub-lang{margin-left:auto}
  .pub-wrap{max-width:1080px;margin:0 auto;padding:22px 20px 60px}
  .pub-foot{max-width:1080px;margin:0 auto;padding:0 20px 36px;font-size:12.5px;color:var(--ink-400);display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px}
  .pub-foot a{font-weight:600;color:var(--ink-500)}
</style>
</head>
<body>
<header class="pub-top">
  @if ($org->logoUrl())<img src="{{ $org->logoUrl() }}" alt="{{ $org->name }}">@else<span class="avatar c1">{{ $org->initials() }}</span>@endif
  <b>{{ $org->name }}</b>
  <span class="pub-lang" style="display:flex;align-items:center;gap:6px"><x-theme-toggle /><x-lang-switch /></span>
</header>
<main class="pub-wrap">@yield('content')</main>
<footer class="pub-foot">
  <span>{{ $org->address }}{{ $org->phone ? ' · '.$org->phone : '' }}</span>
  <span>{{ __('public.layout.booking_by') }} · {{ __('public.layout.powered_by') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions</a></span>
</footer>
<div class="toasts"></div>
@php $i18n = ['locale' => \Axcore\CoreSaas\Support\Locales::htmlLang(), 'dismiss' => __('app.js.dismiss'), 'cancel' => __('app.js.cancel'), 'confirm' => __('app.js.confirm'), 'areYouSure' => __('app.js.are_you_sure'), 'close' => __('app.js.close'), 'loading' => __('app.js.loading'), 'signed' => __('app.js.signed')]; @endphp
<script>window.I18N = @json($i18n);</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
@yield('scripts')
</body>
</html>
