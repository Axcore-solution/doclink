@props(['dataset', 'params' => [], 'label' => null])
@php $label ??= __('components.export.label'); $base = ['dataset' => $dataset] + array_filter($params, fn ($v) => $v !== null && $v !== ''); @endphp
{{-- On phones the button collapses to an icon and the menu opens as a bottom sheet (app.js). --}}
<div class="dropdown export-dd" data-sheet-title="{{ $label }}">
  <button type="button" class="btn btn-secondary export-btn" data-dropdown-toggle title="{{ $label }}">
    <x-icon name="download" :size="16" /> <span class="btn-label">{{ $label }}</span> <x-icon name="chevron-down" :size="15" class="chev" />
  </button>
  <div class="menu" role="menu">
    <div class="hd">{{ __('components.export.this_list') }}</div>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'csv']) }}"><x-icon name="sheet" :size="17" /> {{ __('components.export.csv') }} <small>{{ __('components.export.excel') }}</small></a>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'pdf']) }}"><x-icon name="file-text" :size="17" /> {{ __('components.export.pdf') }}</a>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'print']) }}" target="_blank" rel="noopener"><x-icon name="printer" :size="17" /> {{ __('components.export.print') }}</a>
  </div>
</div>
