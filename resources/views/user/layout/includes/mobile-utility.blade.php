{{--
 | The header's top-bar links (Contact us, E-wallet, Store, Language, Media Center) inside the hamburger menu.
 | Included at the end of the menu in user.layout.master, user.layout.blogs.master and user.layout.index_master.
 | public/content/css/responsive.css shows this block and hides the header's .small_photes_div wherever the
 | hamburger menu is used (<= 1200px); on wider screens the header shows the links and this block is hidden.
 | The language links don't use .dropdown-item: the layouts' handleLanguage() script binds to that class.
--}}
@php
    $muAr = app()->getLocale() === 'ar';
    $muT = fn ($en, $ar) => $muAr ? $ar : $en;
@endphp
<div class="mobile_utility">
    <a href="{{ route('contact-us') }}" class="mobile_utility__link">
        <img src="{{ asset('content/images/small_icon/headphon_icon.svg') }}" alt="" />
        <span>{{ $muT('Contact us', 'اتصل بنا') }}</span>
    </a>
    <a href="{{ route('web.home') }}#events-section" class="mobile_utility__link">
        <img src="{{ asset('content/images/small_icon/calendar_icon.svg') }}" alt="" />
        <span>{{ $muT('Events', 'الفعاليات') }}</span>
    </a>
    <a href="#" class="mobile_utility__link">
        <img src="{{ asset('content/images/small_icon/wallet_icon.svg') }}" alt="" />
        <span>{{ $muT('E-wallet', 'المحفظة الإلكترونية') }}</span>
    </a>
    <a href="{{ route('web.store') }}" class="mobile_utility__link">
        <img src="{{ asset('content/images/small_icon/wallet_icon.svg') }}" alt="" />
        <span>{{ $muT('Store', 'المتجر') }}</span>
    </a>
    <a href="{{ route('blogs.index') }}" class="mobile_utility__link" target="_blank" rel="noopener">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="#000" width="22" height="22" aria-hidden="true">
            <path d="M180.5 74.3C80.8 74.3 0 155.6 0 256S80.8 437.7 180.5 437.7 361 356.4 361 256 280.2 74.3 180.5 74.3zm288.3 10.6c-49.8 0-90.2 76.6-90.2 171.1s40.4 171.1 90.3 171.1 90.3-76.6 90.3-171.1H559C559 161.5 518.6 84.9 468.8 84.9zm139.5 17.8c-17.5 0-31.7 68.6-31.7 153.3s14.2 153.3 31.7 153.3S640 340.6 640 256C640 171.4 625.8 102.7 608.3 102.7z" />
        </svg>
        <span>{{ $muT('Media Center', 'المركز الإعلامي') }}</span>
    </a>
    <div class="mobile_utility__lang">
        <span class="mobile_utility__link">
            <img src="{{ asset('content/images/small_icon/lang_icon.svg') }}" alt="" />
            <span>{{ $muT('Language', 'اللغة') }}</span>
        </span>
        <div class="mobile_utility__langs">
            @foreach (App\Models\TranslationKey::get() as $lang)
                <a href="{{ LaravelLocalization::getLocalizedURL($lang->key) }}"
                    class="mobile_utility__langlink{{ app()->getLocale() === $lang->key ? ' is-active' : '' }}"
                    hreflang="{{ $lang->key }}"
                    @if (app()->getLocale() === $lang->key) aria-current="true" @endif>{{ $lang->name }}</a>
            @endforeach
        </div>
    </div>
</div>
