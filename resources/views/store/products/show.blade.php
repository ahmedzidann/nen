{{--
 | Product details (/products/{id}): gallery (main image + the product's images), name, price, description (dashboard
 | HTML), quantity + Add to cart / Buy now, and similar products. Similar products are read with the relation's query
 | (the controller eager-loads similarProducts, which runs before the product id is known and always comes back empty).
--}}
@extends('store.layout')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
    $nxsCat = $product->category;
    $nxsGallery = collect([$product->main_image])->merge($product->images->pluck('image'))->filter()->unique()->values();
    $nxsSimilar = $product->similarProducts()->where('is_active', 1)->with('images')->limit(8)->get();
@endphp

@section('store_title', $product->name)

@section('store_hero')
    @include('store.partials.page-head', ['slim' => true, 'crumbs' => array_values(array_filter([
        [$t('Products', 'المنتجات'), route('products.index')],
        $nxsCat ? [$nxsCat->title, route('products.index', ['categories' => [$nxsCat->id]])] : null,
        [$product->name, null],
    ]))])
@endsection

@section('store_content')
    <section class="nx nx-sec nxs-product-sec" style="--nx-bg:#fff">
        <div class="container nxs-product" data-nxs-product="@include('store.partials.product-json', ['p' => $product, 'cat' => optional($nxsCat)->title])">
            <div class="nxs-gallery nxs-gallery--page" data-nxs-gallery data-nx-reveal>
                <div class="nxs-gallery__main">
                    @if ($nxsGallery->count())
                        <img src="{{ asset('storage/' . $nxsGallery->first()) }}" alt="{{ $product->name }}" data-nxs-gallery-main decoding="async" fetchpriority="high">
                    @else
                        <img class="is-logo" src="{{ asset('content/images/logo.svg') }}" alt="" data-nxs-gallery-main>
                    @endif
                </div>
                @if ($nxsGallery->count() > 1)
                    <div class="nxs-gallery__thumbs" data-nxs-gallery-thumbs>
                        @foreach ($nxsGallery as $i => $img)
                            <button type="button" class="nxs-gallery__thumb{{ $i ? '' : ' is-active' }}" data-src="{{ asset('storage/' . $img) }}" aria-label="{{ $t('Image', 'صورة') }} {{ $i + 1 }}" aria-pressed="{{ $i ? 'false' : 'true' }}"><img src="{{ asset('storage/' . $img) }}" alt="" loading="lazy"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="nxs-product__info" data-nx-reveal>
                @if ($nxsCat)<a class="nx-mono nxs-product__cat" href="{{ route('products.index', ['categories' => [$nxsCat->id]]) }}">{{ $nxsCat->title }}</a>@endif
                <h1 class="nxs-product__name">{{ $product->name }}</h1>
                @include('store.partials.price', ['price' => $product->price, 'big' => true])
                @if (trim(strip_tags((string) $product->description)))
                    <div class="nxs-product__desc">{!! $product->description !!}</div>
                @endif
                <div class="nxs-product__buy">
                    <div class="nxs-qty" role="group" aria-label="{{ $t('Quantity', 'الكمية') }}">
                        <button type="button" data-nxs-step="-1" aria-label="{{ $t('Decrease quantity', 'تقليل الكمية') }}"><svg class="nx-ic"><use href="#nxs-i-minus"/></svg></button>
                        <input type="number" min="1" max="99" value="1" inputmode="numeric" data-nxs-qty aria-label="{{ $t('Quantity', 'الكمية') }}">
                        <button type="button" data-nxs-step="1" aria-label="{{ $t('Increase quantity', 'زيادة الكمية') }}"><svg class="nx-ic"><use href="#nxs-i-plus"/></svg></button>
                    </div>
                    <button type="button" class="nx-btn nx-btn--primary" data-nxs-add><svg class="nx-ic"><use href="#nxs-i-bag-plus"/></svg><span>{{ $t('Add to cart', 'أضف إلى السلة') }}</span></button>
                    <button type="button" class="nx-btn nxs-btn--ghost" data-nxs-buy><span>{{ $t('Buy now', 'اشترِ الآن') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></button>
                </div>
                <ul class="nxs-product__notes">
                    <li><svg class="nx-ic"><use href="#nxs-i-steps"/></svg>{{ $t('No account needed: order with your name, mobile and address.', 'بدون حساب: اطلب باسمك ورقم جوالك وعنوانك.') }}</li>
                    <li><svg class="nx-ic"><use href="#nxs-i-phone"/></svg>{{ $t('NEN’s team contacts you to confirm every order.', 'يتواصل معك فريق نين لتأكيد كل طلب.') }}</li>
                </ul>
            </div>
        </div>
    </section>

    @if ($nxsSimilar->count())
        <section class="nx nx-sec nxs-similar-sec" style="--nx-bg:#f5f6f8">
            <div class="container">
                @include('user.home.home._head', ['n' => 1, 'title' => $t('Similar Products', 'منتجات مشابهة')])
                <div class="nxs-grid" data-nx-group>
                    @foreach ($nxsSimilar as $nxsP)
                        @include('store.partials.card', ['p' => $nxsP, 'cat' => optional($nxsCat)->title])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
