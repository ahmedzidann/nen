{{-- Price in dollars (the dashboard's prices have no currency field); left-to-right in both languages. --}}
<span class="nxs-price{{ !empty($big) ? ' nxs-price--big' : '' }}" dir="ltr">${{ rtrim(rtrim(number_format((float) $price, 2), '0'), '.') }}</span>
