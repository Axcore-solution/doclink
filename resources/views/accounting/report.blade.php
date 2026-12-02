@extends('layouts.app')
@section('title', __('accounting.report.title'))
@section('content')
@php
  $money = fn ($v) => \App\Support\Money::format($v);
  $net = $income - $expenses;
  $margin = $income > 0 ? $net / $income * 100 : 0;
  $maxExp = max(0.01, collect($expensesByCategory)->max('amount') ?? 0);
  $maxInc = max(0.01, collect($incomeByType)->max('amount') ?? 0);
  $pctSuffix = \Axcore\CoreSaas\Support\Locales::base() === 'en' ? '%' : "\u{00A0}%";
@endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('accounting.report.heading') }}</h1><p>{{ $period->label() }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="summary" :params="['period' => $period->key]" :label="__('accounting.report.export')" />
  </div>
</div>

<div style="margin-bottom:16px" data-animate>@include('accounting.partials.period-tabs')</div>

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi :label="__('accounting.report.income')" :value="$income" :money="true" icon="trending-up" tone="green" :i="1" />
  <x-kpi :label="__('accounting.report.expenses')" :value="$expenses" :money="true" icon="trending-down" tone="red" :i="2" />
  <x-kpi :label="__('accounting.report.net_profit')" :value="$net" :money="true" icon="wallet" :tone="$net >= 0 ? 'teal' : 'amber'" :i="3" />
  <x-kpi :label="__('accounting.report.margin')" :value="$margin" :suffix="$pctSuffix" :decimals="1" icon="chart" tone="indigo" :i="4" :hint="__('accounting.report.margin_hint')" />
</div>

<section class="card" data-animate style="--i:5;margin-bottom:18px">
  <div class="card-head">
    <div><h3>{{ __('accounting.report.month_by_month') }}</h3><p>{{ __('accounting.report.income_vs_expenses') }}</p></div>
    <div class="legend"><span><i style="background:#0f8f80"></i>{{ __('accounting.report.income') }}</span><span><i style="background:#1e8fdc"></i>{{ __('accounting.report.expenses') }}</span></div>
  </div>
  <div class="card-body">
    <x-bar-chart :height="250" :labels="collect($monthly)->pluck('short')->all()" :series="[
      ['name' => __('accounting.report.income'), 'color' => '#0f8f80', 'values' => collect($monthly)->pluck('income')->all()],
      ['name' => __('accounting.report.expenses'), 'color' => '#1e8fdc', 'values' => collect($monthly)->pluck('expenses')->all()],
    ]" />
  </div>
</section>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>{{ __('accounting.report.income_by_source') }}</h3></div></div>
    <div class="card-body">
      @forelse ($incomeByType as $row)
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span><b>{{ $row['label'] }}</b> <span class="muted">· {{ trans_choice('accounting.report.payments', $row['count'], ['count' => \App\Support\Fmt::number($row['count'])]) }}</span></span><b>{{ $money($row['amount']) }}</b></div>
          <div class="progress"><span style="width:{{ $row['amount'] / $maxInc * 100 }}%"></span></div>
        </div>
      @empty
        <x-empty-state icon="banknote" :title="__('accounting.report.no_income')" />
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:7">
    <div class="card-head"><div><h3>{{ __('accounting.report.expenses_by_category') }}</h3></div></div>
    <div class="card-body">
      @forelse ($expensesByCategory as $row)
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span><b>{{ $row['label'] }}</b> <span class="muted">· {{ \App\Support\Fmt::number($expenses > 0 ? round($row['amount'] / $expenses * 100) : 0) }}%</span></span><b>{{ $money($row['amount']) }}</b></div>
          <div class="progress"><span style="width:{{ $row['amount'] / $maxExp * 100 }}%;background:linear-gradient(90deg,#f2a516,#e5484d)"></span></div>
        </div>
      @empty
        <x-empty-state icon="receipt" :title="__('accounting.report.no_expenses')" />
      @endforelse
    </div>
  </section>
</div>
@endsection
