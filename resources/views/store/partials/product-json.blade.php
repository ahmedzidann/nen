@php
    /* The data-nxs-product value (HTML-escaped JSON) that nx-store.js reads for the cart and the quick view.
       Both names are kept so a cart filled on /en shows Arabic names on /ar. Param: $p (Product), $cat (optional). */
    $nxsJ = [
        'id' => (string) $p->id,
        'name' => (string) $p->name,
        'names' => ['en' => (string) $p->getTranslation('name', 'en'), 'ar' => (string) $p->getTranslation('name', 'ar')],
        'price' => (float) $p->price,
        'image' => $p->main_image ? asset('storage/' . $p->main_image) : null,
        'images' => collect([$p->main_image])->merge($p->images->pluck('image'))->filter()->unique()->map(fn ($i) => asset('storage/' . $i))->values(),
        'desc' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $p->description), ENT_QUOTES, 'UTF-8'))), 420),
        'cat' => (string) ($cat ?? optional($p->category)->title),
        'url' => route('products.show', $p->id),
    ];
@endphp
{{ json_encode($nxsJ, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}