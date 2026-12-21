@if ($paginator->onFirstPage())
    <span aria-disabled="true">Previous</span>
@else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">Previous</a>
@endif
<span aria-current="page">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
@if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page">Next</a>
@else
    <span aria-disabled="true">Next</span>
@endif
