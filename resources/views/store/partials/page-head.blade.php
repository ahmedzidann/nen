{{-- Inner store pages: dark band with the breadcrumb, a small label and the page title (the homepage hero's colours).
     Params: crumbs = [[label, url|null], ...], label (mono kicker), title, intro (optional), slim (no title). --}}
<section class="nx nxs-head{{ !empty($slim) ? ' nxs-head--slim' : '' }}" style="--nx-bg:#0e0f12">
    <div class="container">
        <nav class="nxs-crumbs" aria-label="{{ $t('Breadcrumb', 'مسار التنقل') }}">
            <ol>
                <li><a href="{{ route('web.store') }}">{{ $t('Store', 'المتجر') }}</a></li>
                @foreach ($crumbs ?? [] as [$nxsLabel, $nxsUrl])
                    <li>@if ($nxsUrl)<a href="{{ $nxsUrl }}">{{ $nxsLabel }}</a>@else<span aria-current="page">{{ $nxsLabel }}</span>@endif</li>
                @endforeach
            </ol>
        </nav>
        @if (empty($slim))
            @if (!empty($label))<p class="nx-mono nxs-head__label">{{ $label }}</p>@endif
            <h1 class="nxs-head__title">{{ $title }}</h1>
            @if (!empty($intro))<p class="nxs-head__intro">{{ $intro }}</p>@endif
        @endif
    </div>
</section>
