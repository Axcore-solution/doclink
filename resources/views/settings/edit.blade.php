@extends('layouts.app')
@section('title', 'Clinic profile')
@push('head')<style>@include('core-saas::cards.styles')</style>@endpush
@section('content')
@php $current = $organization->brandColor(); @endphp
<div class="page-head" data-animate>
  <div><h1>Clinic profile</h1><p>Your logo, colour and details appear on patient cards, invoices, prescriptions and reports.</p></div>
</div>

<div class="grid grid-main">
  <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="card" data-animate style="--i:1" novalidate>
    @csrf @method('PUT')
    <div class="form-section">
      <h3>Branding</h3>
      <p>PNG with a transparent background works best. We resize it automatically.</p>
      <label class="dropzone" data-dropzone>
        <span class="preview">
          @if ($organization->logoUrl())
            <img src="{{ $organization->logoUrl() }}" alt="Current logo">
          @else
            <img hidden alt="">
            <span class="ph" style="color:var(--ink-300)"><x-icon name="image" :size="30" :stroke="1.6" /></span>
          @endif
        </span>
        <span style="display:flex;flex-direction:column;gap:4px">
          <b style="font-size:14px">Drop your logo here, or <span style="color:var(--indigo-600)">browse</span></b>
          <span class="help" data-file-name>PNG, JPG or WebP, up to 4 MB</span>
          <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="sr-only">
        </span>
      </label>
      @error('logo')<span class="error mt-2">{{ $message }}</span>@enderror
      @if ($organization->logoUrl())
        <label class="check mt-3"><input type="checkbox" name="remove_logo" value="1"> Remove current logo</label>
      @endif

      <div class="field mt-4">
        <span class="label">Card colour</span>
        <div class="swatches" data-color-sync>
          @foreach ($swatches as $hex)
            <label class="swatch" style="background:{{ $hex }}" title="{{ $hex }}"><input type="radio" name="_swatch" value="{{ $hex }}" @checked(strtolower($current) === $hex)><span class="sr-only">{{ $hex }}</span></label>
          @endforeach
          <input type="color" class="color-input" value="{{ $current }}" aria-label="Custom colour">
          <input type="hidden" name="brand_color" value="{{ $current }}">
        </div>
        <span class="help">Used on patient cards and as the accent on invoices and reports.</span>
      </div>
    </div>

    <div class="form-section">
      <h3>Clinic details</h3>
      <p>Shown on cards (for returning lost cards), invoices and emails.</p>
      <div class="fields">
        <div class="field full @error('name') has-error @enderror">
          <label class="label" for="name">Clinic name</label>
          <input class="input" id="name" name="name" value="{{ old('name', $organization->name) }}" required>
          @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field @error('billing_email') has-error @enderror">
          <label class="label" for="billing_email">Email</label>
          <input class="input" id="billing_email" type="email" name="billing_email" value="{{ old('billing_email', $organization->billing_email) }}">
          @error('billing_email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
          <label class="label" for="phone">Phone</label>
          <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', $organization->phone) }}">
        </div>
        <div class="field full">
          <label class="label" for="address">Address</label>
          <input class="input" id="address" name="address" value="{{ old('address', $organization->address) }}" placeholder="Street, city">
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> Save profile</button>
    </div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <section class="card">
      <div class="card-head"><div><h3>Card preview</h3><p>Updates when you save</p></div></div>
      <div style="padding:22px 18px 10px">
        <div class="card-frame thumb" style="margin:0 auto">@include('core-saas::cards.front')</div>
        <div class="card-caption">Front</div>
      </div>
      <div style="padding:6px 18px 24px">
        <div class="card-frame thumb" style="margin:0 auto">@include('core-saas::cards.back')</div>
        <div class="card-caption">Back</div>
      </div>
    </section>
  </aside>
</div>
@endsection
