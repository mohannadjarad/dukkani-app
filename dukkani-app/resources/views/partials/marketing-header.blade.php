@php
    // Mirrors the landing page header so the legal pages feel like one site.
    $signupOpen = (bool) config('app.self_serve') && ! config('app.demo_mode');
@endphp

<header class="mk-nav" id="mk-nav">
    <style>
        /* Scoped to .mk-nav so it can sit on the Tailwind-based marketing
           pages without colliding with the app's component classes. */
        .mk-nav {
            --mk-bg: rgba(248, 243, 234, .9);
            --mk-surface: var(--color-surface);
            --mk-text: var(--color-ink);
            --mk-soft: var(--color-ink-soft);
            --mk-muted: var(--color-muted);
            --mk-line: var(--color-line);
            --mk-accent: #c2410c;
            --mk-accent-solid: #c2410c;
            --mk-accent-solid-hover: #9a3412;

            position: sticky;
            top: 0;
            z-index: 40;
            background: var(--mk-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid transparent;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        html.dark .mk-nav {
            --mk-bg: rgba(20, 17, 14, .9);
            --mk-accent: #e8a080;
            --mk-accent-solid: #b25c38;
            --mk-accent-solid-hover: #9d4f2f;
        }

        .mk-nav.is-scrolled {
            border-bottom-color: var(--mk-line);
            box-shadow: 0 8px 24px -24px rgba(90, 60, 30, .5);
        }

        .mk-nav__inner {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 28px;
            min-height: 70px;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 28px;
        }

        .mk-nav__brand { display: flex; align-items: center; gap: 11px; }
        .mk-nav__mark { width: 36px; height: 36px; border-radius: 11px; display: block; }
        .mk-nav__brandtext { display: flex; flex-direction: column; line-height: 1.1; }
        .mk-nav__brandtext b { font-size: 17px; font-weight: 800; color: var(--mk-text); }
        .mk-nav__brandtext small {
            font-family: var(--font-sans);
            font-size: 8px;
            letter-spacing: .18em;
            color: var(--mk-muted);
            font-weight: 600;
            margin-top: 3px;
        }

        .mk-nav__links { display: flex; align-items: center; justify-content: center; gap: 24px; }
        .mk-nav__links a { font-size: 15px; font-weight: 500; color: var(--mk-soft); transition: color .18s; }
        .mk-nav__links a:hover { color: var(--mk-accent); }

        .mk-nav__actions { display: flex; align-items: center; gap: 10px; }
        .mk-nav__login { font-size: 12.5px; font-weight: 700; color: var(--mk-soft); padding: 8px 6px; }
        .mk-nav__login:hover { color: var(--mk-accent); }

        .mk-nav__theme {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--mk-line);
            background: var(--mk-surface);
            color: var(--mk-text);
            cursor: pointer;
            transition: border-color .18s ease, color .18s ease;
        }
        .mk-nav__theme:hover { border-color: var(--mk-accent); color: var(--mk-accent); }

        .mk-nav__cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 8px 18px;
            border-radius: 999px;
            background: var(--mk-accent-solid);
            color: #fff7ee;
            font-weight: 700;
            font-size: 13px;
            line-height: 1.2;
            white-space: nowrap;
            box-shadow: 0 10px 24px -14px rgba(194, 65, 12, .7);
            transition: background .18s ease, transform .18s ease;
        }
        .mk-nav__cta:hover { background: var(--mk-accent-solid-hover); transform: translateY(-1px); }

        @media (max-width: 900px) {
            .mk-nav__inner { grid-template-columns: 1fr auto; }
            .mk-nav__links { display: none; }
        }

        @media (max-width: 640px) {
            .mk-nav__inner { min-height: 62px; padding: 0 18px; gap: 10px; }
            .mk-nav__brandtext b { font-size: 15px; }
            .mk-nav__cta { padding: 7px 13px; font-size: 11.5px; }
            .mk-nav__theme { width: 34px; height: 34px; }
        }
    </style>

    <div class="mk-nav__inner">
        <a class="mk-nav__brand" href="{{ route('home') }}" aria-label="{{ $brandName }} — الصفحة الرئيسية">
            <img class="mk-nav__mark" src="{{ asset('brand/dukkani-mark.svg') }}" alt="">
            <span class="mk-nav__brandtext">
                <b>{{ $brandName }}</b>
                <small>{{ $brandLatin }}</small>
            </span>
        </a>

        <nav class="mk-nav__links" aria-label="التنقل الرئيسي">
            <a href="{{ route('home') }}#problem">المشكلة</a>
            <a href="{{ route('home') }}#how">كيف يعمل</a>
            <a href="{{ route('home') }}#features">المزايا</a>
            <a href="{{ route('home') }}#pricing">الأسعار</a>
            <a href="{{ route('home') }}#faq">الأسئلة</a>
        </nav>

        <div class="mk-nav__actions">
            <x-theme-toggle class="mk-nav__theme" />
            <a class="mk-nav__login" href="{{ route('login') }}">دخول</a>
            @if ($signupOpen)
                <a class="mk-nav__cta" href="{{ route('register') }}">إنشاء متجر مجاني</a>
            @endif
        </div>
    </div>
</header>

<script>
    (function () {
        var nav = document.getElementById('mk-nav');
        if (!nav) return;
        var onScroll = function () { nav.classList.toggle('is-scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();
</script>