@if ($paginator->hasPages())
    <nav class="fb-pagination" aria-label="Sayfalar">
        <p>{{ $paginator->total() }} kayıttan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} arası gösteriliyor</p>
        <div>
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"><x-icon name="arrow-left" /> {{ __('pagination.previous') }}</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><x-icon name="arrow-left" /> {{ __('pagination.previous') }}</a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="fb-page-number" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span class="fb-page-number is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="fb-page-number" aria-label="{{ $page }}. sayfaya git">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('pagination.next') }} <x-icon name="arrow-right" /></a>
            @else
                <span aria-disabled="true">{{ __('pagination.next') }} <x-icon name="arrow-right" /></span>
            @endif
        </div>
    </nav>
@endif
