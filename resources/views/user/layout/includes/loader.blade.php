{{--
 | Page loader, included right after <body> in user.layout.master, user.layout.blogs.master and user.layout.index_master.
 | A dark curtain with the NEN logo and the site's title dashes; a red line fills along its bottom edge while the page
 | loads, then the curtain lifts (a fade with reduced motion). Styles and script are inline so it shows before the
 | stylesheets arrive. It leaves on window load (shown for at least 0.6s so it never just flickers), or after 5s at
 | the latest. It does not use .loader-wrapper, so scripts.js's old loader code leaves it alone.
--}}
<style>
    .nx-loader { position: fixed; inset: 0; z-index: 2147483000; display: grid; place-items: center; overflow: hidden; color: #fff;
        background: radial-gradient(ellipse 60% 80% at 0% 100%, rgba(153,0,0,.5), transparent 70%), radial-gradient(ellipse 45% 55% at 100% 0%, rgba(255,255,255,.06), transparent 70%), #0e0f12;
        transition: transform .95s cubic-bezier(.76,0,.24,1), opacity .35s ease; will-change: transform; }
    [dir="rtl"] .nx-loader { background: radial-gradient(ellipse 60% 80% at 100% 100%, rgba(153,0,0,.5), transparent 70%), radial-gradient(ellipse 45% 55% at 0% 0%, rgba(255,255,255,.06), transparent 70%), #0e0f12; }
    .nx-loader__in { display: grid; justify-items: center; gap: 24px; animation: nx-ld-in .8s cubic-bezier(.22,1,.36,1) both;
        transition: opacity .45s ease, transform .95s cubic-bezier(.76,0,.24,1); }
    .nx-loader__logo { display: block; width: 136px; height: auto; filter: brightness(0) invert(1); }
    .nx-loader__dash { display: flex; gap: 6px; }
    [dir="rtl"] .nx-loader__dash { flex-direction: row-reverse; }
    .nx-loader__dash i { display: block; height: 5px; border-radius: 5px; background: rgba(255,255,255,.2); animation: nx-ld-dash 1.35s ease-in-out infinite; }
    .nx-loader__dash i:nth-child(1) { width: 46px; }
    .nx-loader__dash i:nth-child(2) { width: 18px; animation-delay: .16s; }
    .nx-loader__dash i:nth-child(3) { width: 10px; animation-delay: .32s; }
    .nx-loader__bar { position: absolute; inset-inline: 0; bottom: 0; height: 3px; background: rgba(255,255,255,.08); }
    .nx-loader__bar i { display: block; height: 100%; background: linear-gradient(90deg, #990000, #e3173e); transform: scaleX(0); transform-origin: left center;
        animation: nx-ld-bar 3.2s cubic-bezier(.1,.6,.2,1) .15s forwards; }
    [dir="rtl"] .nx-loader__bar i { background: linear-gradient(270deg, #990000, #e3173e); transform-origin: right center; }
    .nx-loader.is-done .nx-loader__bar i { animation: none; transform: scaleX(1); transition: transform .3s ease-out; }
    .nx-loader.is-out { transform: translateY(-100%); pointer-events: none; }
    .nx-loader.is-out .nx-loader__in { opacity: 0; transform: translateY(-48px); }
    @keyframes nx-ld-in { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes nx-ld-dash { 0%, 100% { background: rgba(255,255,255,.2); } 35%, 55% { background: #e3173e; } }
    @keyframes nx-ld-bar { to { transform: scaleX(.88); } }
    @media (prefers-reduced-motion: reduce) {
        .nx-loader__in, .nx-loader__dash i, .nx-loader__bar i { animation: none; }
        .nx-loader__bar { display: none; }
        .nx-loader.is-out { transform: none; opacity: 0; }
        .nx-loader.is-out .nx-loader__in { transform: none; }
    }
</style>
<noscript><style>.nx-loader { display: none !important; }</style></noscript>
<div class="nx-loader" id="nx-loader" role="status" aria-label="{{ app()->getLocale() === 'ar' ? 'جارٍ تحميل الصفحة' : 'Loading the page' }}">
    <div class="nx-loader__in">
        <img class="nx-loader__logo" src="{{ asset('content/images/logo.svg') }}" alt="" width="121" height="56">
        <span class="nx-loader__dash" aria-hidden="true"><i></i><i></i><i></i></span>
    </div>
    <span class="nx-loader__bar" aria-hidden="true"><i></i></span>
</div>
<script>
    (function () {
        var el = document.getElementById('nx-loader');
        if (!el) return;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var t0 = Date.now(), started = false;
        function lift() {
            el.classList.add('is-done');
            setTimeout(function () { el.classList.add('is-out'); }, reduce ? 0 : 300);
            setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, reduce ? 400 : 1350);
        }
        function finish() {
            if (started) return;
            started = true;
            setTimeout(lift, Math.max(0, 600 - (Date.now() - t0)));
        }
        if (document.readyState === 'complete') finish(); else window.addEventListener('load', finish);
        setTimeout(finish, 5000);
        window.addEventListener('pageshow', function (e) { if (e.persisted) finish(); });
    })();
</script>
