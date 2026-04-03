@if ($paginator->hasPages())
    <div class="pagination-wrapper">
        <ul class="pagination-list">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="pagination-item disabled">
                    <span class="pagination-link">
                        <i class="fa fa-angle-left"></i>
                    </span>
                </li>
            @else
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="fa fa-angle-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @php
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();
                $start = max($currentPage - 2, 1);
                $end = min($currentPage + 2, $lastPage);
            @endphp

            {{-- First page --}}
            @if($start > 1)
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->url(1) }}">1</a>
                </li>
                @if($start > 2)
                    <li class="pagination-item disabled">
                        <span class="pagination-link">...</span>
                    </li>
                @endif
            @endif

            {{-- Page range --}}
            @for($page = $start; $page <= $end; $page++)
                @if ($page == $currentPage)
                    <li class="pagination-item active">
                        <span class="pagination-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="pagination-item">
                        <a class="pagination-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

            {{-- Last page --}}
            @if($end < $lastPage)
                @if($end < $lastPage - 1)
                    <li class="pagination-item disabled">
                        <span class="pagination-link">...</span>
                    </li>
                @endif
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->url($lastPage) }}">{{ $lastPage }}</a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <i class="fa fa-angle-right"></i>
                    </a>
                </li>
            @else
                <li class="pagination-item disabled">
                    <span class="pagination-link">
                        <i class="fa fa-angle-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </div>
@endif
