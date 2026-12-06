{{-- Events (#events-section): a card that plays through every event on its own (pauses on hover, arrows, dots, pause
     button) beside a month calendar with each event on its days: hover (or keyboard focus) shows a popup, selecting it
     shows its card. The header's Events link, the mobile menu's and the Events quick card scroll here.
     $homeEvents comes from HomeController::getEvents() (resources/data/events.php for now); content/events/nx-events.css
     and nx-events.js (loaded by home.blade.php) style and run it. --}}
@php
    $nxeEvents = $homeEvents ?? collect();
    $nxeVenue = fn ($e) => $e['venue'] === 'online' ? $t('Online', 'عبر الإنترنت') : $t('On-site', 'حضوري');
@endphp
<section class="nx nx-sec nxe" id="events-section" style="--nx-bg:#fff">
    {{-- icons (24x24 line icons, same style as the rest of the homepage) --}}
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

    <div class="container">
        @include('user.home.home._head', [
            'n' => ++$nxSec->n,
            'title' => $t('Upcoming Events', 'الفعاليات القادمة'),
            'intro' => $t('Discover unique educational journeys with us: exhibitions, conferences, workshops and webinars across our network. Hover an event on the calendar for a quick look, or select it to bring up its card.', 'اكتشف معنا رحلات تعليمية مميزة: معارض ومؤتمرات وورش عمل وندوات عبر الإنترنت في مختلف دول شبكتنا. مرّر المؤشر على أي فعالية في التقويم لمعاينتها سريعًا، أو اخترها لعرض بطاقتها.'),
        ])

        @if ($nxeEvents->isEmpty())
            <p class="nxe-empty">{{ $t('There are no events yet. New dates will appear here as soon as they are announced.', 'لا توجد فعاليات بعد. ستظهر المواعيد الجديدة هنا فور الإعلان عنها.') }}</p>
        @else
            <div class="nxe-board" id="nxe-board">
                {{-- rotating card --}}
                <div class="nxe-spot" data-nxe-spot role="region" aria-roledescription="{{ $t('carousel', 'عرض متتابع') }}" aria-label="{{ $t('Events', 'الفعاليات') }}">
                    <div class="nxe-spot__stage">
                        @foreach ($nxeEvents as $i => $e)
                            <article class="nxe-card{{ $i === 0 ? ' is-active' : '' }}" data-nxe-card data-id="{{ $e['id'] }}"
                                role="group" aria-roledescription="{{ $t('slide', 'شريحة') }}" aria-label="{{ $i + 1 }} / {{ $nxeEvents->count() }}"
                                @if ($i) aria-hidden="true" inert @endif>
                                <div class="nxe-card__media">
                                    @if ($e['image'])<img src="{{ $e['image'] }}" alt="" loading="lazy" decoding="async">@endif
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
                    @if ($nxeEvents->count() > 1)
                        <div class="nxe-spot__ctrl">
                            <div class="nxe-spot__progress" aria-hidden="true"><i data-nxe-progress></i></div>
                            <div class="nxe-spot__row">
                                <div class="nxe-spot__nav">
                                    <button type="button" class="nxe-round" data-nxe-prev aria-label="{{ $t('Previous event', 'الفعالية السابقة') }}"><svg class="nxe-ic nxe-back"><use href="#nxe-i-chev"/></svg></button>
                                    <span class="nx-mono nxe-spot__count" data-nxe-count>01 / {{ str_pad((string) $nxeEvents->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                    <button type="button" class="nxe-round" data-nxe-next aria-label="{{ $t('Next event', 'الفعالية التالية') }}"><svg class="nxe-ic nxe-fwd"><use href="#nxe-i-chev"/></svg></button>
                                </div>
                                <div class="nxe-spot__dots">
                                    @foreach ($nxeEvents as $i => $e)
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

                {{-- month calendar (days, chips and the phone list are built by nx-events.js) --}}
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

            @php
                $nxeData = [
                    'lang' => app()->getLocale(),
                    'events' => $nxeEvents->map(fn ($e) => collect($e)->only(['id', 'title', 'start', 'end', 'date', 'time', 'venue', 'location', 'country', 'countryName', 'image', 'past']))->values(),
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
        @endif
    </div>
</section>
