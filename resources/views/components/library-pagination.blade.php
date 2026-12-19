@props(['items'])
@if ($items->hasPages())
    <nav class="library-pagination" aria-label="Page navigation">
        @if ($items->onFirstPage())
            <span aria-disabled="true">Previous</span>
        @else
            <a href="{{ $items->previousPageUrl() }}">Previous</a>
        @endif
        <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
        @if ($items->hasMorePages())
            <a href="{{ $items->nextPageUrl() }}">Next</a>
        @else
            <span aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
