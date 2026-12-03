{{-- Column chart drawn with HTML/CSS: crisp, readable text at any width, colours from theme tokens.
     Ticks are always whole numbers on a 1-2-5 scale (never "2, 2, 1, 1, 0"). --}}
@props(['labels' => [], 'series' => [], 'money' => true, 'height' => 220, 'empty' => null, 'showValues' => null])
@php
  $vals = collect($series)->flatMap(fn ($s) => $s['values'])->map(fn ($v) => (float) $v);
  $peak = max(0.0, (float) ($vals->max() ?? 0));
  $hasData = $vals->contains(fn ($v) => $v > 0);
  $n = max(1, count($labels));
  $showValues ??= count($series) === 1 && $n <= 12;
  $step = 1;
  foreach ([1, 2, 5, 10, 20, 25, 50, 100, 200, 250, 500, 1000, 2000, 2500, 5000, 10000, 20000, 25000, 50000, 100000, 200000, 250000, 500000, 1000000, 2000000, 2500000, 5000000, 10000000] as $s) {
    $step = $s;
    if (ceil($peak / $s) <= 5) { break; }
  }
  $top = $step === 1 ? max(4, (int) ceil($peak)) : (int) ceil($peak / $step) * $step;
  $ticks = range(0, $top, $step);
  $en = \Axcore\CoreSaas\Support\Locales::base() === 'en';
  $sym = \App\Support\Money::symbol();
  $sp = mb_strlen($sym) > 1 ? ' ' : '';
  $axis = fn ($v) => $money ? ($en ? $sym.$sp.\App\Support\Money::short($v) : \App\Support\Money::short($v)."\u{00A0}".$sym) : \App\Support\Fmt::number($v);
  $full = fn ($v) => $money ? \App\Support\Money::format($v) : \App\Support\Fmt::number($v);
  $yw = max(26, (int) ceil(10 + 7 * max(array_map(fn ($t) => mb_strlen($axis($t)), $ticks))));
  $i = 0;
@endphp
<div {{ $attributes->merge(['class' => 'chart bchart'.($hasData ? '' : ' is-empty').($n > 8 ? ' dense' : '').(count($series) > 1 ? ' multi' : '')]) }} style="--chart-h:{{ (int) $height }}px;--yw:{{ $yw }}px;--n:{{ $n }}" role="img" aria-label="{{ __('components.chart') }}: {{ collect($series)->pluck('name')->implode(', ') }}">
  <div class="bchart-area">
    @foreach ($ticks as $t)
      <i class="gl" style="bottom:{{ round($t / $top * 100, 3) }}%"></i>
      <span class="yl tabular" style="bottom:{{ round($t / $top * 100, 3) }}%" aria-hidden="true">{{ $axis($t) }}</span>
    @endforeach
    <div class="bchart-cols">
      @foreach ($labels as $g => $label)
        <div class="bchart-col">
          @foreach ($series as $ser)
            @php $val = (float) ($ser['values'][$g] ?? 0); @endphp
            <span class="bar {{ $val > 0 ? '' : 'zero' }}" style="--h:{{ round($val / $top * 100, 3) }}%;--c:{{ $ser['color'] }};--i:{{ $i++ }}" data-tip="{{ $ser['name'] }}: {{ $full($val) }}" data-tip-sub="{{ $label }}">@if ($showValues && $val > 0)<em class="tabular">{{ $money ? \App\Support\Money::short($val) : \App\Support\Fmt::number($val) }}</em>@endif</span>
          @endforeach
        </div>
      @endforeach
    </div>
    @if (! $hasData && $empty)
      <div class="chart-empty"><span class="ce-icon"><x-icon name="chart" :size="18" /></span><p>{{ $empty }}</p></div>
    @endif
  </div>
  <div class="bchart-xs" aria-hidden="true">@foreach ($labels as $label)<span>{{ $label }}</span>@endforeach</div>
</div>
