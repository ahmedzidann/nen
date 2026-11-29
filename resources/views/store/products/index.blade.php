{{--
 | Products list (/products): the dashboard's products with the controller's filters (categories[], min_price,
 | max_price, sort). Filters and sort are ONE form (the old page nested two forms, so sorting dropped the filters).
--}}
@extends('store.layout')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
    $nxsSel = collect((array) request('categories', []))->map(fn ($v) => (int) $v);
    $nxsOneCat = $nxsSel->count() === 1 ? $categories->firstWhere('id', $nxsSel->first()) : null;
    $nxsTitle = $nxsOneCat ? $nxsOneCat->title : $t('All Products', 'كل المنتجات');
    $nxsFiltered = $nxsSel->isNotEmpty() || request()->filled('min_price') || request()->filled('max_price');
    $nxsTotal = $products->total();
    $nxsSorts = ['' => $t('Recommended', 'المقترح'), 'newest' => $t('Newest', 'الأحدث'), 'oldest' => $t('Oldest', 'الأقدم'),
        'price_asc' => $t('Price: low to high', 'السعر: من الأقل للأعلى'), 'price_desc' => $t('Price: high to low', 'السعر: من الأعلى للأقل')];
@endphp

@section('store_title', $nxsTitle)

@section('store_hero')
    @include('store.partials.page-head', [
        'crumbs' => $nxsOneCat ? [[$t('Products', 'المنتجات'), route('products.index')], [$nxsOneCat->title, null]] : [[$t('Products', 'المنتجات'), null]],
        'label' => $t($nxsTotal === 1 ? '1 product' : $nxsTotal . ' products', 'عدد المنتجات: ' . $nxsTotal),
        'title' => $nxsTitle,
        'intro' => $t('Courses and products from NEN’s network. Filter by category or price, then add what you need to your cart.', 'دورات ومنتجات من شبكة نين. صفِّ النتائج حسب الفئة أو السعر، ثم أضف ما تحتاجه إلى سلتك.'),
    ])
@endsection

@section('store_content')
    <section class="nx nx-sec nxs-list-sec" style="--nx-bg:#f5f6f8">
        <div class="container nxs-list">
            <aside class="nxs-filters">
                {{-- open on desktop; nx-store.js folds it on phones and tablets --}}
                <details class="nxs-filters__box" data-nxs-filters open>
                    <summary class="nxs-filters__toggle">
                        <svg class="nx-ic"><use href="#nxs-i-filter"/></svg>
                        <span>{{ $t('Filters', 'تصفية') }}</span>
                        @if ($nxsFiltered)<span class="nxs-count">{{ $nxsSel->count() + (request()->filled('min_price') || request()->filled('max_price') ? 1 : 0) }}</span>@endif
                    </summary>
                    <form id="nxs-filter" class="nxs-filters__form" method="GET" action="{{ route('products.index') }}">
                        <fieldset>
                            <legend class="nx-mono">{{ $t('Categories', 'الفئات') }}</legend>
                            <ul class="nxs-checks">
                                @foreach ($categories as $nxsC)
                                    <li>
                                        <label class="nxs-check">
                                            <input type="checkbox" name="categories[]" value="{{ $nxsC->id }}" @checked($nxsSel->contains($nxsC->id))>
                                            <span class="nxs-check__box" aria-hidden="true"><svg class="nx-ic" viewBox="0 0 24 24"><path d="M6 12.5l4 4 8-9"/></svg></span>
                                            <span class="nxs-check__label">{{ $nxsC->title }}</span>
                                            <span class="nxs-check__n">{{ $nxsC->products_count }}</span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </fieldset>
                        <fieldset>
                            <legend class="nx-mono">{{ $t('Price ($)', 'السعر ($)') }}</legend>
                            <div class="nxs-range">
                                <label><span class="visually-hidden">{{ $t('Minimum price', 'أقل سعر') }}</span><input class="nxs-input" type="number" name="min_price" min="0" step="any" inputmode="decimal" placeholder="{{ $t('Min', 'من') }}" value="{{ request('min_price') }}"></label>
                                <span aria-hidden="true">–</span>
                                <label><span class="visually-hidden">{{ $t('Maximum price', 'أعلى سعر') }}</span><input class="nxs-input" type="number" name="max_price" min="0" step="any" inputmode="decimal" placeholder="{{ $t('Max', 'إلى') }}" value="{{ request('max_price') }}"></label>
                            </div>
                        </fieldset>
                        <div class="nxs-filters__btns">
                            <button type="submit" class="nx-btn nx-btn--primary">{{ $t('Apply', 'تطبيق') }}</button>
                            @if ($nxsFiltered)<a class="nx-link" href="{{ route('products.index', array_filter(['sort' => request('sort')])) }}">{{ $t('Clear filters', 'مسح التصفية') }}</a>@endif
                        </div>
                    </form>
                </details>
            </aside>

            <div class="nxs-results">
                <div class="nxs-toolbar">
                    <p class="nxs-toolbar__count"><b>{{ $nxsTotal }}</b> {{ $t($nxsTotal === 1 ? 'product found' : 'products found', 'منتج') }}</p>
                    <label class="nxs-sort">
                        <span>{{ $t('Sort by', 'ترتيب حسب') }}</span>
                        <select class="nxs-input" name="sort" form="nxs-filter" data-nxs-sort>
                            @foreach ($nxsSorts as $v => $label)
                                <option value="{{ $v }}" @selected(request('sort', '') === $v)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                @if ($products->count())
                    <div class="nxs-grid nxs-grid--3" data-nx-group>
                        @foreach ($products as $nxsP)
                            @include('store.partials.card', ['p' => $nxsP, 'cat' => null])
                        @endforeach
                    </div>
                    {{ $products->appends(request()->query())->links('store.partials.pagination') }}
                @else
                    <div class="nxs-empty">
                        <span class="nxs-empty__ic"><svg class="nx-ic"><use href="#nxs-i-filter"/></svg></span>
                        <h3>{{ $t('No products match these filters', 'لا توجد منتجات تطابق هذه التصفية') }}</h3>
                        <p>{{ $t('Try another category or a wider price range.', 'جرّب فئة أخرى أو نطاق سعر أوسع.') }}</p>
                        <a class="nx-btn nx-btn--primary" href="{{ route('products.index') }}"><span>{{ $t('Show all products', 'عرض كل المنتجات') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
