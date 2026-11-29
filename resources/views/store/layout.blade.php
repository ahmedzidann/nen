{{--
 | NEN Store layout (redesign). The store pages use the main site's layout (user.layout.index_master), so the marquee,
 | the utility bar (Media Center / Language / Store / E-wallet / Contact us), the black nav, the mobile menu and the
 | footer are the same as on the homepage. The store's own UI uses the homepage design system (.nx, content/home/nx.css
 | + nx.js) plus content/store/nx-store.css + nx-store.js (cart drawer, quick view, cart and checkout).
 | Pages fill: store_title (tab title), store_hero (under the sticky store bar), store_content, store_script (optional).
 | The old template store (Shopingo) is kept for reference in resources/views/store_old/ (not routed).
--}}
@extends('user.layout.index_master')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
    $nxsAr = app()->getLocale() === 'ar';
    $nxsVer = fn ($p) => @filemtime(public_path($p)) ?: 1;
@endphp

@section('page_name'){{ trim($__env->yieldContent('store_title')) ?: $t('Store', 'المتجر') }} | {{ $t('NEN Store', 'متجر نين') }}@endsection

@section('cover_image'){{ asset('content/images/logo.svg') }}@endsection

@section('websiteStyle')
    {{-- same locale sync as the homepage: the layout reads the page direction from localStorage.lang --}}
    <script>
        (function (l) {
            try { localStorage.setItem('lang', l); } catch (e) {}
            document.documentElement.lang = l;
            document.documentElement.dir = l === 'ar' ? 'rtl' : 'ltr';
        })(@json(app()->getLocale()));
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.css">
    <link rel="stylesheet" href="{{ asset('content/home/nx.css') }}?v={{ $nxsVer('content/home/nx.css') }}">
    <link rel="stylesheet" href="{{ asset('content/store/nx-store.css') }}?v={{ $nxsVer('content/store/nx-store.css') }}">
@endsection

@section('hero')
    @include('store.partials.sprite')
    @include('store.partials.bar')
    @yield('store_hero')
@endsection

@section('content')
    <div id="nx-root" class="nxs">
        @yield('store_content')
    </div>
    @include('store.partials.overlays')
@endsection

@section('websiteScript')
@php
    $nxsData = [
        'lang' => app()->getLocale(),
        'urls' => [
            'store' => route('web.store'),
            'cart' => route('web.store.cart'),
            'checkout' => route('web.store.address'),
            'order' => route('web.store.place-order'),
            'product' => route('products.show', '__ID__'),
        ],
        't' => [
            'items' => $t(':n items', 'عدد المنتجات: :n'),
            'item' => $t('1 item', 'منتج واحد'),
            'emptyTitle' => $t('Your cart is empty', 'سلتك فارغة'),
            'emptyText' => $t('Browse the store and add the courses and products you need.', 'تصفّح المتجر وأضف الدورات والمنتجات التي تحتاجها.'),
            'browse' => $t('Browse products', 'تصفّح المنتجات'),
            'remove' => $t('Remove', 'إزالة'),
            'increase' => $t('Increase quantity', 'زيادة الكمية'),
            'decrease' => $t('Decrease quantity', 'تقليل الكمية'),
            'qty' => $t('Quantity', 'الكمية'),
            'each' => $t('each', 'للواحد'),
            'added' => $t('Added to cart', 'أُضيف إلى السلة'),
            'placing' => $t('Placing your order…', 'جارٍ إرسال طلبك…'),
            'required' => $t('This field is required.', 'هذا الحقل مطلوب.'),
            'mobile' => $t('Enter a valid mobile number.', 'اكتب رقم جوال صحيحًا.'),
            'error' => $t('We could not place your order. Please check your connection and try again.', 'تعذّر إرسال طلبك. تحقّق من اتصالك وحاول مرة أخرى.'),
            'invalid' => $t('Some products in your cart are no longer available. Please review your cart.', 'بعض المنتجات في سلتك لم تعد متاحة. راجع سلتك من فضلك.'),
            'successTitle' => $t('Thank you, :name!', 'شكرًا لك يا :name!'),
            'successText' => $t('Your order #:id has been received. NEN’s team will contact you on :mobile to confirm it.', 'استلمنا طلبك رقم :id. سيتواصل معك فريق نين على الرقم :mobile لتأكيده.'),
        ],
    ];
@endphp
    <script type="application/json" id="nxs-data">{!! json_encode($nxsData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.min.js"></script>
    <script src="{{ asset('content/home/nx.js') }}?v={{ $nxsVer('content/home/nx.js') }}"></script>
    <script src="{{ asset('content/store/nx-store.js') }}?v={{ $nxsVer('content/store/nx-store.js') }}"></script>
    @yield('store_script')
@endsection
