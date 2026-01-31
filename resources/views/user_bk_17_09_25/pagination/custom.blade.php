@if ($paginator->hasPages() || 1 == 1)
    <nav aria-label="Page navigation" >
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li><a class="page-link px-3 py-[0.375rem]" href="javascript:void(0);" disabled>Prev</a></li>
            @else
                <li><a class="page-link text-primary px-3 py-[0.375rem]" href="{{ $paginator->previousPageUrl() }}">Prev</a></li>
            @endif


            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li><span>{{ $element }}</span></li>
                @endif
                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active"><a class="page-link active px-3 py-[0.375rem]" href="javascrip:void(0);">{{ $page }}</a></li>
                        @else
                            <li><a class="page-link px-3 py-[0.375rem]"  href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach


            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li><a class="page-link text-primary px-3 py-[0.375rem]" href="{{ $paginator->nextPageUrl() }}">Next</a></li>
            @else
                <li><a class="page-link disabled px-3 py-[0.375rem]" href="javascript:void(0);">Next</a></li>
            @endif
        </ul>
    </nav>
@endif