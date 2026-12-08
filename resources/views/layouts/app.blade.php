@php
  $isDoctorLogin = auth()->user()->isDoctorOnly();
  $myDoctor = $isDoctorLogin ? auth()->user()->doctorProfile() : null;
  $nav = [
    [__('app.nav.clinic'), array_values(array_filter([
      ['dashboard', __('app.nav.dashboard'), 'dashboard', 'dashboard'],
      ['appointments.index', __('app.nav.appointments'), 'calendar', 'appointments.*'],
      ['patients.index', __('app.nav.patients'), 'users', ['patients.*', 'visits.*']],
      $isDoctorLogin ? null : ['doctors.index', __('app.nav.doctors'), 'user-check', 'doctors.*'],
      $myDoctor ? [['doctors.edit', $myDoctor], __('app.nav.my_profile'), 'user-check', 'doctors.*'] : null,
    ]))],
  ];
  if (auth()->user()->hasRole('owner')) {
    $nav[] = [__('app.nav.finance'), [
      ['accounting.index', __('app.nav.accounting'), 'wallet', 'accounting.index'],
      ['accounting.report', __('app.nav.reports'), 'chart', 'accounting.report'],
    ]];
    $nav[] = [__('app.nav.account'), [
      ['settings.edit', __('app.nav.clinic_profile'), 'building', 'settings.*'],
      ['billing.index', __('app.nav.billing'), 'credit-card', 'billing.*'],
    ]];
  }
  $nav[count($nav) - 1][1][] = ['support.index', __('core-saas::support.nav'), 'info', 'support.*'];
  // the top bar shows where you are (the section), never a long page title that would have to be cut off
  $section = null;
  foreach ($nav as [, $items]) {
    foreach ($items as [$route, $label, , $pattern]) {
      if (! $section && request()->routeIs(...(array) $pattern)) { $section = [$label, is_array($route) ? route(...$route) : route($route)]; }
    }
  }
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => session('status_detail')];
  if (session('error')) $flash[] = ['type' => 'error', 'title' => session('error'), 'message' => null];
  if ($errors->any()) $flash[] = ['type' => 'error', 'title' => __('app.flash.check_form'), 'message' => $errors->first()];
  $planLabel = $subscription
      ? ($subscription->status === 'trialing' && $subscription->trial_ends_at
          ? trans_choice('app.plan.trial', $daysLeft = max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))), ['count' => $daysLeft])
          : (\Illuminate\Support\Facades\Lang::has('app.plan.'.$subscription->plan) ? __('app.plan.'.$subscription->plan) : __('app.plan.other', ['plan' => ucfirst($subscription->plan)])))
      : __('app.plan.none');
  $roleKey = auth()->user()->getRoleNames()->first() ?? 'staff';
  $roleLabel = \Illuminate\Support\Facades\Lang::has('app.role.'.$roleKey) ? __('app.role.'.$roleKey) : ucfirst($roleKey);
  $htmlLang = \Axcore\CoreSaas\Support\Locales::htmlLang();
  $curLocale = \Axcore\CoreSaas\Support\Locales::current();
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#f3f4f9">
@include('partials.theme-head', ['sidebar' => true])
<title>@yield('title', __('app.nav.dashboard')) · Doclink</title>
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
  <aside class="sidebar" id="sidebar" aria-label="{{ __('app.main_nav') }}">
    <div class="sidebar-logo">
      <a href="{{ route('dashboard') }}" aria-label="{{ __('app.home_aria') }}"><img class="logo-full" src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="129" height="42"><img class="logo-mark" src="/assets/brand/doclink-mark-white.png" alt="" width="40" height="40"></a>
      <button class="btn btn-ghost btn-icon btn-sm menu-close" type="button" data-drawer-toggle aria-label="{{ __('app.close_menu') }}" style="color:#fff;display:none"><x-icon name="x" /></button>
    </div>

    @foreach ($nav as [$group, $items])
      <div class="nav-group">
        <div class="nav-label">{{ $group }}</div>
        @foreach ($items as [$route, $label, $icon, $pattern])
          @php $active = request()->routeIs(...(array) $pattern); @endphp
          <a href="{{ is_array($route) ? route(...$route) : route($route) }}" class="nav-link {{ $active ? 'active' : '' }}" @if ($active) aria-current="page" @endif>
            <x-icon :name="$icon" :size="19" />
            <span>{{ $label }}</span>
            @if ($route === 'appointments.index' && $overdueCount > 0)
              <span class="nav-count" title="{{ trans_choice('app.ui.waiting_count', $overdueCount, ['count' => $overdueCount]) }}">{{ $overdueCount }}</span>
            @endif
          </a>
        @endforeach
      </div>
    @endforeach

    <div class="sidebar-foot">
      <a href="{{ auth()->user()->hasRole('owner') ? route('settings.edit') : route('dashboard') }}" class="gym-card" aria-label="{{ $org?->name }}">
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
      @if ($subscription && $subscription->status === 'trialing')
        <a class="made-by" href="{{ route('billing.index') }}" data-trial-link style="color:#fff;font-weight:600">{{ __('app.trial_choose') }}</a>
      @endif
      <a class="made-by" href="https://axcore.org" target="_blank" rel="noopener">
        <img src="/assets/brand/axcore-mark-white.png" alt="" width="18" height="18"> {{ __('app.built_by') }}
      </a>
    </div>
  </aside>
  <div class="drawer-backdrop" aria-hidden="true"></div>

  <div class="main">
    <header class="topbar">
      <button class="btn btn-ghost btn-icon menu-btn" type="button" data-drawer-toggle aria-label="{{ __('app.open_menu') }}" aria-controls="sidebar" aria-expanded="false"><x-icon name="menu" :size="22" /></button>
      <a class="mobile-brand" href="{{ route('dashboard') }}" aria-label="{{ __('app.home_aria') }}"><img class="brand-on-light" src="/assets/brand/doclink-logo.png" alt="Doclink" width="98" height="32"><img class="brand-on-dark" src="/assets/brand/doclink-logo-white.png" alt="" width="98" height="32"></a>
      <div class="crumbs">
        <small>{{ $org?->name }}</small>
        @if ($section)
          <a href="{{ $section[1] }}"><strong>{{ $section[0] }}</strong></a>
        @else
          <strong>@yield('title', __('app.nav.dashboard'))</strong>
        @endif
      </div>

      <form class="topbar-search" action="{{ route('patients.index') }}" method="GET" role="search">
        <x-icon name="search" :size="17" />
        <input type="search" name="q" placeholder="{{ __('app.search_placeholder') }}" value="{{ request()->routeIs('patients.index') ? request('q') : '' }}" aria-label="{{ __('app.search_aria') }}" enterkeyhint="search" autocomplete="off">
        <kbd>/</kbd>
      </form>

      <div class="topbar-actions">
        <a href="{{ route('appointments.create') }}" class="btn btn-primary enroll-btn" title="{{ __('app.book_appointment') }}"><x-icon name="plus" :size="18" :stroke="2.4" /> <span>{{ __('app.book_appointment') }}</span></a>
        <x-lang-switch mode="portal" class="tb-lang" />
        <x-theme-toggle class="tb-theme" />
        <div class="dropdown acct">
          <button type="button" class="avatar-btn" data-dropdown-toggle aria-label="{{ __('app.account_menu') }}">
            <x-avatar :name="auth()->user()->name" />
            <span class="avatar-meta"><b>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 22) }}</b><small>{{ $roleLabel }}</small></span>
            <x-icon name="chevron-down" :size="16" class="faint" />
          </button>
          <div class="menu acct-menu" role="menu">
            <div class="acct-head">
              <x-avatar :name="auth()->user()->name" />
              <span><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small><small>{{ $roleLabel }} · {{ $org?->name }}</small></span>
            </div>
            @if ($myDoctor)
              <a href="{{ route('doctors.edit', $myDoctor) }}" role="menuitem"><x-icon name="user-check" :size="17" /> {{ __('app.nav.my_profile') }}</a>
            @endif
            <div class="hd">{{ __('app.theme.label') }}</div>
            <x-theme-menu />
            <div class="phone-only">
              <div class="hd">{{ __('common.language') }}</div>
              <div class="lang-chips" role="group" aria-label="{{ __('common.language') }}">
                @foreach (\Axcore\CoreSaas\Support\Locales::ALL as $code => $row)
                  <a role="menuitem" href="{{ route('ui.lang', $code) }}" hreflang="{{ $row[2] }}" lang="{{ $row[2] }}" title="{{ $row[0] }}" @if ($code === $curLocale) aria-current="true" class="on" @endif>{{ $row[1] }}</a>
                @endforeach
              </div>
            </div>
            <div class="sep"></div>
            @if (auth()->user()->hasRole('owner'))
              <a href="{{ route('settings.edit') }}" role="menuitem"><x-icon name="building" :size="17" /> {{ __('app.nav.clinic_profile') }}</a>
              <a href="{{ route('billing.index') }}" role="menuitem"><x-icon name="credit-card" :size="17" /> {{ __('app.nav.billing') }}</a>
            @endif
            <a href="https://axcore.org" target="_blank" rel="noopener" role="menuitem"><x-icon name="external" :size="17" /> Axcore Solutions</a>
            <div class="sep"></div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" role="menuitem"><x-icon name="log-out" :size="17" /> {{ __('app.log_out') }}</button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="content" id="content">
      @if ($subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at && ! request()->routeIs('billing.*'))
        @php $trialLeft = max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))); @endphp
        <div class="trial-bar" data-trial-bar role="status"><span><b>{{ trans_choice('app.trial_bar', $trialLeft) }}</b></span><a href="{{ route('billing.index') }}">{{ __('app.trial_choose') }}</a></div>
      @endif
      @yield('content')
    </main>

    <footer class="app-footer">
      <span>© {{ date('Y') }} {{ $org?->name }}</span>
      <span>{{ __('app.footer_product') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a></span>
    </footer>
  </div>
</div>

<nav class="bottom-nav" aria-label="{{ __('app.quick_nav') }}">
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="dashboard" :size="21" /><span>{{ __('app.home') }}</span></a>
  <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*', 'visits.*') ? 'active' : '' }}" @if (request()->routeIs('patients.*', 'visits.*')) aria-current="page" @endif><x-icon name="users" :size="21" /><span>{{ __('app.nav.patients') }}</span></a>
  <a href="{{ route('appointments.create') }}" class="fab-link" aria-label="{{ __('app.book_appointment') }}"><span class="fab"><x-icon name="plus" :size="24" :stroke="2.4" /></span></a>
  <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.index') ? 'active' : '' }}" @if (request()->routeIs('appointments.index')) aria-current="page" @endif>
    <x-icon name="calendar" :size="21" /><span>{{ __('app.today') }}</span>
    @if ($overdueCount > 0)<span class="badge-dot" aria-hidden="true"></span>@endif
  </a>
  <button type="button" data-drawer-toggle><x-icon name="menu" :size="21" /><span>{{ __('app.more') }}</span></button>
</nav>

<div class="toasts" aria-live="polite"></div>
<script type="application/json" id="flash-data">@json($flash)</script>
@php $i18n = ['locale' => $htmlLang, 'dismiss' => __('app.js.dismiss'), 'cancel' => __('app.js.cancel'), 'confirm' => __('app.js.confirm'), 'areYouSure' => __('app.js.are_you_sure'), 'close' => __('app.js.close'), 'loading' => __('app.js.loading'), 'signed' => __('app.js.signed'), 'openMenu' => __('app.open_menu'), 'closeMenu' => __('app.close_menu'), 'collapseMenu' => __('app.collapse_menu'), 'expandMenu' => __('app.expand_menu'), 'copied' => __('app.ui.copied'), 'copyFailed' => __('app.ui.copy_failed')]; @endphp
<script>window.I18N = @json($i18n);</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
@stack('scripts')
</body>
</html>
