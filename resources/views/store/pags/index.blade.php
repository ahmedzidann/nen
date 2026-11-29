{{--
 | Store home (/store). From the dashboard: the store slider, the product categories and their active products, and the
 | latest blogs. Static (EN + AR), replacing the template's placeholders under the same section titles: Our Courses,
 | What We Offer, Our Brands (NEN Group companies) and Get the Latest Updates.
--}}
@extends('store.layout')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
    $n = 0;
    $nxsSlides = $storeSliders->filter(fn ($s) => $s->image)->values();
    $nxsWithProducts = $productCategories->filter(fn ($c) => $c->products->count())->values();
    // Featured Categories: the dashboard's "featured" ones, or every category while none is marked
    $nxsFeatured = $productCategories->where('is_featured', 1)->values();
    if ($nxsFeatured->isEmpty()) $nxsFeatured = $productCategories->values();
    // Latest Products tabs: the categories marked "show in main" that have products, or every category with products
    $nxsTabs = $nxsWithProducts->where('show_in_main', 1)->values();
    if ($nxsTabs->isEmpty()) $nxsTabs = $nxsWithProducts;
    // Trending Products: the newest active product
    $nxsSpot = $productCategories->flatMap(fn ($c) => $c->products->map(fn ($p) => [$p, $c]))->sortByDesc(fn ($pc) => $pc[0]->created_at)->first();
    $nxsBlogs = \App\Models\Blog::with('categories')->where('show_in_home', true)->latest()->limit(3)->get();
    if ($nxsBlogs->isEmpty()) $nxsBlogs = \App\Models\Blog::with('categories')->latest()->limit(3)->get();
    $nxsEn = fn ($c) => mb_strtolower($c->getTranslation('title', 'en') . ' ' . $c->getTranslation('title', 'ar'));

    // Our Courses: the course tracks the store was set up for (the template's "Our Courses" titles). A track links to
    // its dashboard category when one matches its keywords; otherwise it is an info card.
    $nxsCourses = [
        ['code', ['Programming', 'البرمجة'], ['Coding foundations and modern languages, from the first lines of code to real projects.', 'أساسيات البرمجة واللغات الحديثة، من أول سطر برمجي إلى مشاريع حقيقية.'], ['program', 'برمج', 'coding']],
        ['cart', ['E-commerce', 'التجارة الإلكترونية'], ['Plan, build and run an online store: products, payments, delivery and customer service.', 'خطّط لمتجرك الإلكتروني وأنشئه وأدِره: المنتجات والدفع والتوصيل وخدمة العملاء.'], ['commerce', 'تجارة']],
        ['chip', ['Artificial Intelligence', 'الذكاء الاصطناعي'], ['How AI works and how to put it to use in your studies and your work.', 'كيف يعمل الذكاء الاصطناعي وكيف تستخدمه في دراستك وعملك.'], ['intelligence', 'ذكاء']],
        ['lang', ['English', 'اللغة الإنجليزية'], ['Everyday and professional English, from conversation to business writing.', 'الإنجليزية اليومية والمهنية، من المحادثة إلى الكتابة في بيئة العمل.'], ['english', 'إنجليزي', 'انجليزي']],
        ['palette', ['Graphic Design', 'التصميم الجرافيكي'], ['Design principles, colour and typography for print and screen.', 'مبادئ التصميم والألوان والخطوط للمطبوعات والشاشات.'], ['graphic', 'جرافيك']],
        ['megaphone', ['Digital Marketing', 'التسويق الإلكتروني'], ['Social media, content and campaigns that reach the right audience.', 'وسائل التواصل والمحتوى والحملات التي تصل إلى الجمهور المناسب.'], ['marketing', 'تسويق']],
        ['layout', ['Canva', 'كانفا'], ['Create posts, presentations and documents quickly with Canva.', 'صمّم المنشورات والعروض التقديمية والمستندات بسرعة باستخدام كانفا.'], ['canva', 'كانفا']],
        ['play', ['Motion Graphics', 'الموشن جرافيك'], ['Animate text, shapes and video for social media and presentations.', 'حرّك النصوص والأشكال والفيديو لوسائل التواصل والعروض التقديمية.'], ['motion', 'موشن']],
    ];
    $nxsTrackCat = fn ($keys) => $productCategories->first(fn ($c) => collect($keys)->contains(fn ($k) => str_contains($nxsEn($c), $k)));

    // What We Offer: how the store works (no payment or delivery promises: orders are confirmed by NEN's team)
    $nxsOffers = [
        ['network', ['Learning from NEN’s network', 'تعلّم من شبكة نين'], ['Courses and products offered through NEN’s companies, partners and accredited centers.', 'دورات ومنتجات تقدّمها شركات نين وشركاؤها ومراكزها المعتمدة.']],
        ['steps', ['Order in a few steps', 'اطلب في خطوات قليلة'], ['No account needed: add items to your cart, enter your name, mobile and address, and send your order.', 'بدون حساب: أضف المنتجات إلى السلة، واكتب اسمك ورقم جوالك وعنوانك، ثم أرسل طلبك.']],
        ['phone', ['We confirm with you', 'نتواصل معك للتأكيد'], ['Every order reaches NEN’s team, who contact you on your mobile number to confirm it.', 'يصل كل طلب إلى فريق نين، ويتواصل معك على رقم جوالك لتأكيده.']],
        ['chat', ['Support in Arabic and English', 'دعم بالعربية والإنجليزية'], ['Questions before or after ordering? Reach NEN’s offices and representatives through Contact Us.', 'عندك سؤال قبل الطلب أو بعده؟ تواصل مع مكاتب نين وممثليها من صفحة اتصل بنا.']],
    ];

    // Our Brands: the NEN Group companies (same list and logos as the homepage's NEN Group section)
    $nxsSite = 'https://site.nen-global.org/';
    $nxsBrands = [
        [['Technology', 'التقنية'], 'images/subsidiaries/nen-tech.png'],
        [['Academy', 'الأكاديمية'], 'images/subsidiaries/nen-learningacademy.png'],
        [['Aviation', 'الطيران'], 'images/subsidiaries/nenaviation.png'],
        [['Verification (vData)', 'التحقق (في داتا)'], 'images/subsidiaries/vdata.png'],
        [['Integrated Solutions', 'الحلول المتكاملة'], 'uploads/sections/file_6adf0fb8745ec.png'],
        [['BIO', 'بايو'], 'images/subsidiaries/nen-bio.png'],
        [['Foundation (NGO)', 'المؤسسة (غير ربحية)'], 'images/subsidiaries/nen-foundation-ngo.png'],
    ];
@endphp

@section('store_title', $t('Store', 'المتجر'))

@section('store_hero')
    @if ($nxsSlides->count())
        @php $nxsMulti = $nxsSlides->count() > 1; @endphp
        <section class="nx nx-hero nxs-hero" style="--nx-bg:#0e0f12" data-nx-hero @if ($nxsMulti) aria-roledescription="carousel" @endif aria-label="{{ $t('NEN Store highlights', 'أبرز ما في متجر نين') }}">
            <h1 class="visually-hidden">{{ $t('NEN Store', 'متجر نين') }}</h1>
            <div class="nx-hero__slides">
                @foreach ($nxsSlides as $i => $s)
                    <div class="nx-slide{{ $i === 0 ? ' is-active' : '' }}" data-nx-slide role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $nxsSlides->count() }}" @if ($i) aria-hidden="true" @endif>
                        <div class="nx-slide__media"><img class="nx-slide__img" src="{{ asset('storage/' . $s->image) }}" alt="" decoding="async" @if ($i === 0) fetchpriority="high" @endif></div>
                        <div class="container nxs-hero__copy">
                            <p class="nx-mono">{{ $t('NEN Store', 'متجر نين') }} · {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                            @if (trim((string) $s->title))<h2 class="nxs-hero__title" dir="auto">{{ $s->title }}</h2>@endif
                            @if (trim((string) $s->mini_desc))<p class="nxs-hero__text" dir="auto">{{ $s->mini_desc }}</p>@endif
                            <a class="nx-btn nx-btn--primary" href="{{ $s->link ?: route('products.index') }}"><span>{{ $t('Shop now', 'تسوّق الآن') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($nxsMulti)
                <div class="container nx-hero__ui">
                    <div class="nx-hero__tabs" role="tablist" aria-label="{{ $t('Choose a slide', 'اختر شريحة') }}">
                        @foreach ($nxsSlides as $i => $s)
                            <button type="button" role="tab" class="nx-hero__tab{{ $i === 0 ? ' is-active' : '' }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ $t('Slide', 'شريحة') }} {{ $i + 1 }}" data-nx-hero-tab="{{ $i }}"><span class="nx-mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><i class="nx-hero__bar"></i></button>
                        @endforeach
                    </div>
                    <div class="nx-hero__nav">
                        <span class="nx-mono"><b data-nx-hero-count>01</b> / {{ str_pad($nxsSlides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        <button type="button" class="nx-hero__arrow" data-nx-hero-prev aria-label="{{ $t('Previous slide', 'الشريحة السابقة') }}"><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></button>
                        <button type="button" class="nx-hero__arrow" data-nx-hero-next aria-label="{{ $t('Next slide', 'الشريحة التالية') }}"><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></button>
                    </div>
                </div>
            @endif
        </section>
    @else
        @include('store.partials.page-head', ['crumbs' => [], 'label' => $t('Courses & products', 'دورات ومنتجات'), 'title' => $t('NEN Store', 'متجر نين'),
            'intro' => $t('Courses and products from NEN’s network, ordered in a few steps.', 'دورات ومنتجات من شبكة نين، تطلبها في خطوات قليلة.')])
    @endif
@endsection

@section('store_content')
    {{-- Featured Categories (dashboard) --}}
    @if ($nxsFeatured->count())
        <section class="nx nx-sec nxs-cats-sec" id="store-categories" style="--nx-bg:#fff">
            <div class="container">
                @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Featured Categories', 'فئات مميزة'),
                    'intro' => $t('Browse the store by category and find the course or product you need.', 'تصفّح المتجر حسب الفئة وابحث عن الدورة أو المنتج الذي تحتاجه.')])
                <div class="nxs-cats" data-nx-group>
                    @foreach ($nxsFeatured as $nxsC)
                        <a class="nxs-cat" href="{{ route('products.index', ['categories' => [$nxsC->id]]) }}" data-nx-item data-nx-tilt>
                            <span class="nxs-cat__img">
                                @if ($nxsC->main_image)<img src="{{ asset('storage/' . $nxsC->main_image) }}" alt="" loading="lazy" decoding="async">@endif
                            </span>
                            <span class="nxs-cat__body">
                                @php $nxsCn = $nxsC->products->count(); @endphp
                                <span class="nx-mono">{{ $t($nxsCn === 1 ? '1 product' : $nxsCn . ' products', 'عدد المنتجات: ' . $nxsCn) }}</span>
                                <b>{{ $nxsC->title }}</b>
                            </span>
                            <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg>
                            <i class="nx-glare"></i>
                        </a>
                    @endforeach
                    <a class="nxs-cat nxs-cat--all" href="{{ route('products.index') }}" data-nx-item>
                        <span class="nxs-cat__icon"><svg class="nx-ic"><use href="#nxs-i-grid"/></svg></span>
                        <span class="nxs-cat__body">
                            <span class="nx-mono">{{ $t('Everything in the store', 'كل ما في المتجر') }}</span>
                            <b>{{ $t('All products', 'كل المنتجات') }}</b>
                        </span>
                        <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Our Courses (static course tracks, EN + AR) --}}
    <section class="nx nx-sec nxs-courses-sec" id="store-courses" style="--nx-bg:#f5f6f8">
        <div class="container">
            @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Our Courses', 'دوراتنا'),
                'intro' => $t('Course tracks offered through NEN’s training network, from technical skills to languages and digital marketing.', 'مسارات تدريبية تقدّمها شبكة نين للتدريب، من المهارات التقنية إلى اللغات والتسويق الإلكتروني.')])
            <ul class="nxs-courses" data-nx-group>
                @foreach ($nxsCourses as $i => [$ic, $name, $text, $keys])
                    @php $nxsTc = $nxsTrackCat($keys); @endphp
                    <li data-nx-item>
                        @if ($nxsTc)<a class="nxs-course is-link" href="{{ route('products.index', ['categories' => [$nxsTc->id]]) }}">@else<div class="nxs-course">@endif
                            <span class="nxs-course__top"><span class="nxs-course__ic"><svg class="nx-ic"><use href="#nxs-i-{{ $ic }}"/></svg></span><span class="nx-mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span></span>
                            <b class="nxs-course__name">{{ $t($name[0], $name[1]) }}</b>
                            <span class="nxs-course__text">{{ $t($text[0], $text[1]) }}</span>
                            @if ($nxsTc)<span class="nx-link">{{ $t('Browse courses', 'تصفّح الدورات') }} <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></span>@endif
                        @if ($nxsTc)</a>@else</div>@endif
                    </li>
                @endforeach
            </ul>
            <div class="nx-foot"><a class="nx-btn nx-btn--primary" href="{{ route('products.index') }}" data-nx-magnetic><span>{{ $t('Browse all courses', 'تصفّح كل الدورات') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a></div>
        </div>
    </section>

    {{-- Latest Products (dashboard: products by category) --}}
    @if ($nxsTabs->count())
        <section class="nx nx-sec nxs-latest-sec" id="store-latest" style="--nx-bg:#fff">
            <div class="container">
                @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Latest Products', 'أحدث المنتجات'),
                    'intro' => $t('New in the store, by category. Add to your cart or open a product for its details.', 'الجديد في المتجر حسب الفئة. أضِفه إلى سلتك أو افتح المنتج لمعرفة تفاصيله.')])
                @if ($nxsTabs->count() > 1)
                    <ul class="nx-chips" role="tablist" aria-label="{{ $t('Categories', 'الفئات') }}" data-nxs-tabs>
                        @foreach ($nxsTabs as $i => $nxsC)
                            <li role="presentation"><button type="button" role="tab" id="nxs-tab-{{ $nxsC->id }}" aria-controls="nxs-panel-{{ $nxsC->id }}" aria-selected="{{ $i ? 'false' : 'true' }}" class="{{ $i ? '' : 'is-active' }}">{{ $nxsC->title }}<span class="nx-chips__n">{{ $nxsC->products->count() }}</span></button></li>
                        @endforeach
                    </ul>
                @endif
                @foreach ($nxsTabs as $i => $nxsC)
                    <div class="nxs-grid" id="nxs-panel-{{ $nxsC->id }}" @if ($nxsTabs->count() > 1) role="tabpanel" aria-labelledby="nxs-tab-{{ $nxsC->id }}" @endif data-nx-group @if ($i) hidden @endif>
                        @foreach ($nxsC->products->take(8) as $nxsP)
                            @include('store.partials.card', ['p' => $nxsP, 'cat' => $nxsC->title])
                        @endforeach
                    </div>
                @endforeach
                <div class="nx-foot"><a class="nx-btn nx-btn--primary" href="{{ route('products.index') }}" data-nx-magnetic><span>{{ $t('View all products', 'عرض كل المنتجات') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a></div>
            </div>
        </section>
    @endif

    {{-- What We Offer (static, EN + AR) --}}
    <section class="nx nx-sec nx-dark nxs-offer-sec" id="store-offer" style="--nx-bg:#0e0f12">
        <div class="container">
            @include('user.home.home._head', ['n' => ++$n, 'dark' => true, 'title' => $t('What We Offer', 'ما نقدّمه'),
                'intro' => $t('A simple way to get NEN’s courses and products, with a real team behind every order.', 'طريقة بسيطة للحصول على دورات نين ومنتجاتها، مع فريق حقيقي يتابع كل طلب.')])
            <ol class="nxs-offers" data-nx-group>
                @foreach ($nxsOffers as $i => [$ic, $title, $text])
                    <li class="nxs-offer" data-nx-item>
                        <span class="nxs-offer__top"><span class="nxs-offer__ic"><svg class="nx-ic"><use href="#nxs-i-{{ $ic }}"/></svg></span><span class="nx-mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($nxsOffers), 2, '0', STR_PAD_LEFT) }}</span></span>
                        <h3>{{ $t($title[0], $title[1]) }}</h3>
                        <p>{{ $t($text[0], $text[1]) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Trending Products: the newest product (dashboard) --}}
    @if ($nxsSpot)
        @php [$nxsSp, $nxsSpCat] = $nxsSpot; $nxsSpImg = $nxsSp->main_image ? asset('storage/' . $nxsSp->main_image) : null; @endphp
        <section class="nx nx-sec nxs-spot-sec" id="store-trending" style="--nx-bg:#fff">
            <div class="container">
                @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Trending Products', 'المنتجات الرائجة'),
                    'intro' => $t('The newest addition to the store.', 'أحدث ما أُضيف إلى المتجر.')])
                <article class="nxs-spot" data-nxs-product="@include('store.partials.product-json', ['p' => $nxsSp, 'cat' => $nxsSpCat->title])" data-nx-reveal>
                    <a class="nxs-spot__media" href="{{ route('products.show', $nxsSp->id) }}" tabindex="-1" aria-hidden="true">
                        <img src="{{ $nxsSpImg ?: asset('content/images/logo.svg') }}" alt="" loading="lazy" decoding="async" @if (!$nxsSpImg) class="is-logo" @endif>
                        <span class="nxs-spot__badge nx-mono">{{ $t('New', 'جديد') }}</span>
                    </a>
                    <div class="nxs-spot__info">
                        <p class="nx-mono nxs-spot__cat">{{ $nxsSpCat->title }}</p>
                        <h3 class="nxs-spot__name"><a href="{{ route('products.show', $nxsSp->id) }}">{{ $nxsSp->name }}</a></h3>
                        @php $nxsSpText = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags((string) $nxsSp->description), ENT_QUOTES, 'UTF-8')), 260); @endphp
                        @if ($nxsSpText)<p class="nxs-spot__text">{{ $nxsSpText }}</p>@endif
                        @include('store.partials.price', ['price' => $nxsSp->price, 'big' => true])
                        <div class="nxs-spot__acts">
                            <button type="button" class="nx-btn nx-btn--primary" data-nxs-add><svg class="nx-ic"><use href="#nxs-i-bag-plus"/></svg><span>{{ $t('Add to cart', 'أضف إلى السلة') }}</span></button>
                            <a class="nx-link" href="{{ route('products.show', $nxsSp->id) }}">{{ $t('View details', 'عرض التفاصيل') }} <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    @endif

    {{-- Our Brands: the NEN Group companies (static, as on the homepage) --}}
    <section class="nx nx-sec nxs-brands-sec" id="store-brands" style="--nx-bg:#f5f6f8">
        <div class="container">
            @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Our Brands', 'علاماتنا'),
                'intro' => $t('The NEN Group companies behind the courses and services in this store.', 'شركات مجموعة نين التي تقف وراء الدورات والخدمات في هذا المتجر.')])
        </div>
        <div class="nxs-brands" data-nx-reveal>
            <ul class="nxs-brands__track">
                @foreach ([0, 1] as $nxsCopy)
                    @foreach ($nxsBrands as [$nxsBn, $nxsBl])
                        <li @if ($nxsCopy) aria-hidden="true" @endif>
                            <span class="nxs-brand__logo"><img src="{{ $nxsSite . $nxsBl }}" alt="{{ $nxsCopy ? '' : $t('NEN | ', 'نين | ') . $t($nxsBn[0], $nxsBn[1]) }}" loading="lazy" decoding="async"></span>
                            <span class="nxs-brand__name">{{ $t('NEN | ', 'نين | ') }}{{ $t($nxsBn[0], $nxsBn[1]) }}</span>
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Get the Latest Updates (static: the Media Center instead of the template's newsletter form, which saved nothing) --}}
    <section class="nx nx-sec nx-dark nxs-updates-sec" id="store-updates" style="--nx-bg:#990000">
        <div class="container nxs-updates">
            <div>
                <p class="nx-mono">{{ $t('Stay in the loop', 'ابقَ على اطلاع') }}</p>
                <h2 class="nxs-updates__title" data-nx-split>{{ $t('Get the Latest Updates', 'تابع آخر التحديثات') }}</h2>
                <p class="nxs-updates__text" data-nx-reveal>{{ $t('News, events and new courses from NEN are published in the Media Center.', 'تُنشر أخبار نين وفعالياتها ودوراتها الجديدة في المركز الإعلامي.') }}</p>
            </div>
            <div class="nxs-updates__acts" data-nx-reveal>
                <a class="nx-btn nx-btn--light" href="{{ route('blogs.index') }}" data-nx-magnetic><svg class="nx-ic"><use href="#nxs-i-news"/></svg><span>{{ $t('Visit the Media Center', 'زيارة المركز الإعلامي') }}</span></a>
                <a class="nx-btn nxs-btn--outline" href="{{ route('contact-us') }}"><span>{{ $t('Contact us', 'اتصل بنا') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
            </div>
        </div>
    </section>

    {{-- Latest Blog (dashboard blogs) --}}
    @if ($nxsBlogs->count())
        <section class="nx nx-sec nx-blogs nxs-blog-sec" id="store-blog" style="--nx-bg:#fff">
            <div class="container">
                @include('user.home.home._head', ['n' => ++$n, 'title' => $t('Latest Blog', 'أحدث المقالات'), 'intro' => $t('Check our latest news.', 'تابع آخر أخبارنا.')])
                <div class="nx-blog-grid" data-nx-group>
                    @foreach ($nxsBlogs as $blog)
                        @php $nxsBc = optional($blog->categories->first())->title; @endphp
                        <article class="nx-blog" data-nx-item>
                            <a href="{{ route('blogs.details', $blog) }}" class="nx-blog__link">
                                <div class="nx-blog__img">
                                    <img src="{{ $blog->banner ? asset('/storage/' . $blog->banner) : asset('content/images/logo.svg') }}" alt="" loading="lazy" decoding="async">
                                    @if ($nxsBc)<span class="nx-blog__cat">{{ $nxsBc }}</span>@endif
                                </div>
                                <p class="nx-mono nx-blog__meta">{{ optional($blog->published_at ? \Illuminate\Support\Carbon::parse($blog->published_at) : $blog->created_at)->translatedFormat('j F Y') }}</p>
                                <h3>{{ $blog->title }}</h3>
                                <span class="nx-link">{{ $t('Read article', 'اقرأ المقال') }} <svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></span>
                            </a>
                        </article>
                    @endforeach
                </div>
                <div class="nx-foot"><a class="nx-btn nx-btn--primary" href="{{ route('blogs.index') }}" data-nx-magnetic><span>{{ $t('See more', 'عرض المزيد') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a></div>
            </div>
        </section>
    @endif
@endsection
