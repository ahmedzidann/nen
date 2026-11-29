{{--
 | Cart (/cart). The cart lives in the browser (localStorage "cart", the same format the old store used), so the rows
 | and totals are rendered by nx-store.js. The template's fake discount, delivery and coupon boxes are gone.
--}}
@extends('store.layout')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
@endphp

@section('store_title', $t('Cart', 'السلة'))

@section('store_hero')
    @include('store.partials.page-head', ['crumbs' => [[$t('Cart', 'السلة'), null]], 'label' => $t('Step 01 / 03', 'الخطوة 01 / 03'),
        'title' => $t('Your Cart', 'سلة التسوق'), 'intro' => $t('Review your items and quantities, then continue to checkout.', 'راجع المنتجات والكميات، ثم تابع لإتمام الطلب.')])
@endsection

@section('store_content')
    <section class="nx nx-sec nxs-cart-sec" style="--nx-bg:#f5f6f8">
        <div class="container">
            @include('store.partials.steps', ['step' => 1])
            <div class="nxs-cartpage" data-nxs-cartpage>
                <div class="nxs-panel nxs-cartpage__list">
                    <div class="nxs-panel__head">
                        <h2>{{ $t('Items', 'المنتجات') }} <span class="nxs-drawer__count" data-nxs-count-label></span></h2>
                        <a class="nx-link" href="{{ route('products.index') }}">{{ $t('Continue shopping', 'متابعة التسوق') }} <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                    </div>
                    <div data-nxs-list="page"></div>
                </div>
                <aside class="nxs-panel nxs-summary" data-nxs-when="filled">
                    <h2>{{ $t('Order Summary', 'ملخص الطلب') }}</h2>
                    <dl>
                        <div><dt>{{ $t('Items', 'المنتجات') }}</dt><dd data-nxs-count-plain>0</dd></div>
                        <div><dt>{{ $t('Subtotal', 'المجموع الفرعي') }}</dt><dd dir="ltr" data-nxs-total>$0</dd></div>
                        <div class="nxs-summary__total"><dt>{{ $t('Total', 'الإجمالي') }}</dt><dd dir="ltr" data-nxs-total>$0</dd></div>
                    </dl>
                    <p class="nxs-summary__note">{{ $t('Delivery and payment are arranged with you when NEN’s team confirms your order.', 'يُتَّفق معك على التوصيل والدفع عندما يؤكّد فريق نين طلبك.') }}</p>
                    <a class="nx-btn nx-btn--primary nxs-btn--block" href="{{ route('web.store.address') }}"><span>{{ $t('Proceed to checkout', 'متابعة لإتمام الطلب') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                </aside>
            </div>
        </div>
    </section>
@endsection
