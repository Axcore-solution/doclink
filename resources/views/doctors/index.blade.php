@extends('layouts.app')
@section('title', __('doctors.index.title'))
@section('content')
@php $owner = auth()->user()->hasRole('owner'); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('doctors.index.title') }}</h1><p>{{ __('doctors.index.subtitle') }}</p></div>
  @if ($owner)<div class="page-actions"><a href="{{ route('doctors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('doctors.index.add') }}</a></div>@endif
</div>
@if (session('doctor_login'))
  @php $cr = session('doctor_login'); @endphp
  <div class="callout info" role="status" style="margin-bottom:18px"><x-icon name="lock" :size="20" /><div><b>{{ __('doctors.login.credentials', ['name' => $cr['name']]) }}</b>
    <div class="credentials"><span>{{ __('doctors.login.email_label') }}: <code>{{ $cr['email'] }}</code></span><span>{{ __('doctors.login.password_label') }}: <code>{{ $cr['password'] }}</code></span></div>
    <p class="sb-note" style="margin-top:8px">{{ __('doctors.login.credentials_hint') }}</p></div></div>
@endif
@if ($owner)<p class="callout info scope-note"><x-icon name="lock" :size="18" /><span>{{ __('doctors.login.scope_note') }}</span></p>@endif
@if ($doctors->isEmpty())
  <div class="card"><x-empty-state icon="user-check" :title="__('doctors.index.empty_title')" :text="__('doctors.index.empty_text')">@if ($owner)<a class="btn btn-primary" href="{{ route('doctors.create') }}"><x-icon name="plus" :size="17" /> {{ __('doctors.index.add') }}</a>@endif</x-empty-state></div>
@else
<div class="grid grid-2">
  @foreach ($doctors as $i => $d)
    <article class="card card-pad doc-card {{ $d->active ? '' : 'is-hidden' }}" data-animate style="--i:{{ $i + 1 }}">
      <div class="doc-card-head">
        @if ($d->photoUrl())<img class="doc-photo-sm" src="{{ $d->photoUrl() }}" alt="">@else<x-avatar :name="$d->name" size="lg" class="doc-photo-sm" />@endif
        <div class="grow"><h3>{{ $d->name }}</h3><p class="muted doc-spec">{{ $d->specialty ?: __('doctors.index.no_specialty') }}{{ $d->qualification ? ' · '.$d->qualification : '' }}</p>
          <div class="badge-row"><span class="badge plain {{ $d->active ? 'badge-success' : 'badge-neutral' }}">{{ $d->active ? __('doctors.index.live') : __('doctors.index.hidden') }}</span>@if ($d->accepts_online)<span class="badge plain badge-info">{{ __('doctors.index.online') }}</span>@endif<span class="badge plain badge-neutral">{{ __('doctors.index.slot_min', ['n' => $d->slot_minutes]) }}</span></div></div>
      </div>
      <div class="field mt-4"><span class="label">{{ __('doctors.index.public_link') }}</span>
        <div class="copy-field"><input class="input" readonly value="{{ route('doctor.public', $d->slug) }}" onclick="this.select()" aria-label="{{ __('doctors.index.public_link') }}"><button type="button" class="btn btn-secondary btn-icon" data-copy="{{ route('doctor.public', $d->slug) }}" aria-label="{{ __('app.ui.copy_link') }}" title="{{ __('app.ui.copy_link') }}"><x-icon name="copy" :size="16" /></button><a class="btn btn-secondary btn-icon" href="{{ route('doctor.public', $d->slug) }}" target="_blank" rel="noopener" aria-label="{{ __('app.ui.open_page') }}" title="{{ __('app.ui.open_page') }}"><x-icon name="external" :size="16" /></a></div></div>
      <div class="field mt-3"><span class="label">{{ __('doctors.index.calendar_feed') }} <span class="opt">({{ __('doctors.index.calendar_feed_hint') }})</span></span>
        <div class="copy-field"><input class="input" readonly value="{{ route('calendar.feed', $d->calendar_token) }}" onclick="this.select()" aria-label="{{ __('doctors.index.calendar_feed') }}"><button type="button" class="btn btn-secondary btn-icon" data-copy="{{ route('calendar.feed', $d->calendar_token) }}" aria-label="{{ __('app.ui.copy_link') }}" title="{{ __('app.ui.copy_link') }}"><x-icon name="copy" :size="16" /></button></div></div>
      @if ($owner)
        <div class="field mt-3"><span class="label">{{ __('doctors.login.title') }}</span>
          @if ($d->user && $d->user->hasRole('owner'))
            <div class="login-line"><x-icon name="user-check" :size="15" /> {{ __('doctors.login.owner') }} · {{ $d->user->email }}</div>
          @elseif ($d->user)
            <div class="login-line"><x-icon name="user-check" :size="15" /> {{ __('doctors.login.has', ['email' => $d->user->email]) }}
              <form method="POST" action="{{ route('doctors.login.reset', $d) }}" data-confirm="{{ __('doctors.login.reset_confirm', ['name' => $d->name]) }}" data-confirm-title="{{ __('doctors.login.reset') }}" data-confirm-label="{{ __('doctors.login.reset') }}" data-confirm-tone="primary">@csrf<button class="btn btn-ghost btn-sm" type="submit"><x-icon name="refresh" :size="15" /> {{ __('doctors.login.reset') }}</button></form></div>
          @else
            <form class="inline-form" method="POST" action="{{ route('doctors.login.create', $d) }}">@csrf
              <input class="input" type="email" name="email" required autocomplete="off" inputmode="email" placeholder="{{ __('doctors.login.email') }}" aria-label="{{ __('doctors.login.email') }}">
              <button class="btn btn-secondary btn-sm" type="submit"><x-icon name="plus" :size="15" /> {{ __('doctors.login.create') }}</button></form>
          @endif
        </div>
      @endif
      <div class="row-actions doc-actions mt-4">
        @if ($owner || $d->user_id === auth()->id())<a class="btn btn-secondary btn-sm" href="{{ route('doctors.edit', $d) }}"><x-icon name="edit" :size="15" /> {{ __('doctors.index.edit_profile') }}</a>@endif
        @if ($owner)<form method="POST" action="{{ route('doctors.destroy', $d) }}">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit">{{ $d->active ? __('doctors.index.hide') : __('doctors.index.show_again') }}</button></form>@endif
      </div>
    </article>
  @endforeach
</div>
@endif
@endsection
