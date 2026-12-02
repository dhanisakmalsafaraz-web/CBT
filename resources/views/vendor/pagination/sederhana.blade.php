@if ($paginator->hasPages())
    <div class="paginasi-bar">
        <div class="mono">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} ({{ $paginator->total() }} data)
        </div>
        <div class="paginasi-tautan">
            @if ($paginator->onFirstPage())
                <span class="paginasi-item nonaktif">&lsaquo;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="paginasi-item" rel="prev">&lsaquo;</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="paginasi-item nonaktif">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="paginasi-item aktif">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="paginasi-item">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="paginasi-item" rel="next">&rsaquo;</a>
            @else
                <span class="paginasi-item nonaktif">&rsaquo;</span>
            @endif
        </div>
    </div>
@endif
