{{-- Product card (store home, products list, similar products). Params: $p (Product), $cat (category title, optional). --}}
@php
    $nxsImg = $p->main_image ? asset('storage/' . $p->main_image) : null;
    $nxsCatName = $cat ?? optional($p->category)->title;
    $nxsUrl = route('products.show', $p->id);
@endphp
<article class="nxs-card" data-nx-item data-nxs-product="@include('store.partials.product-json', ['p' => $p, 'cat' => $nxsCatName])">
    <a class="nxs-card__media" href="{{ $nxsUrl }}" tabindex="-1" aria-hidden="true">
        @if ($nxsImg)
            <img src="{{ $nxsImg }}" alt="" loading="lazy" decoding="async">
        @else
            <img class="is-logo" src="{{ asset('content/images/logo.svg') }}" alt="" loading="lazy">
        @endif
        @if ($nxsCatName)<span class="nxs-card__cat">{{ $nxsCatName }}</span>@endif
    </a>
    <div class="nxs-card__body">
        <h3 class="nxs-card__name"><a href="{{ $nxsUrl }}">{{ $p->name }}</a></h3>
        <div class="nxs-card__row">
            @include('store.partials.price', ['price' => $p->price])
            <div class="nxs-card__acts">
                <button type="button" class="nxs-iconbtn" data-nxs-quick aria-label="{{ $t('Quick view', 'عرض سريع') }}: {{ $p->name }}" title="{{ $t('Quick view', 'عرض سريع') }}"><svg class="nx-ic"><use href="#nxs-i-eye"/></svg></button>
                <button type="button" class="nxs-iconbtn nxs-iconbtn--red" data-nxs-add aria-label="{{ $t('Add to cart', 'أضف إلى السلة') }}: {{ $p->name }}" title="{{ $t('Add to cart', 'أضف إلى السلة') }}"><svg class="nx-ic"><use href="#nxs-i-bag-plus"/></svg></button>
            </div>
        </div>
    </div>
</article>
