@extends('layouts.app')
@section('title', __('patients.card.title'))
@push('head')
<style>
@include('core-saas::cards.styles')
.print-sheet .row{display:flex;gap:10mm;justify-content:center;align-items:flex-start;margin-top:12mm}
.print-sheet .cut{outline:.3mm dashed #9aa0b4;outline-offset:1.5mm}
.print-sheet .note{font:500 9pt var(--font-body);color:#646a85;text-align:center;margin-top:8mm}
@media print{@page{size:A4 portrait;margin:12mm}.print-sheet{display:block !important}.card-stage,.card-tips,.page-head,.back-link{display:none !important}.axc-card{-webkit-print-color-adjust:exact;print-color-adjust:exact}}
</style>
@endpush
@section('content')
<a href="{{ route('patients.show', $patient) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $patient->name }}</a>
<div class="page-head" data-animate><div><h1>{{ __('patients.card.title') }}</h1><p>{{ $patient->name }} · {{ $patient->code() }}</p></div>
  <div class="page-actions"><a class="btn btn-secondary icon-phone" href="{{ route('patients.card.pdf', $patient) }}" target="_blank" rel="noopener" title="{{ __('patients.card.open_pdf') }}"><x-icon name="eye" :size="17" /> <span class="btn-label">{{ __('patients.card.open_pdf') }}</span></a><a class="btn btn-secondary icon-phone" href="{{ route('patients.card.pdf', ['patient' => $patient, 'download' => 1]) }}" title="{{ __('patients.card.download_pdf') }}"><x-icon name="download" :size="17" /> <span class="btn-label">{{ __('patients.card.download_pdf') }}</span></a><button class="btn btn-primary grow-phone" type="button" data-print><x-icon name="printer" :size="17" /> {{ __('patients.card.print') }}</button></div></div>
<section class="card no-print" data-animate style="--i:1">
  <div class="card-stage"><div><div class="card-frame">@include('core-saas::cards.front')</div><div class="card-caption">{{ __('patients.card.front') }}</div></div><div><div class="card-frame">@include('core-saas::cards.back')</div><div class="card-caption">{{ __('patients.card.back') }}</div></div></div>
  <div class="card-tips">
    <span><x-icon name="printer" :size="16" /> {{ __('patients.card.tip_print') }}</span><span><x-icon name="qr" :size="16" /> {{ __('patients.card.tip_qr') }}</span></div>
</section>
<div class="print-sheet" aria-hidden="true"><div class="row"><div class="cut">@include('core-saas::cards.front')</div><div class="cut">@include('core-saas::cards.back')</div></div><p class="note">{{ $org->name }} · {{ $patient->name }} · {{ $patient->code() }}</p></div>
@endsection
