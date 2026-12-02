@php
  $nav = [
    ['Clinic', [
      ['dashboard', 'Dashboard', 'dashboard', 'dashboard'],
      ['appointments.index', 'Appointments', 'calendar', 'appointments.*'],
      ['patients.index', 'Patients', 'users', 'patients.*'],
      ['doctors.index', 'Doctors', 'user-check', 'doctors.*'],
    ]],
  ];
  if (auth()->user()->hasRole('owner')) {
    $nav[] = ['Finance', [
      ['accounting.index', 'Accounting', 'wallet', 'accounting.index'],
      ['accounting.report', 'Reports', 'chart', 'accounting.report'],
    ]];
    $nav[] = ['Account', [
      ['settings.edit', 'Clinic profile', 'building', 'settings.*'],
      ['billing.index', 'Billing', 'credit-card', 'billing.*'],
    ]];
  }
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => session('status_detail')];
  if (session('error')) $flash[] = ['type' => 'error', 'title' => session('error'), 'message' => null];
  if ($errors->any()) $flash[] = ['type' => 'error', 'title' => 'Please check the form', 'message' => $errors->first()];
  $planLabel = $subscription
      ? ($subscription->status === 'trialing' && $subscription->trial_ends_at
          ? 'Trial · '.max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))).' days left'
          : ucfirst($subscription->plan).' plan')
      : 'No active plan';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#08161f">
<title>@yield('title', 'Dashboard') · Doclink</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Doclink">
<link rel="preload" href="/assets/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
@stack('head')
</head>
<body>
<div class="shell">
  <aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <div class="sidebar-logo">
      <a href="{{ route('dashboard') }}" aria-label="Doclink home"><img src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="126" height="42"></a>
      <button class="btn btn-ghost btn-icon btn-sm menu-close" type="button" data-drawer-toggle aria-label="Close menu" style="color:#fff;display:none"><x-icon name="x" /></button>
    </div>

    @foreach ($nav as [$group, $items])
      <div class="nav-group">
        <div class="nav-label">{{ $group }}</div>
        @foreach ($items as [$route, $label, $icon, $pattern])
          <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
            <x-icon :name="$icon" :size="19" />
            <span>{{ $label }}</span>
            @if ($route === 'appointments.index' && $overdueCount > 0)
              <span class="nav-count">{{ $overdueCount }}</span>
            @endif
          </a>
        @endforeach
      </div>
    @endforeach

    <div class="sidebar-foot">
      <a href="{{ auth()->user()->hasRole('owner') ? route('settings.edit') : route('dashboard') }}" class="gym-card">
        @if ($org?->logoUrl())
          <span class="gym-logo"><img src="{{ $org->logoUrl() }}" alt=""></span>
        @else
          <span class="gym-logo initials">{{ $org?->initials() }}</span>
        @endif
        <span style="min-width:0">
          <b>{{ $org?->name }}</b>
          <small>{{ $planLabel }}</small>
        </span>
      </a>
      <a class="made-by" href="https://axcore.org" target="_blank" rel="noopener">
        <img src="/assets/brand/axcore-mark-white.png" alt="" width="18" height="18"> Built by Axcore Solutions
      </a>
    </div>
  </aside>
  <div class="drawer-backdrop" aria-hidden="true"></div>

  <div class="main">
    <header class="topbar">
      <button class="btn btn-ghost btn-icon menu-btn" type="button" data-drawer-toggle aria-label="Open menu" aria-controls="sidebar"><x-icon name="menu" :size="22" /></button>
      <a class="mobile-brand" href="{{ route('dashboard') }}" aria-label="Doclink home"><img src="/assets/brand/icon-192.png" alt="" style="border-radius:9px"></a>
      <div class="crumbs">
        <small>{{ $org?->name }}</small>
        <strong>@yield('title', 'Dashboard')</strong>
      </div>

      <form class="topbar-search" action="{{ route('patients.index') }}" method="GET" role="search">
        <x-icon name="search" :size="17" />
        <input type="search" name="q" placeholder="Search patients by name, phone or ID" value="{{ request()->routeIs('patients.index') ? request('q') : '' }}" aria-label="Search patients">
        <kbd>/</kbd>
      </form>

      <div class="topbar-actions">
        <a href="{{ route('appointments.create') }}" class="btn btn-primary enroll-btn"><x-icon name="calendar" :size="17" /> Book appointment</a>
        <div class="dropdown">
          <button type="button" class="avatar-btn" data-dropdown-toggle aria-label="Account menu">
            <x-avatar :name="auth()->user()->name" />
            <span class="avatar-meta"><b>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 22) }}</b><small>{{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'Staff') }}</small></span>
            <x-icon name="chevron-down" :size="16" class="faint" />
          </button>
          <div class="menu" role="menu">
            <div class="hd">{{ auth()->user()->email }}</div>
            @if (auth()->user()->hasRole('owner'))
              <a href="{{ route('settings.edit') }}" role="menuitem"><x-icon name="building" :size="17" /> Clinic profile</a>
              <a href="{{ route('billing.index') }}" role="menuitem"><x-icon name="credit-card" :size="17" /> Billing</a>
            @endif
            <a href="https://axcore.org" target="_blank" rel="noopener" role="menuitem"><x-icon name="external" :size="17" /> Axcore Solutions</a>
            <div class="sep"></div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" role="menuitem"><x-icon name="log-out" :size="17" /> Log out</button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="content" id="content">
      @yield('content')
    </main>

    <footer class="app-footer">
      <span>© {{ date('Y') }} {{ $org?->name }}</span>
      <span>Doclink is a product of <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a></span>
    </footer>
  </div>
</div>

<nav class="bottom-nav" aria-label="Quick navigation">
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><x-icon name="dashboard" :size="21" />Home</a>
  <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}"><x-icon name="users" :size="21" />Patients</a>
  <a href="{{ route('appointments.create') }}" aria-label="Book appointment"><span class="fab"><x-icon name="plus" :size="24" :stroke="2.4" /></span></a>
  <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.index') ? 'active' : '' }}">
    <x-icon name="calendar" :size="21" />Today
    @if ($overdueCount > 0)<span class="badge-dot"></span>@endif
  </a>
  <button type="button" data-drawer-toggle><x-icon name="menu" :size="21" />More</button>
</nav>

<div class="toasts" aria-live="polite"></div>
<script type="application/json" id="flash-data">@json($flash)</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
@stack('scripts')
</body>
</html>
