@if ($paginator->hasPages())
    <ul class="sigma-pagination mb-0 d-flex align-items-center gap-1">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <li class="sigma-page-item disabled">
                <span class="sigma-page-link">&lsaquo;</span>
            </li>
        @else
            <li class="sigma-page-item">
                <a class="sigma-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo;</a>
            </li>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="sigma-page-item disabled"><span class="sigma-page-link">{{ $element }}</span></li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="sigma-page-item active">
                            <span class="sigma-page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="sigma-page-item">
                            <a class="sigma-page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <li class="sigma-page-item">
                <a class="sigma-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">&rsaquo;</a>
            </li>
        @else
            <li class="sigma-page-item disabled">
                <span class="sigma-page-link">&rsaquo;</span>
            </li>
        @endif
    </ul>
@endif
