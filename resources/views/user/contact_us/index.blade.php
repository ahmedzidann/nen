{{--
 | Contact Us (redesign, App\Http\Controllers\User\ContactUs\ContactUsController@index). Same layout and design system as
 | the homepage: user.layout.index_master + content/home/nx.css / nx.js.
 |  1. Our Locations (user/contact_us/locations.blade.php, moved here from the homepage): dotted world map, office tabs,
 |     pins and office cards, from the dashboard's Contact Us offices.
 |  2. The contact form beside the dashboard's service desks (user/home/home/contact.blade.php, also on the homepage).
 | It replaces the amCharts map and the office tables, which showed the same offices; the old page is index_old.blade.php.
--}}
@extends('user.layout.index_master')

@php
    $nxAr = app()->getLocale() === 'ar';
    $t = fn ($en, $ar) => $nxAr ? $ar : $en;
    $nxPad = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
    $nxSec = (object) ['n' => 0];   // running section number above each title (shared by the included sections)
    $nxIcon = fn ($d) => '<svg class="nx-ic" viewBox="0 0 24 24" aria-hidden="true">' . $d . '</svg>';
    $nxArrow = '<svg class="nx-ic nx-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    $nxIcons = [
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
    ];
    $nxVer = fn ($p) => @filemtime(public_path($p)) ?: 1;
    $nxOnContactPage = true;   // the form section skips its "see our offices" link here
    $nxOfficeCountries = $contactOffices->pluck('country_id')->filter()->unique()->count();
@endphp

@section('page_name'){{ $t('Contact us', 'اتصل بنا') }} | {{ $t('NEN', 'نين') }}@endsection

@section('websiteStyle')
    {{-- same locale sync as the homepage: the layout reads the page direction from localStorage.lang --}}
    <script>
        (function (l) {
            try { localStorage.setItem('lang', l); } catch (e) {}
            document.documentElement.lang = l;
            document.documentElement.dir = l === 'ar' ? 'rtl' : 'ltr';
        })(@json(app()->getLocale()));
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.css">
    <link rel="stylesheet" href="{{ asset('content/home/nx.css') }}?v={{ $nxVer('content/home/nx.css') }}">
@endsection

@section('hero')
    <section class="nx nx-phead" style="--nx-bg:#0e0f12">
        <div class="container">
            <nav class="nx-phead__crumbs" aria-label="{{ $t('Breadcrumb', 'مسار التنقل') }}">
                <ol>
                    <li><a href="{{ route('web.home') }}">{{ $t('Home', 'الرئيسية') }}</a></li>
                    <li><span aria-current="page">{{ $t('Contact us', 'اتصل بنا') }}</span></li>
                </ol>
            </nav>
            <p class="nx-mono nx-phead__label">{{ $t('NEN · Contact', 'نين · تواصل معنا') }}</p>
            <h1 class="nx-phead__title">{{ $t('Contact us', 'اتصل بنا') }}</h1>
            <p class="nx-phead__intro">{{ $t('Reach out to us for any inquiries or support. Our team is here to assist you with all your needs.', 'تواصل معنا لأي استفسار أو دعم، ففريقنا هنا لمساعدتك في كل ما تحتاجه.') }}</p>
            <dl class="nx-phead__stats">
                <div><dt>{{ $t('Offices & representatives', 'المكاتب والممثلون') }}</dt><dd>{{ $contactOffices->count() }}</dd></div>
                <div><dt>{{ $t('Countries', 'الدول') }}</dt><dd>{{ $nxOfficeCountries }}</dd></div>
                <div><dt>{{ $t('Service desks', 'أقسام الخدمة') }}</dt><dd>{{ $contactServices->unique(fn ($s) => $s->title . '|' . $s->email)->count() }}</dd></div>
            </dl>
        </div>
    </section>
@endsection

@section('content')
    <div id="nx-root">
        @include('user.contact_us.locations')
        @include('user.home.home.contact')
    </div>
@endsection

@section('websiteScript')
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.min.js"></script>
    <script src="{{ asset('content/home/nx.js') }}?v={{ $nxVer('content/home/nx.js') }}"></script>
@endsection
