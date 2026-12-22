{{-- Постраничная навигация: первая, последняя и по две страницы вокруг текущей --}}
@if($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $from = max(1, min($current, $last) - 2);
        $to = min($last, $current + 2);
    @endphp
    <nav class="pagination" aria-label="Страницы">
        @if($paginator->onFirstPage())
            <span class="pagination__item is-disabled">&larr; Назад</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination__item" rel="prev">&larr; Назад</a>
        @endif

        @if($from > 1)
            <a href="{{ $paginator->url(1) }}" class="pagination__item">1</a>
        @endif
        @if($from > 2)
            <span class="pagination__gap">&hellip;</span>
        @endif

        @for($i = $from; $i <= $to; $i++)
            @if($i === $current)
                <span class="pagination__item is-current" aria-current="page">{{ $i }}</span>
            @else
                <a href="{{ $paginator->url($i) }}" class="pagination__item">{{ $i }}</a>
            @endif
        @endfor

        @if($to < $last - 1)
            <span class="pagination__gap">&hellip;</span>
        @endif
        @if($to < $last)
            <a href="{{ $paginator->url($last) }}" class="pagination__item">{{ $last }}</a>
        @endif

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination__item" rel="next">Вперёд &rarr;</a>
        @else
            <span class="pagination__item is-disabled">Вперёд &rarr;</span>
        @endif
    </nav>
@endif
