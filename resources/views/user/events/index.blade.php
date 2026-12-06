{{--
 | Events page (/{locale}/events, App\Http\Controllers\User\Events\EventController@index).
 | Same layout and design system as the homepage and the store: user.layout.index_master (marquee, header, nav,
 | footer) + content/home/nx.css / nx.js, with content/events/nx-events.css + nx-events.js for this page:
 |  - a card that plays through every event on its own (pauses on hover, arrows, dots, pause button)
 |  - a month calendar with each event on its days: hover (or keyboard focus) shows a popup, selecting it shows its card
 |  - all events below, upcoming first, then past
 | $events / $upcoming / $past are arrays built by the controller (see resources/data/events.php for the fields).
--}}
@extends('user.layout.index_master')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
    $nxeVer = fn ($p) => @filemtime(public_path($p)) ?: 1;
    $nxeNext = $upcoming->first();
    $nxeVenue = fn ($e) => $e['venue'] === 'online' ? $t('Online', 'عبر الإنترنت') : $t('On-site', 'حضوري');
@endphp

@section('page_name'){{ $t('Events', 'الفعاليات') }} | {{ $t('NEN', 'نين') }}@endsection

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css">
    <link rel="stylesheet" href="{{ asset('content/home/nx.css') }}?v={{ $nxeVer('content/home/nx.css') }}">
    <link rel="stylesheet" href="{{ asset('content/events/nx-events.css') }}?v={{ $nxeVer('content/events/nx-events.css') }}">
@endsection

@section('hero')
    {{-- icons (24x24 line icons, same style as the homepage's) --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="nxe-i-cal" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M8 3v4M16 3v4M3.5 10h17"/></symbol>
        <symbol id="nxe-i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
        <symbol id="nxe-i-pin" viewBox="0 0 24 24"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.4"/></symbol>
        <symbol id="nxe-i-onsite" viewBox="0 0 24 24"><path d="M4 20.5h16M6 20.5V5.5l7-2.5v17.5M13 8.5h5v12"/><path d="M9 8h1M9 11.5h1M9 15h1M15.5 12h.5M15.5 15.5h.5"/></symbol>
        <symbol id="nxe-i-online" viewBox="0 0 24 24"><rect x="3" y="6" width="13" height="12" rx="2.5"/><path d="M16 10.5l5-3v9l-5-3"/></symbol>
        <symbol id="nxe-i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="nxe-i-chev" viewBox="0 0 24 24"><path d="M9.5 6l6 6-6 6"/></symbol>
        <symbol id="nxe-i-pause" viewBox="0 0 24 24"><path d="M9 6.5v11M15 6.5v11"/></symbol>
        <symbol id="nxe-i-play" viewBox="0 0 24 24"><path d="M8.5 6.2v11.6L18 12z"/></symbol>
    </svg>

    <section class="nx nxe-head" style="--nx-bg:#0e0f12">
        <div class="container">
            <nav class="nxe-crumbs" aria-label="{{ $t('Breadcrumb', 'مسار التنقل') }}">
                <ol>
                    <li><a href="{{ route('web.home') }}">{{ $t('Home', 'الرئيسية') }}</a></li>
                    <li><span aria-current="page">{{ $t('Events', 'الفعاليات') }}</span></li>
                </ol>
            </nav>
            <p class="nx-mono nxe-head__label">{{ $t('NEN · Events', 'نين · الفعاليات') }}</p>
            <h1 class="nxe-head__title">{{ $t('Events', 'الفعاليات') }}</h1>
            <p class="nxe-head__intro">{{ $t('Discover unique educational journeys with us: exhibitions, conferences, workshops and webinars across our network.', 'اكتشف معنا رحلات تعليمية مميزة: معارض ومؤتمرات وورش عمل وندوات عبر الإنترنت في مختلف دول شبكتنا.') }}</p>
            <dl class="nxe-stats">
                <div><dt>{{ $t('Events', 'الفعاليات') }}</dt><dd>{{ $events->count() }}</dd></div>
                <div><dt>{{ $t('Countries', 'الدول') }}</dt><dd>{{ $countries }}</dd></div>
                <div><dt>{{ $t('Next event', 'الفعالية القادمة') }}</dt><dd>{{ $nxeNext ? $nxeNext['date'] : $t('To be announced', 'يُعلن عنها قريبًا') }}</dd></div>
            </dl>
        </div>
    </section>
@endsection

@section('content')
    <div id="nx-root" class="nxe">
        {{-- 01 · calendar + rotating card --}}
        <section class="nx nx-sec" id="events-calendar" style="--nx-bg:#fff">
            <div class="container">
                @include('user.home.home._head', [
                    'n' => 1,
                    'title' => $t('Events calendar', 'تقويم الفعاليات'),
                    'intro' => $t('Hover an event on the calendar for a quick look, or select it to bring up its card. The card plays through every event on its own.', 'مرّر المؤشر على أي فعالية في التقويم لمعاينتها سريعًا، أو اخترها لعرض بطاقتها. وتتنقّل البطاقة بين الفعاليات تلقائيًا.'),
                ])

                @if ($events->isEmpty())
                    <p class="nxe-empty">{{ $t('There are no events yet. New dates will appear here as soon as they are announced.', 'لا توجد فعاليات بعد. ستظهر المواعيد الجديدة هنا فور الإعلان عنها.') }}</p>
                @else
                    <div class="nxe-board" id="nxe-board">
                        {{-- rotating card --}}
                        <div class="nxe-spot" data-nxe-spot role="region" aria-roledescription="{{ $t('carousel', 'عرض متتابع') }}" aria-label="{{ $t('Events', 'الفعاليات') }}">
                            <div class="nxe-spot__stage">
                                @foreach ($events as $i => $e)
                                    <article class="nxe-card{{ $i === 0 ? ' is-active' : '' }}" data-nxe-card data-id="{{ $e['id'] }}"
                                        role="group" aria-roledescription="{{ $t('slide', 'شريحة') }}" aria-label="{{ $i + 1 }} / {{ $events->count() }}"
                                        @if ($i) aria-hidden="true" inert @endif>
                                        <div class="nxe-card__media">
                                            @if ($e['image'])<img src="{{ $e['image'] }}" alt="" loading="{{ $i === 0 ? 'eager' : 'lazy' }}" decoding="async">@endif
                                            <span class="nxe-pill"><b>{{ $e['day'] }}</b><small>{{ $e['month'] }}</small></span>
                                            <span class="nxe-status nxe-status--{{ $e['past'] ? 'past' : 'next' }}">{{ $e['past'] ? $t('Ended', 'انتهت') : $t('Upcoming', 'قادمة') }}</span>
                                        </div>
                                        <div class="nxe-card__body">
                                            <p class="nxe-when">
                                                <svg class="nxe-ic"><use href="#nxe-i-cal"/></svg>
                                                <span>{{ $e['date'] }}</span>
                                                @if ($e['time'])<span class="nxe-when__time"><svg class="nxe-ic"><use href="#nxe-i-clock"/></svg>{{ $e['time'] }}</span>@endif
                                            </p>
                                            <h3 class="nxe-card__title">{{ $e['title'] }}</h3>
                                            @if ($e['description'])<p class="nxe-card__desc">{{ $e['description'] }}</p>@endif
                                            <div class="nxe-meta">
                                                <span class="nxe-venue nxe-venue--{{ $e['venue'] }}"><svg class="nxe-ic"><use href="#nxe-i-{{ $e['venue'] }}"/></svg>{{ $nxeVenue($e) }}</span>
                                                @if ($e['country'])<span class="nxe-country"><span class="fi fi-{{ $e['country'] }}" aria-hidden="true"></span>{{ $e['countryName'] }}</span>@endif
                                            </div>
                                            @if ($e['location'])
                                                <p class="nxe-loc"><svg class="nxe-ic"><use href="#nxe-i-pin"/></svg><span>{{ $e['location'] }}</span></p>
                                            @endif
                                            <div class="nxe-card__actions">
                                                @if ($e['url'] && !$e['past'])
                                                    <a class="nx-btn nx-btn--primary nxe-book" href="{{ $e['url'] }}" target="_blank" rel="noopener">{{ $t('Book now', 'احجز الآن') }} <svg class="nx-ic nx-arrow"><use href="#nxe-i-arrow"/></svg></a>
                                                @endif
                                                <button type="button" class="nxe-showcal" data-nxe-show="{{ $e['id'] }}"><svg class="nxe-ic"><use href="#nxe-i-cal"/></svg>{{ $t('Show on calendar', 'عرض في التقويم') }}</button>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            @if ($events->count() > 1)
                                <div class="nxe-spot__ctrl">
                                    <div class="nxe-spot__progress" aria-hidden="true"><i data-nxe-progress></i></div>
                                    <div class="nxe-spot__row">
                                        <div class="nxe-spot__nav">
                                            <button type="button" class="nxe-round" data-nxe-prev aria-label="{{ $t('Previous event', 'الفعالية السابقة') }}"><svg class="nxe-ic nxe-back"><use href="#nxe-i-chev"/></svg></button>
                                            <span class="nx-mono nxe-spot__count" data-nxe-count>01 / {{ str_pad((string) $events->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                            <button type="button" class="nxe-round" data-nxe-next aria-label="{{ $t('Next event', 'الفعالية التالية') }}"><svg class="nxe-ic nxe-fwd"><use href="#nxe-i-chev"/></svg></button>
                                        </div>
                                        <div class="nxe-spot__dots">
                                            @foreach ($events as $i => $e)
                                                <button type="button" class="nxe-dot{{ $i === 0 ? ' is-active' : '' }}" data-nxe-dot aria-label="{{ $e['title'] }}" @if ($i === 0) aria-current="true" @endif></button>
                                            @endforeach
                                        </div>
                                        <button type="button" class="nxe-round nxe-spot__toggle" data-nxe-toggle aria-pressed="false" aria-label="{{ $t('Pause', 'إيقاف مؤقت') }}">
                                            <svg class="nxe-ic nxe-ic--pause"><use href="#nxe-i-pause"/></svg>
                                            <svg class="nxe-ic nxe-ic--play"><use href="#nxe-i-play"/></svg>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- month calendar (days, chips and the list are built by nx-events.js) --}}
                        <div class="nxe-cal" data-nxe-cal>
                            <div class="nxe-cal__head">
                                <div class="nxe-cal__nav">
                                    <button type="button" class="nxe-round" data-nxe-cal-prev aria-label="{{ $t('Previous month', 'الشهر السابق') }}"><svg class="nxe-ic nxe-back"><use href="#nxe-i-chev"/></svg></button>
                                    <h3 class="nxe-cal__month" id="nxe-month" data-nxe-month aria-live="polite"></h3>
                                    <button type="button" class="nxe-round" data-nxe-cal-next aria-label="{{ $t('Next month', 'الشهر التالي') }}"><svg class="nxe-ic nxe-fwd"><use href="#nxe-i-chev"/></svg></button>
                                </div>
                                <button type="button" class="nxe-cal__today" data-nxe-cal-today>{{ $t('Today', 'اليوم') }}</button>
                            </div>
                            <div class="nxe-cal__grid" role="grid" aria-labelledby="nxe-month">
                                <div class="nxe-cal__row nxe-cal__dows" role="row" data-nxe-dows></div>
                                <div data-nxe-days></div>
                            </div>
                            <div class="nxe-cal__foot">
                                <p class="nxe-cal__empty" data-nxe-empty hidden>
                                    <span>{{ $t('No events this month.', 'لا توجد فعاليات في هذا الشهر.') }}</span>
                                    <button type="button" class="nxe-jump" data-nxe-jump hidden></button>
                                </p>
                                <ul class="nxe-cal__list" data-nxe-list></ul>
                                <ul class="nxe-legend">
                                    <li><i class="nxe-legend__onsite"></i>{{ $t('On-site', 'حضوري') }}</li>
                                    <li><i class="nxe-legend__online"></i>{{ $t('Online', 'عبر الإنترنت') }}</li>
                                    <li><i class="nxe-legend__today"></i>{{ $t('Today', 'اليوم') }}</li>
                                </ul>
                            </div>
                            {{-- hover popup (visual only: each event button carries its own label) --}}
                            <div class="nxe-pop" data-nxe-pop aria-hidden="true">
                                <div class="nxe-pop__media"><img data-nxe-pop-img alt=""><span data-nxe-pop-status></span></div>
                                <div class="nxe-pop__body">
                                    <p class="nx-mono nxe-pop__when" data-nxe-pop-when></p>
                                    <p class="nxe-pop__title" data-nxe-pop-title></p>
                                    <p class="nxe-pop__meta"><span data-nxe-pop-venue></span><span class="nxe-pop__sep">·</span><span data-nxe-pop-flag></span><span data-nxe-pop-country></span></p>
                                    <p class="nxe-pop__loc" data-nxe-pop-loc></p>
                                    <p class="nxe-pop__hint">{{ $t('Click to show its card', 'انقر لعرض بطاقتها') }} <svg class="nxe-ic nxe-fwd"><use href="#nxe-i-arrow"/></svg></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- 02 · all events --}}
        @if ($events->isNotEmpty())
            <section class="nx nx-sec" id="all-events" style="--nx-bg:#f5f6f8">
                <div class="container">
                    @include('user.home.home._head', [
                        'n' => 2,
                        'title' => $t('All events', 'كل الفعاليات'),
                        'intro' => $t('Every event in one place, the coming ones first.', 'كل الفعاليات في مكان واحد، والقادمة منها أولًا.'),
                    ])
                    @foreach ([[$t('Upcoming', 'القادمة'), $upcoming, false], [$t('Past events', 'الفعاليات السابقة'), $past, true]] as [$nxeGroup, $nxeList, $nxeIsPast])
                        @if ($nxeIsPast && $nxeList->isEmpty())
                            @continue
                        @endif
                        <div class="nxe-group">
                            <h3 class="nxe-group__title">{{ $nxeGroup }} <span class="nx-mono nxe-group__n">{{ str_pad((string) $nxeList->count(), 2, '0', STR_PAD_LEFT) }}</span></h3>
                            @if ($nxeList->isEmpty())
                                <p class="nxe-empty">{{ $t('No upcoming events right now. New dates will appear here as soon as they are announced.', 'لا توجد فعاليات قادمة حاليًا. ستظهر المواعيد الجديدة هنا فور الإعلان عنها.') }}</p>
                            @else
                                <div class="nxe-grid" data-nx-group>
                                    @foreach ($nxeList as $e)
                                        <article class="nxe-tile{{ $e['past'] ? ' is-past' : '' }}" data-nx-item>
                                            <div class="nxe-tile__media">
                                                @if ($e['image'])<img src="{{ $e['image'] }}" alt="" loading="lazy" decoding="async">@endif
                                                <span class="nxe-pill"><b>{{ $e['day'] }}</b><small>{{ $e['month'] }}</small></span>
                                                <span class="nxe-status nxe-status--{{ $e['past'] ? 'past' : 'next' }}">{{ $e['past'] ? $t('Ended', 'انتهت') : $t('Upcoming', 'قادمة') }}</span>
                                            </div>
                                            <div class="nxe-tile__body">
                                                <p class="nxe-when"><svg class="nxe-ic"><use href="#nxe-i-cal"/></svg><span>{{ $e['date'] }}</span></p>
                                                <h4 class="nxe-tile__title">{{ $e['title'] }}</h4>
                                                <div class="nxe-meta">
                                                    <span class="nxe-venue nxe-venue--{{ $e['venue'] }}"><svg class="nxe-ic"><use href="#nxe-i-{{ $e['venue'] }}"/></svg>{{ $nxeVenue($e) }}</span>
                                                    @if ($e['country'])<span class="nxe-country"><span class="fi fi-{{ $e['country'] }}" aria-hidden="true"></span>{{ $e['countryName'] }}</span>@endif
                                                </div>
                                                <div class="nxe-tile__actions">
                                                    <button type="button" class="nxe-showcal" data-nxe-show="{{ $e['id'] }}"><svg class="nxe-ic"><use href="#nxe-i-cal"/></svg>{{ $t('View on calendar', 'عرض في التقويم') }}</button>
                                                    @if ($e['url'] && !$e['past'])
                                                        <a class="nxe-booklink" href="{{ $e['url'] }}" target="_blank" rel="noopener">{{ $t('Book now', 'احجز الآن') }} <svg class="nxe-ic nxe-fwd"><use href="#nxe-i-arrow"/></svg></a>
                                                    @endif
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@section('websiteScript')
@php
    $nxeData = [
        'lang' => app()->getLocale(),
        'events' => $events->map(fn ($e) => collect($e)->only(['id', 'title', 'start', 'end', 'date', 'time', 'venue', 'location', 'country', 'countryName', 'image', 'past']))->values(),
        't' => [
            'upcoming' => $t('Upcoming', 'قادمة'),
            'ended' => $t('Ended', 'انتهت'),
            'onsite' => $t('On-site', 'حضوري'),
            'online' => $t('Online', 'عبر الإنترنت'),
            'nextEvent' => $t('Next event', 'الفعالية التالية'),
            'prevEvent' => $t('Previous event', 'الفعالية السابقة'),
            'pause' => $t('Pause', 'إيقاف مؤقت'),
            'play' => $t('Play', 'تشغيل'),
        ],
    ];
@endphp
    <script type="application/json" id="nxe-data">{!! json_encode($nxeData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.min.js"></script>
    <script src="{{ asset('content/home/nx.js') }}?v={{ $nxeVer('content/home/nx.js') }}"></script>
    <script src="{{ asset('content/events/nx-events.js') }}?v={{ $nxeVer('content/events/nx-events.js') }}"></script>
@endsection
