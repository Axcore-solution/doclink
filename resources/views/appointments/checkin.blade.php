@extends('layouts.app')
@section('title', 'Check in')
@section('content')
@php $defaultFee = old('amount', number_format($a->fee(), 2, '.', '')); @endphp
<a href="{{ route('appointments.index', ['date' => $a->starts_at->toDateString()]) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Appointments</a>
<div class="page-head" data-animate><div><h1>Check in and collect payment</h1><p>{{ $a->name }} · {{ $a->starts_at->format('D, M j, g:i A') }} · {{ $a->doctor->name }}</p></div></div>

<div class="grid grid-main">
  <form method="POST" action="{{ route('appointments.checkin.store', $a) }}" class="card" data-animate style="--i:1" novalidate id="pay">
    @csrf
    <div class="form-section">
      <h3>Patient</h3>
      <div class="fields">
        <div class="field @error('name') has-error @enderror"><label class="label" for="name">Name</label><input class="input" id="name" name="name" value="{{ old('name', $existing?->name ?? $a->name) }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('email') has-error @enderror"><label class="label" for="email">Email <span class="opt">(for the prescription)</span></label><input class="input" id="email" type="email" name="email" value="{{ old('email', $existing?->email ?? $a->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
      </div>
    </div>
    <div class="form-section">
      <h3>Payment</h3>
      <p>Enter 0 if there is no fee (referral, or the doctor invited the patient back).</p>
      <div class="fields">
        <div class="field @error('amount') has-error @enderror"><label class="label" for="amount">Amount received</label>
          <div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span><input class="input" id="amount" name="amount" type="number" step="0.01" min="0" inputmode="decimal" value="{{ $defaultFee }}" required></div>@error('amount')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field" id="method-box"><label class="label" for="method">Payment method</label>
          <select class="select" id="method" name="method">@foreach (\App\Models\Payment::METHODS as $k => $l)<option value="{{ $k }}" @selected(old('method', $a->type === 'online' ? 'online' : 'cash') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field @error('transaction_ref') has-error @enderror" data-for="ref"><label class="label" for="transaction_ref">Transaction ID</label><input class="input" id="transaction_ref" name="transaction_ref" value="{{ old('transaction_ref') }}" placeholder="From the bank or payment app">@error('transaction_ref')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field @error('bank_name') has-error @enderror" data-for="ref"><label class="label" for="bank_name">Bank name</label><input class="input" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" placeholder="Which bank was it paid to?">@error('bank_name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field full @error('waived_reason') has-error @enderror" id="waive" hidden><label class="label" for="waived_reason">Why is there no fee?</label>
          <select class="select" id="waived_reason" name="waived_reason"><option value="">Choose a reason</option>@foreach (\App\Models\Payment::WAIVE_REASONS as $k => $l)<option value="{{ $k }}" @selected(old('waived_reason') === $k)>{{ $l }}</option>@endforeach</select>@error('waived_reason')<span class="error">{{ $message }}</span>@enderror</div>
      </div>
    </div>
    <div class="form-actions"><a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back</a><button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> Check in</button></div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <section class="card card-pad">
      @if ($existing)
        <span class="badge badge-success">Existing patient file</span>
        <h3 style="margin-top:10px">{{ $existing->name }} · {{ $existing->code() }}</h3>
        <p class="muted mt-1">{{ $existing->visits_count }} previous visits. First visit {{ $existing->first_visit_on?->format('M j, Y') }}. This visit is added to the same file.</p>
        <a class="card-link mt-3" style="display:inline-flex" href="{{ route('patients.show', $existing) }}" target="_blank" rel="noopener">View history <x-icon name="external" :size="14" /></a>
      @else
        <span class="badge badge-info">New patient</span>
        <h3 style="margin-top:10px">A new file will be created</h3>
        <p class="muted mt-1">The patient ID and card are generated now. The file is tied to <b>{{ $a->phone }}</b>; a different number creates a different file.</p>
      @endif
    </section>
    <section class="card card-pad">
      <dl class="dl"><dt>Doctor</dt><dd>{{ $a->doctor->name }}</dd><dt>Type</dt><dd>{{ $a->type === 'online' ? 'Online' : 'In clinic' }}</dd><dt>Listed fee</dt><dd>{{ \App\Support\Money::format($a->fee()) }}</dd>@if ($a->reason)<dt>Reason</dt><dd>{{ $a->reason }}</dd>@endif</dl>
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
