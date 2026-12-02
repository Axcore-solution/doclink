<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Patient card · {{ $org->name }}</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
<style>body{min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(70% 50% at 10% 0%,rgba(20,163,146,.18),transparent 60%),var(--bg)}.vcard{width:min(420px,100%);text-align:center;padding:30px 26px}.vcard .logo{max-height:56px;max-width:220px;margin:0 auto 10px}.status{width:76px;height:76px;border-radius:24px;display:grid;place-items:center;margin:20px auto 14px;background:var(--green-50);color:var(--green-700)}</style>
</head>
<body>
<main class="card vcard" data-animate>
  @if ($org->logoUrl())<img class="logo" src="{{ $org->logoUrl() }}" alt="{{ $org->name }}">@endif
  <div class="faint" style="font:600 15px var(--font-display)">{{ $org->name }}</div>
  <div class="status">{!! \App\Support\Icons::svg('check', 38, 2.6) !!}</div>
  <h1 style="font-size:22px">Valid patient card</h1>
  <p class="muted mt-1">{{ $displayName }} · {{ $patient->code() }}</p>
  <p class="muted mt-4" style="font-size:13px">Medical details are only visible to the clinic's staff.</p>
  <p class="muted mt-6" style="font-size:12px">Verified by Doclink · Powered by <a href="https://axcore.org" style="font-weight:600">Axcore Solutions</a></p>
</main>
</body>
</html>
