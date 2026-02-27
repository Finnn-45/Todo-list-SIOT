@if ($paginator->hasPages())
    <nav class="my-pagination">
        <ul>

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="disabled">‹</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}">‹</a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active">{{ $page }}</li>
                        @else
                            <li>
                                <a href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}">›</a>
                </li>
            @else
                <li class="disabled">›</li>
            @endif

        </ul>
    </nav>
@endif