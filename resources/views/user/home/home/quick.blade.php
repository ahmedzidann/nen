{{-- Quick access: the dashboard's upper Sidebar Resources, as cards overlapping the bottom of the hero.
     Subtitle: the dashboard's sub_title when filled in, else the built-in line for that card (matched by its English
     title). The Events card scrolls to the homepage Events section (#events-section). --}}
@if ($upperDidebarResources->count())
    @php
        $nxQuickSubs = [
            'events' => $t('Conferences, workshops and exhibitions across the network.', 'مؤتمرات وورش عمل ومعارض في أنحاء الشبكة.'),
            'virtual academy' => $t('Live and on-demand online learning, wherever you are.', 'تعلّم إلكتروني مباشر وعند الطلب، أينما كنت.'),
            'book your exam' => $t('Reserve your seat at an authorized NEN test center.', 'احجز مقعدك في أحد مراكز الاختبار المعتمدة من نين.'),
            'international certificates' => $t('Internationally recognised certificates for every career stage.', 'شهادات معترف بها دوليًا لكل مرحلة مهنية.'),
            'contacts' => $t('Reach the right NEN team for your request.', 'تواصل مع فريق نين المناسب لطلبك.'),
        ];
    @endphp
    <nav class="nx nx-quick" aria-label="{{ $t('Quick access', 'وصول سريع') }}">
        <div class="container">
            <ul class="nx-quick__grid">
                @foreach ($upperDidebarResources as $resource)
                    @php
                        $nxQTitle = $nxAr ? $resource->title : \Illuminate\Support\Str::title(mb_strtolower((string) $resource->title));
                        $nxQKey = trim(mb_strtolower((string) $resource->getTranslation('title', 'en', true)));
                        $nxQSub = trim((string) $resource->sub_title) ?: ($nxQuickSubs[$nxQKey] ?? '');
                        $nxQUrl = $nxQKey === 'events' ? route('web.home') . '#events-section' : ($resource->url ?: '#');
                    @endphp
                    <li>
                        <a class="nx-quick__card" href="{{ $nxQUrl }}">
                            <span class="nx-quick__ic">
                                @if ($resource->resource)
                                    <img src="{{ asset('/storage/' . $resource->resource) }}" alt="" loading="lazy">
                                @else
                                    {!! $nxIcon($nxIcons['star']) !!}
                                @endif
                            </span>
                            <span class="nx-quick__txt"><b>{{ $nxQTitle }}</b>@if ($nxQSub !== '')<span>{{ $nxQSub }}</span>@endif</span>
                            {!! $nxArrow !!}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
@endif
