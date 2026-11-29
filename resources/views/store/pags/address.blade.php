{{--
 | Checkout (/address): the buyer's details + the order summary. nx-store.js sends the order to
 | route('web.store.place-order') (name, mobile, address, products[id, quantity]) with the CSRF token, keeps the
 | details in localStorage "userAddress" for next time, and shows the confirmation here.
--}}
@extends('store.layout')

@php
    $t = fn ($en, $ar) => app()->getLocale() === 'ar' ? $ar : $en;
@endphp

@section('store_title', $t('Checkout', 'إتمام الطلب'))

@section('store_hero')
    @include('store.partials.page-head', ['crumbs' => [[$t('Cart', 'السلة'), route('web.store.cart')], [$t('Checkout', 'إتمام الطلب'), null]], 'label' => $t('Step 02 / 03', 'الخطوة 02 / 03'),
        'title' => $t('Checkout', 'إتمام الطلب'), 'intro' => $t('Tell us who you are and where to reach you. NEN’s team will contact you to confirm your order.', 'أخبرنا باسمك وكيف نصل إليك. سيتواصل معك فريق نين لتأكيد طلبك.')])
@endsection

@section('store_content')
    <section class="nx nx-sec nxs-checkout-sec" style="--nx-bg:#f5f6f8">
        <div class="container">
            @include('store.partials.steps', ['step' => 2])
            <div class="nxs-checkout" data-nxs-checkout>
                <form class="nxs-panel nxs-form" data-nxs-checkout-form data-nxs-when="filled" novalidate>
                    <h2>{{ $t('Your details', 'بياناتك') }}</h2>
                    <div class="nxs-form__grid">
                        <label class="nxs-field">
                            <span>{{ $t('Full name', 'الاسم بالكامل') }} <i aria-hidden="true">*</i></span>
                            <input class="nxs-input" type="text" name="name" autocomplete="name" required maxlength="190">
                            <small class="nxs-field__err" data-nxs-err="name"></small>
                        </label>
                        <label class="nxs-field">
                            <span>{{ $t('Mobile number', 'رقم الجوال') }} <i aria-hidden="true">*</i></span>
                            <input class="nxs-input" type="tel" name="mobile" autocomplete="tel" inputmode="tel" dir="ltr" required maxlength="30" placeholder="+20 100 000 0000">
                            <small class="nxs-field__err" data-nxs-err="mobile"></small>
                        </label>
                        <label class="nxs-field">
                            <span>{{ $t('City', 'المدينة') }} <i aria-hidden="true">*</i></span>
                            <input class="nxs-input" type="text" name="city" autocomplete="address-level2" required maxlength="120">
                            <small class="nxs-field__err" data-nxs-err="city"></small>
                        </label>
                        <label class="nxs-field nxs-field--wide">
                            <span>{{ $t('Address', 'العنوان') }} <i aria-hidden="true">*</i></span>
                            <textarea class="nxs-input" name="address" rows="3" autocomplete="street-address" required maxlength="400" placeholder="{{ $t('Building, street, area', 'المبنى، الشارع، المنطقة') }}"></textarea>
                            <small class="nxs-field__err" data-nxs-err="address"></small>
                        </label>
                    </div>
                    <p class="nxs-form__error" role="alert" data-nxs-form-error hidden></p>
                </form>

                <aside class="nxs-panel nxs-summary" data-nxs-when="filled">
                    <h2>{{ $t('Order Summary', 'ملخص الطلب') }}</h2>
                    <div data-nxs-list="summary"></div>
                    <dl>
                        <div class="nxs-summary__total"><dt>{{ $t('Total', 'الإجمالي') }}</dt><dd dir="ltr" data-nxs-total>$0</dd></div>
                    </dl>
                    <p class="nxs-summary__note">{{ $t('Delivery and payment are arranged with you when NEN’s team confirms your order.', 'يُتَّفق معك على التوصيل والدفع عندما يؤكّد فريق نين طلبك.') }}</p>
                    <button type="button" class="nx-btn nx-btn--primary nxs-btn--block" data-nxs-place><span>{{ $t('Place order', 'إرسال الطلب') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></button>
                    <a class="nx-link nxs-summary__back" href="{{ route('web.store.cart') }}">{{ $t('Edit cart', 'تعديل السلة') }}</a>
                </aside>

                <div class="nxs-panel nxs-empty-wrap" data-nxs-when="empty" hidden></div>
            </div>

            <div class="nxs-panel nxs-done" data-nxs-done hidden tabindex="-1">
                <span class="nxs-done__ic"><svg class="nx-ic"><use href="#nxs-i-check"/></svg></span>
                <p class="nx-mono">{{ $t('Order received', 'تم استلام الطلب') }}</p>
                <h2 data-nxs-done-title></h2>
                <p data-nxs-done-text></p>
                <div class="nxs-done__acts">
                    <a class="nx-btn nx-btn--primary" href="{{ route('web.store') }}"><span>{{ $t('Back to the store', 'العودة إلى المتجر') }}</span><svg class="nx-ic nx-arrow"><use href="#nxs-i-arrow"/></svg></a>
                    <a class="nx-link" href="{{ route('contact-us') }}">{{ $t('Contact us', 'اتصل بنا') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
