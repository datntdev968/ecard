@if ($paginator->hasPages())
    <nav aria-label="Page navigation">
        <div class="row" style="align-items:center;">
            <div class="col-sm-6">
                <p class="text-muted m-0 small">
                    Hiển thị {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}
                    trên tổng số {{ $paginator->total() }} mục
                </p>
            </div>

            <div class="col-sm-6 text-right">
                <ul class="pagination pagination-sm custom-pagination" role="navigation" aria-label="Pagination">
                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <li class="disabled"><span aria-hidden="true">&laquo;</span></li>
                    @else
                        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                                aria-label="@lang('pagination.previous')">&laquo;</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="disabled"><span>{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next"
                                aria-label="@lang('pagination.next')">&raquo;</a></li>
                    @else
                        <li class="disabled"><span aria-hidden="true">&raquo;</span></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif
