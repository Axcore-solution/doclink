@extends('layouts.app')
@section('title', __('accounting.index.title'))
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); $step = \Axcore\CoreSaas\Support\Currencies::ALL[\App\Support\Fmt::currency()][3] === 0 ? '1' : '0.01'; @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('accounting.index.title') }}</h1><p>{{ __('accounting.index.subtitle') }} {{ $period->label() }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="ledger" :params="['period' => $period->key]" :label="__('accounting.index.export_ledger')" />
    <a href="{{ route('accounting.report', ['period' => $period->key]) }}" class="btn btn-secondary icon-phone" title="{{ __('accounting.index.reports') }}"><x-icon name="chart" :size="17" /> <span class="btn-label">{{ __('accounting.index.reports') }}</span></a>
  </div>
</div>

<div class="period-bar" data-animate>@include('accounting.partials.period-tabs')</div>

<div class="grid grid-3 kpis trio">
  <x-kpi :label="__('accounting.index.money_in')" :value="$moneyIn" :money="true" icon="trending-up" tone="green" :i="1" :hint="__('accounting.index.money_in_hint')" />
  <x-kpi :label="__('accounting.index.money_out')" :value="$moneyOut" :money="true" icon="trending-down" tone="red" :i="2" :hint="__('accounting.index.money_out_hint')" />
  <x-kpi :label="__('accounting.index.net')" :value="$moneyIn - $moneyOut" :money="true" icon="wallet" :tone="$moneyIn - $moneyOut >= 0 ? 'teal' : 'amber'" :i="3" :hint="trans_choice('accounting.index.entries', $entryCount, ['count' => \App\Support\Fmt::number($entryCount)])" />
</div>

<div class="grid grid-main acct-grid">
  <section class="card" data-animate style="--i:4">
    <div class="card-head"><div><h3>{{ __('accounting.index.ledger') }}</h3><p>{{ __('accounting.index.newest_first') }}{{ $entryCount > 60 ? __('accounting.index.showing_latest') : '' }}</p></div></div>
    <div class="list">
      @forelse ($entries as $e)
        <div class="list-item">
          <span class="icon-chip {{ $e->type === 'in' ? 'green' : 'red' }}"><x-icon :name="$e->type === 'in' ? 'trending-up' : 'trending-down'" :size="17" /></span>
          <div class="grow"><b>{{ $e->title }}</b><small>{{ $e->sub }} · <span class="nowrap">{{ \App\Support\Fmt::date($e->date) }}</span></small></div>
          @if ($e->invoice)
            <a class="btn btn-ghost btn-sm btn-icon" href="{{ route('invoices.show', $e->invoice) }}" target="_blank" rel="noopener" title="{{ __('accounting.index.invoice') }}" aria-label="{{ __('accounting.index.invoice') }}"><x-icon name="receipt" :size="16" /></a>
          @endif
          <span class="amt tabular {{ $e->type === 'in' ? 'amt-in' : 'amt-out' }}">{{ $e->type === 'in' ? '+' : '-' }}{{ $money($e->amount) }}</span>
        </div>
      @empty
        <x-empty-state icon="wallet" :title="__('accounting.index.empty_title')" :text="__('accounting.index.empty_text')" />
      @endforelse
    </div>
  </section>

  <section class="card" id="expense" data-animate style="--i:5">
    <div class="card-head">
      <div><h3>{{ __('accounting.index.record_expense') }}</h3><p>{{ __('accounting.index.record_expense_hint') }}</p></div>
      <x-export-menu dataset="expenses" :params="['period' => $period->key]" :label="__('accounting.index.expenses')" />
    </div>
    <form method="POST" action="{{ route('accounting.expenses.store') }}" novalidate>
      @csrf
      <div class="card-body">
        <div class="fields" style="grid-template-columns:1fr">
          <div class="field">
            <label class="label" for="category">{{ __('accounting.index.category') }}</label>
            <select class="select" id="category" name="category">
              @foreach ($categories as $key => $label)
                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="field @error('amount') has-error @enderror">
            <label class="label" for="amount">{{ __('accounting.index.amount') }}</label>
            <div class="input-group"><span class="lead">{{ $sym }}</span><input class="input" id="amount" name="amount" type="number" step="{{ $step }}" min="0" inputmode="decimal" value="{{ old('amount') }}" required placeholder="{{ $step === '1' ? '0' : '0.00' }}"></div>
            @error('amount')<span class="error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="label" for="description">{{ __('accounting.index.description') }} <span class="opt">{{ __('accounting.index.optional') }}</span></label>
            <input class="input" id="description" name="description" value="{{ old('description') }}" placeholder="{{ __('accounting.index.description_ph') }}">
          </div>
          <div class="field @error('spent_on') has-error @enderror">
            <label class="label" for="spent_on">{{ __('accounting.index.date') }}</label>
            <input class="input" id="spent_on" type="date" name="spent_on" value="{{ old('spent_on', now()->toDateString()) }}" required>
          </div>
        </div>
      </div>
      <div class="form-actions"><button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="17" /> {{ __('accounting.index.add_expense') }}</button></div>
    </form>
  </section>
</div>
@endsection
