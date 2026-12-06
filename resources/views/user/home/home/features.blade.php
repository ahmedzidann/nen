{{-- Features & Advantages: the dashboard's description + figures (value, label) as a photo bento with a cursor spotlight.
     The dashboard has no description field per figure, so each card's short summary is matched here by its English label. --}}
@if ($feature && $feature->files->count())
    @php
        $nxFigs = $feature->files->take(8)->values();
        $nxFigIcons = ['years', 'globe', 'bulb', 'building', 'users', 'spark', 'award', 'check'];
        $nxLead = $nxText($feature->description);
        $nxFigDescs = [
            'years' => $t('Delivering education, assessment and technology to learners and institutions.', 'نقدّم التعليم والتقييم والتكنولوجيا للمتعلمين والمؤسسات.'),
            'countries' => $t('Learners and institutions served across the Middle East, Africa and Central Asia.', 'نخدم المتعلمين والمؤسسات في الشرق الأوسط وأفريقيا وآسيا الوسطى.'),
            'solutions' => $t('Our own e-learning, e-exam and verification platforms.', 'منصاتنا الخاصة للتعلّم الإلكتروني والاختبارات الإلكترونية والتحقق.'),
            'projects' => $t('National programs for ministries, universities and development banks.', 'برامج وطنية للوزارات والجامعات وبنوك التنمية.'),
            'customers' => $t('Learners, institutions and employers who rely on NEN.', 'متعلمون ومؤسسات وأصحاب عمل يعتمدون على نين.'),
            'innovations' => $t('Including award-winning accessibility apps for deaf and visually impaired users.', 'منها تطبيقات حائزة على جوائز لتمكين الصم وضعاف البصر.'),
            'awards' => $t('Microsoft Gold-Certified Partner since 2008 and Microsoft Partner of the Year 2013.', 'شريك ذهبي معتمد من مايكروسوفت منذ 2008، وشريك العام من مايكروسوفت 2013.'),
            'satisfaction' => $t('Secure, quality-assured delivery for every candidate and every client.', 'تنفيذ آمن ومضمون الجودة لكل مرشح ولكل عميل.'),
            'partners' => $t('Training centers, test centers and institutions working with NEN.', 'مراكز تدريب ومراكز اختبار ومؤسسات تعمل مع نين.'),
            'clients' => $t('Ministries, universities and global brands that trust NEN.', 'وزارات وجامعات وعلامات تجارية عالمية تثق في نين.'),
        ];
    @endphp
    <section class="nx nx-sec nx-features" id="features-section" style="--nx-bg:#fff">
        <div class="container">
            <div class="nx-fhead">
                @include('user.home.home._head', ['n' => ++$nxSec->n, 'title' => $t('Features & Advantages', 'المميزات والمزايا')])
                @if ($nxLead)
                    <p class="nx-lead" data-nx-scrub>{{ $nxLead }}</p>
                @endif
            </div>
            <div class="nx-bento" data-nx-spotlight data-nx-group>
                @foreach ($nxFigs as $i => $fig)
                    @php
                        $nxVal = trim((string) $fig->title);
                        $nxNum = preg_match('/^(\d+)(.*)$/u', $nxVal, $nxM) ? $nxM : null;
                        $nxMod = $i === 0 ? ' nx-card--feature' : ($i === $nxFigs->count() - 1 && $i > 0 ? ' nx-card--wide' : '');
                        $nxDesc = $nxFigDescs[trim(mb_strtolower((string) $fig->getTranslation('sub_title', 'en', true)))] ?? '';
                    @endphp
                    <article class="nx-card{{ $nxMod }}" data-nx-item>
                        <div class="nx-card__media"><img src="{{ $nxPhoto('features', $i) }}" alt="" loading="lazy" decoding="async"></div>
                        <div class="nx-card__top">{!! $nxIcon($nxIcons[$nxFigIcons[$i % 8]]) !!}<span class="nx-mono">{{ $nxPad($i + 1) }} / {{ $nxPad($nxFigs->count()) }}</span></div>
                        <div class="nx-card__body">
                            <b class="nx-card__num" @if ($nxNum) data-nx-count="{{ $nxNum[1] }}" data-nx-suffix="{{ $nxNum[2] }}" @endif>{{ $nxVal }}</b>
                            <h3 class="nx-card__title">{{ \Illuminate\Support\Str::ucfirst((string) $fig->sub_title) }}</h3>
                            @if ($nxDesc !== '')
                                <p class="nx-card__desc">{{ $nxDesc }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
