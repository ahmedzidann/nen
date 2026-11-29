{{-- Sticky store bar, under the site's nav on every store page: store home, the dashboard's product categories, all
     products, and the cart (opens the cart drawer). The category list is read here, as the old store header did. --}}
@php
    $nxsBarCats = \App\Models\Product\ProductCategory::query()->get();
    $nxsSel = collect((array) request('categories', []))->map(fn ($v) => (int) $v);
    $nxsIsList = request()->routeIs('products.index');
@endphp
<div class="nx nxs-bar" data-nxs-bar>
    <div class="container nxs-bar__in">
        <a class="nxs-bar__brand" href="{{ route('web.store') }}">
            <span class="nxs-bar__logo"><svg class="nx-ic"><use href="#nxs-i-bag"/></svg></span>
            <span class="nxs-bar__name"><b>{{ $t('NEN Store', 'متجر نين') }}</b><span class="nx-mono">{{ $t('Courses & products', 'دورات ومنتجات') }}</span></span>
        </a>
        <nav class="nxs-bar__nav" aria-label="{{ $t('Store', 'المتجر') }}">
            <a href="{{ route('web.store') }}" @if (request()->routeIs('web.store')) aria-current="page" @endif>{{ $t('Store home', 'الرئيسية') }}</a>
            <a href="{{ route('products.index') }}" @if ($nxsIsList && $nxsSel->isEmpty()) aria-current="page" @endif>{{ $t('All products', 'كل المنتجات') }}</a>
            @foreach ($nxsBarCats as $nxsCat)
                <a href="{{ route('products.index', ['categories' => [$nxsCat->id]]) }}" @if ($nxsIsList && $nxsSel->count() === 1 && $nxsSel->first() === $nxsCat->id) aria-current="page" @endif>{{ $nxsCat->title }}</a>
            @endforeach
        </nav>
        <button type="button" class="nxs-cartbtn" data-bs-toggle="offcanvas" data-bs-target="#nxs-cart" aria-controls="nxs-cart">
            <svg class="nx-ic"><use href="#nxs-i-bag"/></svg>
            <span class="nxs-cartbtn__label">{{ $t('Cart', 'السلة') }}</span>
            <span class="nxs-count" data-nxs-count aria-label="{{ $t('Items in cart', 'عدد المنتجات في السلة') }}">0</span>
        </button>
    </div>
</div>
