@extends('layouts.app')
@section('title', 'Reports')
@section('content')
@php
  $money = fn ($v) => \App\Support\Money::format($v);
  $sym = \App\Support\Money::symbol();
  $net = $income - $expenses;
  $margin = $income > 0 ? $net / $income * 100 : 0;
  $maxExp = max(0.01, collect($expensesByCategory)->max('amount') ?? 0);
  $maxInc = max(0.01, collect($incomeByType)->max('amount') ?? 0);
@endphp
<div class="page-head" data-animate>
  <div><h1>Profit and loss</h1><p>{{ $period->label() }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="summary" :params="['period' => $period->key]" label="Export report" />
  </div>
</div>

<div style="margin-bottom:16px" data-animate>@include('accounting.partials.period-tabs')</div>

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi label="Income" :value="$income" :prefix="$sym" :decimals="2" icon="trending-up" tone="green" :i="1" />
  <x-kpi label="Expenses" :value="$expenses" :prefix="$sym" :decimals="2" icon="trending-down" tone="red" :i="2" />
  <x-kpi label="Net profit" :value="$net" :prefix="$sym" :decimals="2" icon="wallet" :tone="$net >= 0 ? 'teal' : 'amber'" :i="3" />
  <x-kpi label="Profit margin" :value="$margin" suffix="%" :decimals="1" icon="chart" tone="indigo" :i="4" hint="Net profit as a share of income" />
</div>

<section class="card" data-animate style="--i:5;margin-bottom:18px">
  <div class="card-head">
    <div><h3>Month by month</h3><p>Income against expenses</p></div>
    <div class="legend"><span><i style="background:#0f8f80"></i>Income</span><span><i style="background:#1e8fdc"></i>Expenses</span></div>
  </div>
  <div class="card-body">
    <x-bar-chart :height="250" :labels="collect($monthly)->pluck('short')->all()" :series="[
      ['name' => 'Income', 'color' => '#0f8f80', 'values' => collect($monthly)->pluck('income')->all()],
      ['name' => 'Expenses', 'color' => '#1e8fdc', 'values' => collect($monthly)->pluck('expenses')->all()],
    ]" />
  </div>
</section>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>Income by source</h3></div></div>
    <div class="card-body">
      @forelse ($incomeByType as $row)
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span><b>{{ $row['label'] }}</b> <span class="muted">· {{ $row['count'] }} payments</span></span><b>{{ $money($row['amount']) }}</b></div>
          <div class="progress"><span style="width:{{ $row['amount'] / $maxInc * 100 }}%"></span></div>
        </div>
      @empty
        <x-empty-state icon="banknote" title="No income in this period" />
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:7">
    <div class="card-head"><div><h3>Expenses by category</h3></div></div>
    <div class="card-body">
      @forelse ($expensesByCategory as $row)
        <div style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span><b>{{ $row['label'] }}</b> <span class="muted">· {{ $expenses > 0 ? round($row['amount'] / $expenses * 100) : 0 }}%</span></span><b>{{ $money($row['amount']) }}</b></div>
          <div class="progress"><span style="width:{{ $row['amount'] / $maxExp * 100 }}%;background:linear-gradient(90deg,#f2a516,#e5484d)"></span></div>
        </div>
      @empty
        <x-empty-state icon="receipt" title="No expenses in this period" />
      @endforelse
    </div>
  </section>
</div>
@endsection
