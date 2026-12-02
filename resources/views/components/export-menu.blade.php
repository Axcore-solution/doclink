@props(['dataset', 'params' => [], 'label' => 'Export'])
@php $base = ['dataset' => $dataset] + array_filter($params, fn ($v) => $v !== null && $v !== ''); @endphp
<div class="dropdown">
  <button type="button" class="btn btn-secondary" data-dropdown-toggle>
    <x-icon name="download" :size="16" /> {{ $label }} <x-icon name="chevron-down" :size="15" />
  </button>
  <div class="menu" role="menu">
    <div class="hd">Export this list</div>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'csv']) }}"><x-icon name="sheet" :size="17" /> Download CSV <small>Excel</small></a>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'pdf']) }}"><x-icon name="file-text" :size="17" /> Download PDF</a>
    <a role="menuitem" href="{{ route('export', $base + ['format' => 'print']) }}" target="_blank" rel="noopener"><x-icon name="printer" :size="17" /> Print</a>
  </div>
</div>
