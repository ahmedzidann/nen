{{-- Contact form (homepage, and the Contact Us page with $nxOnContactPage = true): the dashboard's service desks
     (Contact Us services: department + email) beside the form. Same fields and endpoint as the old Contact Us form
     (contacts.store → ContactController@store, JSON); nx.js sends it and shows field errors and a thank-you panel. --}}
@php
    $nxDepartments = [
        0 => $t('Customer Service', 'خدمة العملاء'),
        1 => $t('Technical Support', 'الدعم الفني'),
        2 => $t('Sales and Marketing', 'المبيعات والتسويق'),
        3 => $t('Operation and Quality', 'العمليات والجودة'),
        4 => $t('Purchase and Finance', 'المشتريات والمالية'),
        5 => $t('International Testing', 'الاختبارات الدولية'),
        6 => $t('Education and Training', 'التعليم والتدريب'),
    ];
    $nxDesks = ($contactServices ?? collect())->filter(fn ($s) => trim((string) $s->email) !== '')->unique(fn ($s) => $s->title . '|' . $s->email)->values();
    // one line icon per desk, picked from its (English) name: the dashboard's desk images mix black-on-white and
    // white-on-transparent files, which can't share one style
    $nxDeskIcon = function ($desk) {
        $n = strtolower((string) $desk->getTranslation('title', 'en', true));
        $d = [
            'support|technical' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M20 19c0 1.6-1.6 2.5-4 2.5h-2.5"/>',
            'customer|service' => '<path d="M4 5h16v11H8l-4 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
            'accredit' => '<circle cx="12" cy="9" r="6"/><path d="M8.5 14l-1.5 7 5-3 5 3-1.5-7"/>',
            'sales|market' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5h6v2M3 12h18"/>',
            'test|exam' => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M9 15l2 2 4-4"/>',
        ];
        foreach ($d as $re => $path) {
            if (preg_match('/' . $re . '/', $n)) return $path;
        }
        return '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>';
    };
    $nxFormL = [
        'required' => $t('Please fill in this field.', 'يرجى تعبئة هذا الحقل.'),
        'choose' => $t('Please choose a department.', 'يرجى اختيار القسم.'),
        'email' => $t('Enter a valid email address.', 'اكتب بريدًا إلكترونيًا صحيحًا.'),
        'phone' => $t('Enter a phone number of up to 15 characters.', 'اكتب رقم هاتف لا يزيد على 15 خانة.'),
        'check' => $t('Please check this field.', 'يرجى مراجعة هذا الحقل.'),
        'fix' => $t('Please check the highlighted fields.', 'يرجى مراجعة الحقول المحددة.'),
        'sending' => $t('Sending your message…', 'جارٍ إرسال رسالتك…'),
        'error' => $t('We could not send your message. Please try again.', 'تعذّر إرسال رسالتك. يرجى المحاولة مرة أخرى.'),
    ];
@endphp
<section class="nx nx-sec nx-dark nx-reach" id="contact-section" style="--nx-bg:#0e0f12">
    <div class="container">
        <div class="nx-reach__grid">
            <div class="nx-reach__intro">
                @include('user.home.home._head', ['n' => ++$nxSec->n, 'dark' => true, 'title' => $t("Let's chat", 'لنتحدث'),
                    'intro' => $t('Reach out to us for any inquiries or support. Our team is here to assist you with all your needs.', 'تواصل معنا لأي استفسار أو دعم، ففريقنا هنا لمساعدتك في كل ما تحتاجه.')])
                @if ($nxDesks->count())
                    <ul class="nx-desks" data-nx-group aria-label="{{ $t('Service desks', 'أقسام الخدمة') }}">
                        @foreach ($nxDesks as $desk)
                            <li data-nx-item>
                                <span class="nx-desks__ic">{!! $nxIcon($nxDeskIcon($desk)) !!}</span>
                                <span class="nx-desks__txt"><b>{{ $desk->title }}</b><a href="mailto:{{ $desk->email }}" dir="ltr">{{ $desk->email }}</a></span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if (empty($nxOnContactPage))
                    <a class="nx-reach__more" href="{{ route('contact-us') }}">{{ $t('See all our offices on the map', 'شاهد كل مكاتبنا على الخريطة') }} {!! $nxArrow !!}</a>
                @endif
            </div>

            <div class="nx-reach__card" data-nx-reveal>
                <form class="nx-form" action="{{ route('contacts.store') }}" method="post" novalidate data-nx-form data-labels="{{ json_encode($nxFormL, JSON_UNESCAPED_UNICODE) }}">
                    @csrf
                    <div class="nx-form__grid">
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Department', 'القسم') }} <i aria-hidden="true">*</i></span>
                            <select name="department" required aria-describedby="nx-err-department">
                                <option value="" selected disabled>{{ $t('Choose a department', 'اختر القسم') }}</option>
                                @foreach ($nxDepartments as $nxValue => $nxLabel)
                                    <option value="{{ $nxValue }}">{{ $nxLabel }}</option>
                                @endforeach
                            </select>
                            <small class="nx-field__err" id="nx-err-department" data-nx-err="department"></small>
                        </label>
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Name', 'الاسم') }} <i aria-hidden="true">*</i></span>
                            <input type="text" name="name" required maxlength="255" autocomplete="name" placeholder="{{ $t('Your full name', 'اسمك الكامل') }}" aria-describedby="nx-err-name">
                            <small class="nx-field__err" id="nx-err-name" data-nx-err="name"></small>
                        </label>
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Email', 'البريد الإلكتروني') }} <i aria-hidden="true">*</i></span>
                            <input type="email" name="email" required maxlength="255" autocomplete="email" dir="ltr" placeholder="name@example.com" aria-describedby="nx-err-email">
                            <small class="nx-field__err" id="nx-err-email" data-nx-err="email"></small>
                        </label>
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Phone', 'رقم الهاتف') }} <i aria-hidden="true">*</i></span>
                            <input type="tel" name="phone" required maxlength="15" autocomplete="tel" dir="ltr" placeholder="+20 100 000 0000" aria-describedby="nx-err-phone">
                            <small class="nx-field__err" id="nx-err-phone" data-nx-err="phone"></small>
                        </label>
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Subject', 'الموضوع') }} <i aria-hidden="true">*</i></span>
                            <input type="text" name="subject" required maxlength="255" placeholder="{{ $t('What is it about?', 'عمّ تريد أن تسأل؟') }}" aria-describedby="nx-err-subject">
                            <small class="nx-field__err" id="nx-err-subject" data-nx-err="subject"></small>
                        </label>
                        <label class="nx-field">
                            <span class="nx-field__l">{{ $t('Reference', 'المرجع') }} <em>{{ $t('optional', 'اختياري') }}</em></span>
                            <input type="text" name="reference" maxlength="255" placeholder="{{ $t('Order, certificate or exam number', 'رقم الطلب أو الشهادة أو الاختبار') }}" aria-describedby="nx-err-reference">
                            <small class="nx-field__err" id="nx-err-reference" data-nx-err="reference"></small>
                        </label>
                        <label class="nx-field nx-field--wide">
                            <span class="nx-field__l">{{ $t('Message', 'الرسالة') }} <i aria-hidden="true">*</i></span>
                            <textarea name="message" required maxlength="2000" rows="5" placeholder="{{ $t('How can we help?', 'كيف يمكننا مساعدتك؟') }}" aria-describedby="nx-err-message"></textarea>
                            <small class="nx-field__err" id="nx-err-message" data-nx-err="message"></small>
                        </label>
                    </div>
                    <div class="nx-form__foot">
                        <button type="submit" class="nx-btn nx-btn--primary"><span>{{ $t('Send message', 'إرسال الرسالة') }}</span>{!! $nxArrow !!}</button>
                        <p class="nx-form__status" data-nx-form-status role="status" aria-live="polite"></p>
                    </div>
                </form>
                <div class="nx-form__done" data-nx-form-done tabindex="-1" hidden>
                    {!! $nxIcon($nxIcons['check']) !!}
                    <h3>{{ $t('Thank you!', 'شكرًا لك!') }}</h3>
                    <p>{{ $t('Your message has been sent. Our team will get back to you soon.', 'تم إرسال رسالتك، وسيتواصل معك فريقنا قريبًا.') }}</p>
                    <button type="button" class="nx-btn nx-btn--primary" data-nx-form-again><span>{{ $t('Send another message', 'إرسال رسالة أخرى') }}</span>{!! $nxArrow !!}</button>
                </div>
            </div>
        </div>
    </div>
</section>
