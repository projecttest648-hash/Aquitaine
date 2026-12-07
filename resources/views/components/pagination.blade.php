{{-- Shared pagination: pass $paginator (LengthAwarePaginator) --}}
@if($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        {{-- Previous --}}
        @if($paginator->onFirstPage())
            <span class="page-link disabled" aria-disabled="true">&laquo; Previous</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
        @endif

        {{-- Page numbers (with window + ellipses) --}}
        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();
            $start = max(1, $current - 2);
            $end = min($last, $current + 2);
        @endphp

        @if($start > 1)
            <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
            @if($start > 2)
                <span class="page-ellipsis">&hellip;</span>
            @endif
        @endif

        @for($i = $start; $i <= $end; $i++)
            @if($i === $current)
                <span class="page-link current" aria-current="page">{{ $i }}</span>
            @else
                <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
            @endif
        @endfor

        @if($end < $last)
            @if($end < $last - 1)
                <span class="page-ellipsis">&hellip;</span>
            @endif
            <a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a>
        @endif

        {{-- Next --}}
        @if($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &raquo;</a>
        @else
            <span class="page-link disabled" aria-disabled="true">Next &raquo;</span>
        @endif
    </nav>
@endif
