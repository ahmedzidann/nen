{{-- Products list pagination (Laravel paginator view: $paginator, $elements), in the store's style. --}}
@php $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en; @endphp
@if ($paginator->hasPages())
    <nav class="nxs-pages" aria-label="{{ $t('Pages', 'الصفحات') }}">
        @if ($paginator->onFirstPage())
            <span class="nxs-pages__arrow is-off" aria-hidden="true"><svg class="nx-ic nx-arrow nxs-flip"><use href="#nxs-i-arrow"/></svg></span>
        @else
            <a class="nxs-pages__arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ $t('Previous page', 'الصفحة السابقة') }}"><svg class="nx-ic nx-arrow nxs-flip"><use href="#nxs-i-arrow"/></svg></a>
        @endif
        <ol>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="nxs-pages__dots">…</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="nxs-pages__n is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="nxs-pages__n" href="{{ $url }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ol>
        @if ($paginator->hasMorePages())
            <a class="nxs-pages__arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ $t('Next page', 'الصفحة التالية') }}"><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
        @else
            <span class="nxs-pages__arrow is-off" aria-hidden="true"><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></span>
        @endif
    </nav>
@endif
