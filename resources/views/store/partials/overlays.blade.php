{{-- Cart drawer + quick view (Bootstrap offcanvas / modal from the site's bundle; filled by nx-store.js).
     .nx sits on the inner boxes only: on the outer .offcanvas / .modal it would override their position:fixed. --}}
<div class="offcanvas {{ $nxsAr ? 'offcanvas-start' : 'offcanvas-end' }} nxs-drawer" tabindex="-1" id="nxs-cart" aria-labelledby="nxs-cart-title" data-lenis-prevent>
    <div class="nx nxs-drawer__in">
        <div class="nxs-drawer__head">
            <div>
                <p class="nx-mono">{{ $t('Your cart', 'سلتك') }}</p>
                <h2 id="nxs-cart-title">{{ $t('Cart', 'السلة') }} <span class="nxs-drawer__count" data-nxs-count-label></span></h2>
            </div>
            <button type="button" class="nxs-x" data-bs-dismiss="offcanvas" aria-label="{{ $t('Close', 'إغلاق') }}"><svg class="nx-ic"><use href="#nxs-i-close"/></svg></button>
        </div>
        <div class="nxs-drawer__body" data-nxs-list="drawer"></div>
        <div class="nxs-drawer__foot" data-nxs-when="filled">
            <p class="nxs-total"><span>{{ $t('Total', 'الإجمالي') }}</span><b dir="ltr" data-nxs-total>$0</b></p>
            <div class="nxs-drawer__btns">
                <a class="nx-btn nxs-btn--ghost" href="{{ route('web.store.cart') }}">{{ $t('View cart', 'عرض السلة') }}</a>
                <a class="nx-btn nx-btn--primary" href="{{ route('web.store.address') }}"><span>{{ $t('Checkout', 'إتمام الطلب') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade nxs-qv" id="nxs-quick" tabindex="-1" aria-labelledby="nxs-qv-name" aria-hidden="true" data-lenis-prevent>
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content nx nxs-qv__box">
            <button type="button" class="nxs-x nxs-qv__x" data-bs-dismiss="modal" aria-label="{{ $t('Close', 'إغلاق') }}"><svg class="nx-ic"><use href="#nxs-i-close"/></svg></button>
            <div class="nxs-qv__grid">
                <div class="nxs-gallery" data-nxs-gallery>
                    <div class="nxs-gallery__main"><img src="{{ asset('content/images/logo.svg') }}" alt="" data-nxs-gallery-main data-fallback="{{ asset('content/images/logo.svg') }}"></div>
                    <div class="nxs-gallery__thumbs" data-nxs-gallery-thumbs></div>
                </div>
                <div class="nxs-qv__info">
                    <p class="nx-mono nxs-qv__cat" data-nxs-qv-cat></p>
                    <h2 class="nxs-qv__name" id="nxs-qv-name" data-nxs-qv-name></h2>
                    <p class="nxs-price nxs-price--big" dir="ltr" data-nxs-qv-price></p>
                    <p class="nxs-qv__desc" data-nxs-qv-desc></p>
                    <div class="nxs-qv__acts" data-nxs-qv-product>
                        <button type="button" class="nx-btn nx-btn--primary" data-nxs-add><svg class="nx-ic"><use href="#nxs-i-bag-plus"/></svg><span>{{ $t('Add to cart', 'أضف إلى السلة') }}</span></button>
                        <a class="nx-link" href="#" data-nxs-qv-link>{{ $t('View details', 'عرض التفاصيل') }} <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- shown by nx-store.js in the cart lists when the cart is empty --}}
<template id="nxs-empty-tpl">
    <div class="nxs-empty">
        <span class="nxs-empty__ic"><svg class="nx-ic"><use href="#nxs-i-bag"/></svg></span>
        <h3>{{ $t('Your cart is empty', 'سلتك فارغة') }}</h3>
        <p>{{ $t('Browse the store and add the courses and products you need.', 'تصفّح المتجر وأضف الدورات والمنتجات التي تحتاجها.') }}</p>
        <a class="nx-btn nx-btn--primary" href="{{ route('products.index') }}"><span>{{ $t('Browse products', 'تصفّح المنتجات') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
    </div>
</template>
