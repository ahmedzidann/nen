{{-- Find Us: one card per Find Us sub-page (Testing Centers, Certified Trainers, ...). Each card shows HOW MANY of
     that service exist (active Find Us entries); choosing a country recounts for that country. Counts are real.
     The panel on the right is the dotted world map (nx.js findMap): choosing a country flies and zooms to it; choosing
     a service zooms to the countries that have it, with a pin and count on each. --}}
@if ($findusItems->count() > 0)
    @php
        $nxTypes = $findusItems->values();
        $nxTypeIds = $nxTypes->pluck('id')->all();
        $nxZero = array_fill(0, count($nxTypeIds), 0);
        $nxCounts = [];
        foreach ($networkCountries as $c) { $nxCounts[$c->title] = $nxZero; }
        foreach ($countries as $entry) {
            if (strtolower((string) $entry->status) !== 'active') continue;
            $nxCn = optional(optional($entry->state)->country)->title;
            $nxTi = array_search($entry->page_id, $nxTypeIds);
            if ($nxCn === null || $nxTi === false) continue;
            $nxCounts[$nxCn] = $nxCounts[$nxCn] ?? $nxZero;
            $nxCounts[$nxCn][$nxTi]++;
        }
        $nxTotals = array_map(fn ($i) => array_sum(array_column($nxCounts, $i)), array_keys($nxTypeIds));
        $nxFindData = [
            'names' => $nxTypes->pluck('name'),
            'urls' => $nxTypes->map(fn ($p) => url(app()->getLocale() . '/find-us/' . $p->slug . '?page_id=' . $p->id)),
            'counts' => $nxCounts,
            'totals' => $nxTotals,
            'labels' => [
                'in' => $t('in', 'في'), 'network' => $t('across the NEN network', 'في شبكة نين'), 'all' => $t('Across the NEN network', 'في شبكة نين'),
                'searching' => $t('Searching the NEN network…', 'جارٍ البحث في شبكة نين…'),
                'netName' => $t('NEN network', 'شبكة نين'),
                'countries' => $t('Present in :n countries', 'عدد الدول: :n'),
                'listed' => $t(':n locations listed', 'المواقع المدرجة: :n'),
                'listed1' => $t('1 location listed', 'المواقع المدرجة: 1'),
                'none' => $t('No :service listed here yet', 'لا توجد :service مدرجة هنا بعد'),
                'pick' => $t('Pick a service to locate it', 'اختر خدمة لتحديد مواقعها'),
            ],
        ];
        $nxFindFallback = ['building', 'users', 'briefcase', 'award', 'cap', 'doc', 'phone'];
    @endphp
    <section class="nx nx-sec nx-sec--find" id="stats-section" style="--nx-bg:#fff">
        <div class="container">
            @include('user.home.home._head', ['n' => ++$nxSec->n, 'title' => $findusParent->name ?? $t('Find Us', 'اعثر علينا'), 'intro' => $findusParent ? $nxText($findusParent->home_description) : ''])
            <div class="nx-find">
                <div class="nx-find__main">
                    @if (count($nxCounts))
                        <label class="nx-select nx-find__country"><span class="nx-mono">{{ $t('Country', 'الدولة') }}</span>
                            <select data-nx-find-country>
                                <option value="">{{ $t('All countries', 'كل الدول') }}</option>
                                @foreach (array_keys($nxCounts) as $nxCountry)
                                    <option value="{{ $nxCountry }}">{{ $nxCountry }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    <ul class="nx-find__types" role="radiogroup" aria-label="{{ $t('Service', 'الخدمة') }}">
                        @foreach ($nxTypes as $i => $type)
                            @php $nxFIcon = $nxMedia($type, 'icon'); @endphp
                            <li>
                                <button type="button" role="radio" aria-checked="false" data-nx-find-type="{{ $i }}">
                                    <span class="nx-find__ic{{ $nxFIcon ? ' is-img' : '' }}">@if ($nxFIcon)<img src="{{ $nxFIcon }}" alt="" loading="lazy">@else{!! $nxIcon($nxIcons[$nxFindFallback[$i % count($nxFindFallback)]]) !!}@endif</span>
                                    <b class="nx-find__count" data-nx-find-n data-nx-count="{{ $nxTotals[$i] }}">{{ $nxTotals[$i] }}</b>
                                    <span class="nx-find__label" data-nx-find-label>{{ $type->name }}</span>
                                    {!! $nxArrow !!}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="nx-find__result" data-nx-find-result data-src="{{ asset('content/home/world-map-dots.json') }}?v={{ $nxVer('content/home/world-map-dots.json') }}">
                    <svg class="nx-findmap__svg" viewBox="0 0 858 432" aria-hidden="true"><g data-nx-findmap-dots></g></svg>
                    <i class="nx-findmap__sweep" aria-hidden="true"></i>
                    <ol class="nx-findmap__pins" data-nx-findmap-pins aria-hidden="true"></ol>
                    <div class="nx-findmap__hud" aria-live="polite">
                        <p class="nx-mono" data-nx-find-where>{{ $t('NEN network', 'شبكة نين') }}</p>
                        <h3 data-nx-find-title>{{ str_replace(':n', count($nxCounts), $t('Present in :n countries', 'عدد الدول: :n')) }}</h3>
                        <a class="nx-btn nx-btn--primary" href="#" data-nx-find-go hidden><span>{{ $t('View the list', 'عرض القائمة') }}</span>{!! $nxArrow !!}</a>
                    </div>
                </div>
            </div>
        </div>
        <script type="application/json" id="nx-find-data">@json($nxFindData)</script>
    </section>
@endif
