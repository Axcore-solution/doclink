@extends('layouts.app')
@section('title', __('appointments.checkin.title'))
@section('content')
@php
  $dec = \Axcore\CoreSaas\Support\Currencies::ALL[\App\Support\Fmt::currency()][3];
  $defaultFee = old('amount', \App\Support\Fmt::raw($a->fee()));
@endphp
<a href="{{ route('appointments.index', ['date' => $a->starts_at->toDateString()]) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('appointments.checkin.back') }}</a>
<div class="page-head" data-animate><div><h1>{{ __('appointments.checkin.heading') }}</h1><p><b>{{ $a->name }}</b> · {{ \App\Support\Fmt::weekday($a->starts_at) }}, {{ \App\Support\Fmt::dayMonth($a->starts_at) }}, <span class="tabular">{{ \App\Support\Fmt::time($a->starts_at) }}</span> · {{ $a->doctor->name }}</p></div></div>

<div class="grid grid-main checkin-grid">
  <form method="POST" action="{{ route('appointments.checkin.store', $a) }}" class="card" data-animate style="--i:1" novalidate id="pay">
    @csrf
    <div class="form-section">
      <h3>{{ __('appointments.checkin.section_patient') }}</h3>
      <div class="fields">
        <div class="field @error('name') has-error @enderror"><label class="label" for="name">{{ __('appointments.checkin.name') }}</label><input class="input" id="name" name="name" value="{{ old('name', $existing?->name ?? $a->name) }}" required autocomplete="off" autocapitalize="words">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('email') has-error @enderror"><label class="label" for="email">{{ __('appointments.checkin.email') }} <span class="opt">{{ __('appointments.checkin.email_hint') }}</span></label><input class="input" id="email" type="email" inputmode="email" name="email" value="{{ old('email', $existing?->email ?? $a->email) }}" autocomplete="off" autocapitalize="off">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
      </div>
    </div>
    <div class="form-section">
      <div class="field"><label class="label" for="doctor_id">{{ __('appointments.reassign.doctor') }}</label>
        <select class="select" id="doctor_id" name="doctor_id">@foreach ($doctors as $d)<option value="{{ $d->id }}" @selected((int) old('doctor_id', $a->doctor_id) === $d->id)>{{ $d->name }}{{ $d->specialty ? ' ('.$d->specialty.')' : '' }}</option>@endforeach</select>
        <span class="help">{{ __('appointments.reassign.help') }}</span></div>
    </div>
    <div class="form-section">
      <h3>{{ __('appointments.checkin.section_payment') }}</h3>
      <p>{{ __('appointments.checkin.payment_hint') }}</p>
      <div class="fields">
        <div class="field @error('amount') has-error @enderror"><label class="label" for="amount">{{ __('appointments.checkin.amount') }}</label>
          <div class="input-group"><span class="lead">{{ \App\Support\Fmt::symbol() }}</span><input class="input" id="amount" name="amount" type="number" step="{{ $dec === 0 ? 1 : 0.01 }}" min="0" inputmode="decimal" value="{{ $defaultFee }}" required></div>@error('amount')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field" id="method-box"><label class="label" for="method">{{ __('appointments.checkin.method') }}</label>
          <select class="select" id="method" name="method">@foreach (\App\Models\Payment::methodLabels() as $k => $l)<option value="{{ $k }}" @selected(old('method', $a->type === 'online' ? 'online' : 'cash') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field @error('transaction_ref') has-error @enderror" data-for="ref"><label class="label" for="transaction_ref">{{ __('appointments.checkin.transaction_ref') }}</label><input class="input" id="transaction_ref" name="transaction_ref" value="{{ old('transaction_ref') }}" placeholder="{{ __('appointments.checkin.transaction_ph') }}">@error('transaction_ref')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('bank_name') has-error @enderror" data-for="ref"><label class="label" for="bank_name">{{ __('appointments.checkin.bank_name') }}</label><input class="input" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" placeholder="{{ __('appointments.checkin.bank_ph') }}">@error('bank_name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field full @error('waived_reason') has-error @enderror" id="waive" hidden><label class="label" for="waived_reason">{{ __('appointments.checkin.waive_label') }}</label>
          <select class="select" id="waived_reason" name="waived_reason"><option value="">{{ __('appointments.checkin.waive_choose') }}</option>@foreach (\App\Models\Payment::waiveLabels() as $k => $l)<option value="{{ $k }}" @selected(old('waived_reason') === $k)>{{ $l }}</option>@endforeach</select>@error('waived_reason')<span class="error">{{ $message }}</span>@enderror</div>
      </div>
    </div>
    <div class="form-actions sticky-actions"><a href="{{ route('appointments.index', ['date' => $a->starts_at->toDateString()]) }}" class="btn btn-secondary">{{ __('appointments.checkin.back_btn') }}</a><button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('appointments.checkin.submit') }}</button></div>
  </form>

  <aside class="stack checkin-aside" data-animate style="--i:2">
    <section class="card card-pad">
      @if ($existing)
        <span class="badge badge-success">{{ __('appointments.checkin.existing') }}</span>
        <h3 style="margin-top:10px">{{ $existing->name }} · {{ $existing->code() }}</h3>
        <p class="muted mt-1">{{ __('appointments.checkin.existing_text', ['count' => $existing->visits_count, 'date' => \App\Support\Fmt::date($existing->first_visit_on)]) }}</p>
        <a class="card-link mt-3" style="display:inline-flex" href="{{ route('patients.show', $existing) }}" target="_blank" rel="noopener">{{ __('appointments.checkin.view_history') }} <x-icon name="external" :size="14" /></a>
      @else
        <span class="badge badge-info">{{ __('appointments.checkin.new') }}</span>
        <h3 style="margin-top:10px">{{ __('appointments.checkin.new_title') }}</h3>
        <p class="muted mt-1">{!! __('appointments.checkin.new_text', ['phone' => '<b>'.e($a->phone).'</b>']) !!}</p>
      @endif
    </section>
    <section class="card card-pad">
      <dl class="dl"><dt>{{ __('appointments.checkin.doctor') }}</dt><dd>{{ $a->doctor->name }}</dd><dt>{{ __('appointments.checkin.type') }}</dt><dd>{{ __('common.type_short.'.($a->type === 'online' ? 'online' : 'clinic')) }}</dd><dt>{{ __('appointments.checkin.listed_fee') }}</dt><dd>{{ \App\Support\Money::format($a->fee()) }}</dd>@if ($a->reason)<dt>{{ __('appointments.checkin.reason') }}</dt><dd>{{ $a->reason }}</dd>@endif</dl>
    </section>
  </aside>
</div>
@endsection
@push('scripts')
<script>
(function () {
  var amount = document.getElementById('amount'), method = document.getElementById('method'), waive = document.getElementById('waive'), box = document.getElementById('method-box');
  var refs = document.querySelectorAll('[data-for=ref]');
  function sync() {
    var zero = !(parseFloat(amount.value) > 0);
    waive.hidden = !zero; box.hidden = zero;
    var needRef = !zero && (method.value === 'bank_transfer' || method.value === 'online');
    [].forEach.call(refs, function (r) { r.hidden = !needRef; });
  }
  amount.addEventListener('input', sync); method.addEventListener('change', sync); sync();
})();
</script>
@endpush
