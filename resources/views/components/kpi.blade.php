@props([
  'label', 'value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'icon' => 'chart', 'tone' => 'indigo',
  'delta' => null, 'deltaLabel' => 'vs last month', 'hint' => null, 'href' => null, 'alert' => false, 'i' => 0, 'invert' => false,
])
@php
  $tag = $href ? 'a' : 'div';
  $shown = ($value < 0 ? '-' : '').$prefix.number_format(abs($value), $decimals).$suffix;
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif class="card kpi lift tone-{{ $tone }} {{ $alert ? 'alert' : '' }}" data-animate style="--i:{{ $i }}">
  <div class="kpi-top">
    <span class="kpi-label">{{ $label }}</span>
    <span class="kpi-icon"><x-icon :name="$icon" :size="20" /></span>
  </div>
  <div class="kpi-value tabular" data-count="{{ $value }}" data-prefix="{{ $prefix }}" data-suffix="{{ $suffix }}" data-decimals="{{ $decimals }}">{{ $shown }}</div>
  <div class="kpi-foot">
    @if (! is_null($delta))
      @php
        $good = $invert ? $delta <= 0 : $delta >= 0;
        $cls = abs($delta) < 0.5 ? 'flat' : ($good ? 'up' : 'down');
      @endphp
      <span class="delta {{ $cls }}"><x-icon :name="$delta >= 0 ? 'trending-up' : 'trending-down'" :size="13" :stroke="2.4" />{{ abs(round($delta)) }}%</span>
      <span class="hide-sm">{{ $deltaLabel }}</span>
    @elseif ($hint)
      <span>{{ $hint }}</span>
    @endif
  </div>
</{{ $tag }}>
