{{-- Sticky store bar, under the site's nav on every store page: the store's name (links to the store home), all
     products, a Categories dropdown with the dashboard's product categories, and the cart (opens the cart drawer).
     The category list is read here, as the old store header did. The dropdown is opened by nx-store.js. --}}
@php
    $nxsBarCats = \App\Models\Product\ProductCategory::query()->get();
    $nxsSel = collect((array) request('categories', []))->map(fn ($v) => (int) $v);
    $nxsIsList = request()->routeIs('products.index');
    $nxsCurCat = $nxsIsList && $nxsSel->count() === 1 ? $nxsSel->first() : null;
@endphp
<div class="nx nxs-bar" data-nxs-bar>
    <div class="container nxs-bar__in">
        <a class="nxs-bar__brand" href="{{ route('web.store') }}">
            <span class="nxs-bar__logo"><svg class="nx-ic"><use href="#nxs-i-bag"/></svg></span>
            <span class="nxs-bar__name"><b>{{ $t('NEN Store', 'متجر نين') }}</b><span class="nx-mono">{{ $t('Courses & products', 'دورات ومنتجات') }}</span></span>
        </a>
        <nav class="nxs-bar__nav" aria-label="{{ $t('Store', 'المتجر') }}">
            <a href="{{ route('products.index') }}" @if ($nxsIsList && $nxsSel->isEmpty()) aria-current="page" @endif>{{ $t('All products', 'كل المنتجات') }}</a>
            @if ($nxsBarCats->count())
                <div class="nxs-dd" data-nxs-dd>
                    <button type="button" class="nxs-dd__btn{{ $nxsCurCat !== null && $nxsBarCats->contains('id', $nxsCurCat) ? ' is-current' : '' }}"
                        aria-expanded="false" aria-controls="nxs-cat-menu" data-nxs-dd-btn>
                        <svg class="nx-ic nxs-dd__ic" aria-hidden="true"><use href="#nxs-i-grid"/></svg>
                        <span>{{ $t('Categories', 'الفئات') }}</span>
                        <svg class="nx-ic nxs-dd__chev" aria-hidden="true"><use href="#nxs-i-chev"/></svg>
                    </button>
                    <div class="nxs-dd__menu" id="nxs-cat-menu" data-nxs-dd-menu hidden>
                        <p class="nx-mono nxs-dd__label">{{ $t('Browse by category', 'تصفّح حسب الفئة') }}</p>
                        <ul class="nxs-dd__list">
                            {{-- phones: the bar's All products link moves in here so the bar fits --}}
                            <li class="nxs-dd__all">
                                <a href="{{ route('products.index') }}" @if ($nxsIsList && $nxsSel->isEmpty()) aria-current="page" @endif>
                                    <span>{{ $t('All products', 'كل المنتجات') }}</span>
                                    <svg class="nx-ic nxs-dd__go" aria-hidden="true"><use href="#nxs-i-arrow"/></svg>
                                </a>
                            </li>
                            @foreach ($nxsBarCats as $nxsCat)
                                <li>
                                    <a href="{{ route('products.index', ['categories' => [$nxsCat->id]]) }}" @if ($nxsCurCat === $nxsCat->id) aria-current="page" @endif>
                                        <span>{{ $nxsCat->title }}</span>
                                        <svg class="nx-ic nxs-dd__go" aria-hidden="true"><use href="#nxs-i-arrow"/></svg>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </nav>
        <button type="button" class="nxs-cartbtn" data-bs-toggle="offcanvas" data-bs-target="#nxs-cart" aria-controls="nxs-cart">
            <svg class="nx-ic"><use href="#nxs-i-bag"/></svg>
            <span class="nxs-cartbtn__label">{{ $t('Cart', 'السلة') }}</span>
            <span class="nxs-count" data-nxs-count aria-label="{{ $t('Items in cart', 'عدد المنتجات في السلة') }}">0</span>
        </button>
    </div>
</div>
