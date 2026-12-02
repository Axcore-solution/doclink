@if ($paginator->hasPages())
  <nav class="toolbar" style="border-bottom:0;border-top:1px solid var(--ink-100)" aria-label="Pagination">
    <span class="muted" style="font-size:13px">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
    <div class="page-actions">
      @if ($paginator->onFirstPage())
        <span class="btn btn-secondary btn-sm disabled">{!! \App\Support\Icons::svg('arrow-left', 15) !!} Previous</span>
      @else
        <a class="btn btn-secondary btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">{!! \App\Support\Icons::svg('arrow-left', 15) !!} Previous</a>
      @endif
      @if ($paginator->hasMorePages())
        <a class="btn btn-secondary btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Next {!! \App\Support\Icons::svg('arrow-right', 15) !!}</a>
      @else
        <span class="btn btn-secondary btn-sm disabled">Next {!! \App\Support\Icons::svg('arrow-right', 15) !!}</span>
      @endif
    </div>
  </nav>
@endif
