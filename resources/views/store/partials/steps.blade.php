{{-- Checkout steps: Cart → Your details → Confirmation. Param: $step (1-3). --}}
@php
    $nxsSteps = [[$t('Cart', 'السلة'), route('web.store.cart')], [$t('Your details', 'بياناتك'), route('web.store.address')], [$t('Confirmation', 'التأكيد'), null]];
@endphp
<ol class="nxs-steps" data-nxs-steps>
    @foreach ($nxsSteps as $i => [$label, $url])
        <li class="{{ $i + 1 < $step ? 'is-done' : '' }}{{ $i + 1 === $step ? 'is-active' : '' }}" @if ($i + 1 === $step) aria-current="step" @endif data-nxs-step-n="{{ $i + 1 }}">
            @if ($url && $i + 1 < $step)<a href="{{ $url }}">@endif
                <span class="nxs-steps__n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="nxs-steps__label">{{ $label }}</span>
            @if ($url && $i + 1 < $step)</a>@endif
        </li>
    @endforeach
</ol>
