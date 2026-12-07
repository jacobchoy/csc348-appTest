@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul>
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true">&laquo; Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
                @endif
            </li>
        </ul>

        <ul>
            <li>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</li>
        </ul>

        <ul>
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next &raquo;</a>
                @else
                    <span aria-disabled="true">Next &raquo;</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
