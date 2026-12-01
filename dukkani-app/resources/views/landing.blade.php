<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf3e9">
    @include('partials.theme-script')
    <title>Dukkani - دكّاني</title>
    <meta name="description" content="دكّاني متجر بسيط ولوحة طلبات لمشاريع المنزل. سجّل الطلبات، أكّدها، وذكّر عملاءك من رابط واحد. بدون عمولة على الطلبات.">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:locale" content="ar_JO">
    <meta property="og:title" content="دكّاني — طلبات منظّمة لمشاريع المنزل">
    <meta property="og:description" content="متجر بسيط ولوحة طلبات لمشاريع المنزل. بدون عمولة على الطلبات.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css'])

    <style>
        :root {
            --bg: var(--color-canvas);
            --bg-2: var(--color-surface);
            --surface: var(--color-elevated);
            --text: var(--color-ink);
            --soft: var(--color-ink-soft);
            --muted: var(--color-muted);
            --border: var(--color-line);

            --accent: #c2410c;
            --accent-solid: #c2410c;
            --accent-solid-hover: #9a3412;
            --accent-soft: #f8e7d8;
            --green: var(--color-sage);
            --green-soft: var(--color-sage-soft);
            --green-ink: #47623f;
            --nav-bg: rgba(248, 243, 234, .9);
            --strip-bg: rgba(246, 234, 217, .45);

            --radius: 20px;
            --radius-sm: 12px;
            --shadow: 0 1px 2px rgba(90, 60, 30, .04), 0 18px 42px -28px rgba(90, 60, 30, .38);
            --font-body: 'Tajawal', 'Segoe UI', system-ui, sans-serif;
            --font-latin: 'Tajawal', ui-sans-serif, system-ui, sans-serif;
            --container: 1120px;
        }

        html.dark {
            --accent: #e8a080;
            --accent-solid: #b25c38;
            --accent-solid-hover: #9d4f2f;
            --accent-soft: #3a241b;
            --green-ink: #b9cbb2;
            --nav-bg: rgba(20, 17, 14, .9);
            --strip-bg: rgba(29, 24, 20, .5);
            --shadow: 0 1px 2px rgba(0, 0, 0, .35), 0 18px 42px -28px rgba(0, 0, 0, .7);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.8;
            -webkit-font-smoothing: antialiased;
            /* `clip` contains stray overflow without creating a scroll
               container, so the sticky header keeps working. */
            overflow-x: clip;
        }

        img { display: block; max-width: 100%; }
        svg { max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; }
        ::selection { background: var(--accent-solid); color: #fff7ee; }

        .skip-link {
            position: absolute; top: -100px; right: 16px; z-index: 100;
            background: var(--text); color: var(--bg); padding: 10px 16px; border-radius: 999px;
        }
        .skip-link:focus { top: 12px; }

        .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 0 28px; }

        .icon { width: 24px; height: 24px; flex: none; }
        .icon-sm { width: 18px; height: 18px; }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 46px; padding: 10px 22px; border-radius: 999px;
            border: 1px solid transparent; cursor: pointer;
            font-weight: 700; font-size: 14.5px; line-height: 1.2;
            transition: transform .18s ease, background .18s ease, border-color .18s ease, box-shadow .18s ease;
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }

        .btn-primary { background: var(--accent-solid); color: #fff7ee; box-shadow: 0 10px 24px -14px rgba(194, 65, 12, .7); }
        .btn-primary:hover { background: var(--accent-solid-hover); }

        .btn-dark { background: #2b2119; color: #fff7ee; }
        .btn-dark:hover { background: var(--accent-solid); }

        .btn-ghost { background: transparent; color: var(--text); border-color: var(--border); }
        .btn-ghost:hover { border-color: var(--accent); color: var(--accent); }

        .btn-block { width: 100%; }

        /* ---------- Announcement ---------- */
        .announcement {
            background: #2b2119; color: #f7e9d8;
            text-align: center; font-size: 12.5px; letter-spacing: .01em;
            padding: 8px 18px;
        }
        .announcement b { color: #ffd7b8; }

        /* ---------- Navigation ---------- */
        .nav {
            position: sticky; top: 0; z-index: 40;
            background: var(--nav-bg);
            backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid transparent;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .nav.scrolled { border-bottom-color: var(--border); box-shadow: 0 8px 24px -24px rgba(90, 60, 30, .5); }

        .nav-inner {
            min-height: 70px; display: grid; grid-template-columns: auto 1fr auto;
            align-items: center; gap: 28px;
        }

        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-mark { width: 36px; height: 36px; border-radius: 11px; display: block; }
        .brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-text b { font-size: 17px; font-weight: 800; }
        .brand-text small {
            font-family: var(--font-latin); font-size: 8px; letter-spacing: .18em;
            color: var(--muted); font-weight: 600; margin-top: 3px;
        }

        .nav-links { display: flex; align-items: center; justify-content: center; gap: 24px; }
        .nav-links a { font-size: 15px; font-weight: 500; color: var(--soft); transition: color .18s; }
        .nav-links a:hover { color: var(--accent); }

        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .nav-cta { min-height: 40px; padding: 8px 18px; font-size: 13px; }
        .nav-login { font-size: 12.5px; font-weight: 700; color: var(--soft); padding: 8px 6px; }
        .nav-login:hover { color: var(--accent); }

        .nav-theme {
            width: 38px; height: 38px; border-radius: 999px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid var(--border); background: var(--bg-2); color: var(--text);
            cursor: pointer; transition: border-color .18s ease, color .18s ease;
        }
        .nav-theme:hover { border-color: var(--accent); color: var(--accent); }

        /* ---------- Hero ---------- */
        .hero { position: relative; padding: 58px 0 36px; overflow: hidden; }
        .hero::before {
            content: ""; position: absolute; z-index: -1;
            width: 520px; height: 520px; border-radius: 50%;
            background: radial-gradient(circle, rgba(194, 65, 12, .10), rgba(194, 65, 12, 0) 68%);
            top: -180px; left: -160px;
        }
        .hero::after {
            content: ""; position: absolute; z-index: -1;
            width: 460px; height: 460px; border-radius: 50%;
            background: radial-gradient(circle, rgba(95, 122, 91, .12), rgba(95, 122, 91, 0) 70%);
            bottom: -200px; right: -140px;
        }

        .hero-grid { display: grid; grid-template-columns: 1.08fr .92fr; gap: 52px; align-items: center; }

        .pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--bg-2); border: 1px solid var(--border);
            color: var(--soft); border-radius: 999px;
            padding: 6px 13px; font-size: 11.5px; font-weight: 700;
        }
        .pill i { width: 6px; height: 6px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 4px rgba(95, 122, 91, .12); }

        .hero h1 {
            margin-top: 20px;
            font-size: clamp(2.5rem, 5.4vw, 4.1rem);
            font-weight: 800; line-height: 1.22; letter-spacing: -.015em;
        }
        .hero h1 em {
            font-style: normal; color: var(--accent);
            background: linear-gradient(transparent 68%, rgba(194, 65, 12, .16) 68%);
            padding: 0 2px;
        }

        .lede { margin-top: 18px; max-width: 52ch; font-size: 16.5px; line-height: 1.85; color: var(--muted); }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .hero-actions .btn-primary { min-height: 52px; padding-inline: 28px; font-size: 15.5px; }

        .micro { margin-top: 14px; font-size: 12px; color: var(--muted); }

        .hero-stats {
            display: flex; gap: 0; margin-top: 34px;
            border-top: 1px solid var(--border); padding-top: 20px;
            max-width: 480px;
        }
        .hero-stats div { padding-inline: 20px; border-inline-start: 1px solid var(--border); }
        .hero-stats div:first-child { padding-inline-start: 0; border-inline-start: 0; }
        .hero-stats b {
            display: block; font-size: 22px; line-height: 1.2; color: var(--text);
            font-family: var(--font-latin); font-weight: 600; direction: ltr; text-align: right;
        }
        .hero-stats span { font-size: 11.5px; color: var(--muted); }

        /* ---------- Phone mockup ---------- */
        .hero-visual {
            position: relative; display: flex; justify-content: center; align-items: center;
            min-height: 600px;
        }

        .phone {
            width: 300px; height: 590px;
            background: #2b2119; border-radius: 44px;
            padding: 10px; position: relative;
            box-shadow: 0 40px 80px -40px rgba(43, 33, 25, .55), 0 0 0 1px rgba(43, 33, 25, .08);
            transform: rotate(-1.5deg);
        }
        .phone::before {
            content: ""; position: absolute; inset: -6px;
            border-radius: 50px; border: 1px solid rgba(43, 33, 25, .12);
        }
        .phone-notch {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            width: 92px; height: 22px; border-radius: 999px;
            background: #2b2119; z-index: 3;
        }
        .phone-screen { height: 100%; border-radius: 35px; overflow: hidden; background: var(--surface); position: relative; }

        .shop-cover {
            height: 120px; position: relative;
            background:
                radial-gradient(circle at 22% 28%, rgba(255, 247, 238, .38), transparent 26%),
                linear-gradient(135deg, #e9b38a 0%, #c2410c 78%);
        }
        .shop-cover::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255, 247, 238, .22) 1px, transparent 1px);
            background-size: 14px 14px; opacity: .5;
        }
        .shop-avatar {
            position: absolute; bottom: -26px; right: 20px; z-index: 2;
            width: 62px; height: 62px; border-radius: 50%;
            background: var(--surface); color: var(--accent);
            border: 4px solid var(--surface);
            display: grid; place-items: center; overflow: hidden;
            font-size: 25px; font-weight: 800;
            box-shadow: 0 8px 18px -10px rgba(43, 33, 25, .4);
        }
        .shop-avatar img { width: 100%; height: 100%; }

        .shop-info { padding: 32px 18px 8px; }
        .shop-info h3 { font-size: 18px; font-weight: 800; line-height: 1.3; }
        .shop-info p { font-size: 10.5px; color: var(--muted); margin-top: 2px; }
        .shop-badge {
            display: inline-flex; align-items: center; gap: 4px;
            background: var(--green-soft); color: var(--green-ink);
            border-radius: 999px; padding: 3px 8px;
            font-size: 9px; font-weight: 700; margin-top: 7px;
        }
        .shop-badge::before { content: "✓"; font-size: 8px; }

        .mini-products { padding: 6px 14px 0; display: grid; gap: 7px; }
        .mini-product {
            display: flex; align-items: center; gap: 9px;
            background: var(--bg-2); border: 1px solid var(--border);
            border-radius: 12px; padding: 6px;
        }
        .mini-img {
            width: 38px; height: 38px; border-radius: 8px; flex: none;
            display: grid; place-items: center; color: rgba(255, 255, 255, .9);
        }
        .mini-img .icon { width: 22px; height: 22px; }
        .mini-img.pink { background: linear-gradient(135deg, #e9b7ad, #c76b5a); }
        .mini-img.green { background: linear-gradient(135deg, #c8d6b8, #7d9a6a); }
        .mini-img.caramel { background: linear-gradient(135deg, #e8c8a0, #b97b45); }
        .mini-img.amber { background: linear-gradient(135deg, #f0d9a8, #c99a45); }
        .mini-meta { flex: 1; min-width: 0; }
        .mini-meta b { display: block; font-size: 11px; font-weight: 700; line-height: 1.35; }
        .mini-meta span { font-size: 9.5px; color: var(--muted); }
        .mini-price { font-size: 10.5px; font-weight: 800; color: var(--accent); white-space: nowrap; }

        .mini-btn {
            display: block; width: calc(100% - 28px); margin: 10px 14px 0;
            background: var(--accent-solid); color: #fff7ee;
            border: 0; border-radius: 11px; padding: 11px;
            font-size: 12px; font-weight: 800; cursor: pointer;
            text-align: center;
            box-shadow: 0 8px 16px -10px rgba(194, 65, 12, .8);
        }

        .float-card {
            position: absolute; left: -44px; bottom: 86px;
            width: 248px; background: var(--surface);
            border: 1px solid var(--border); border-radius: 16px;
            padding: 13px 14px; display: flex; gap: 10px; align-items: flex-start;
            box-shadow: 0 24px 50px -26px rgba(43, 33, 25, .45);
            animation: floaty 6s ease-in-out infinite;
        }
        .float-dot {
            width: 34px; height: 34px; border-radius: 10px; flex: none;
            background: var(--green-soft); color: var(--green-ink);
            display: grid; place-items: center;
        }
        .float-dot .icon { width: 18px; height: 18px; }
        .float-card b { display: block; font-size: 11.5px; line-height: 1.4; }
        .float-card p { font-size: 9.5px; color: var(--muted); margin-top: 2px; line-height: 1.5; }

        .float-badge {
            position: absolute; right: -18px; top: 88px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 999px; padding: 7px 12px;
            display: flex; align-items: center; gap: 6px;
            font-size: 10.5px; font-weight: 700; color: var(--green-ink);
            box-shadow: 0 14px 30px -20px rgba(43, 33, 25, .5);
            animation: floaty 7s ease-in-out infinite reverse;
        }
        .float-badge .icon { width: 14px; height: 14px; }

        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        /* ---------- Trust strip ---------- */
        .strip { border-block: 1px solid var(--border); background: var(--strip-bg); margin-top: 26px; }
        .strip-inner {
            display: flex; flex-wrap: wrap; justify-content: center;
            gap: 10px 34px; padding-block: 13px;
            font-size: 11.5px; color: var(--muted); font-weight: 500;
        }
        .strip-inner span { display: inline-flex; align-items: center; gap: 6px; }
        .strip-inner span::before { content: "✓"; color: var(--green); font-weight: 800; }

        /* ---------- Sections ---------- */
        .section { padding: 78px 0; }
        .section-alt { background: var(--bg-2); border-block: 1px solid var(--border); }

        .section-head { max-width: 680px; margin-bottom: 38px; }
        .section-head.center { margin-inline: auto; text-align: center; }

        .kicker {
            display: inline-block; margin-bottom: 12px;
            font-family: var(--font-body); font-size: 13px; font-weight: 700;
            letter-spacing: .02em; color: var(--accent);
        }
        .section-head h2 {
            font-size: clamp(1.8rem, 3.2vw, 2.55rem);
            font-weight: 800; line-height: 1.3; letter-spacing: -.01em;
        }
        .section-head p { margin-top: 12px; color: var(--muted); font-size: 15.5px; max-width: 58ch; }

        /* ---------- Problem cards ---------- */
        .cards-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 26px 24px;
            box-shadow: var(--shadow);
            transition: transform .2s ease, border-color .2s ease;
        }
        .card:hover { transform: translateY(-3px); border-color: var(--accent); }
        .card-icon {
            width: 46px; height: 46px; border-radius: 14px;
            background: var(--accent-soft); color: var(--accent);
            display: grid; place-items: center; margin-bottom: 18px;
        }
        .card h3 { font-size: 17px; font-weight: 800; margin-bottom: 6px; }
        .card p { font-size: 13.5px; color: var(--muted); line-height: 1.85; }

        /* ---------- Steps ---------- */
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .step {
            position: relative; padding: 26px 24px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .step-num {
            font-family: var(--font-latin); font-size: 11px; font-weight: 600;
            color: var(--accent); letter-spacing: .12em;
        }
        .step h3 { font-size: 17px; font-weight: 800; margin: 10px 0 6px; }
        .step p { font-size: 13.5px; color: var(--muted); line-height: 1.85; }
        .step::after { content: ""; position: absolute; top: 42px; left: -10px; width: 20px; height: 1px; background: var(--border); }
        .step:last-child::after { display: none; }

        /* ---------- Features ---------- */
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .feature {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 24px;
            transition: transform .2s ease, border-color .2s ease;
        }
        .feature:hover { transform: translateY(-3px); border-color: var(--accent); }
        .feature-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: var(--green-soft); color: var(--green-ink);
            display: grid; place-items: center; margin-bottom: 15px;
        }
        .feature h3 { font-size: 15.5px; font-weight: 800; margin-bottom: 5px; }
        .feature p { font-size: 13px; color: var(--muted); line-height: 1.8; }

        /* ---------- Preview / board ---------- */
        .preview-grid { display: grid; grid-template-columns: .92fr 1.08fr; gap: 52px; align-items: center; }
        .preview-copy h2 { font-size: clamp(1.8rem, 3.2vw, 2.45rem); font-weight: 800; line-height: 1.3; margin-bottom: 12px; }
        .preview-copy > p { color: var(--muted); font-size: 15.5px; max-width: 50ch; }

        .checklist { list-style: none; display: grid; gap: 10px; margin: 22px 0 26px; }
        .checklist li { display: flex; align-items: flex-start; gap: 10px; font-size: 13.5px; color: var(--soft); line-height: 1.7; }
        .checklist .icon { width: 17px; height: 17px; color: var(--green); margin-top: 4px; }

        .board {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px;
            box-shadow: 0 34px 70px -42px rgba(43, 33, 25, .5);
            transform: rotate(.7deg);
        }
        .board-head {
            display: flex; align-items: center; justify-content: space-between;
            padding-bottom: 13px; border-bottom: 1px solid var(--border); margin-bottom: 14px;
        }
        .board-title { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 800; }
        .board-title .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--green); }
        .board-count { font-size: 10px; color: var(--green-ink); background: var(--green-soft); border-radius: 999px; padding: 3px 9px; font-weight: 700; }
        .board-cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; }
        .board-col { background: var(--bg); border-radius: 12px; padding: 9px; min-height: 210px; }
        .col-title {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 9.5px; font-weight: 800; color: var(--muted); padding: 1px 2px 7px;
        }
        .col-title span { font-family: var(--font-latin); font-size: 9px; }
        .order-chip {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 9px; padding: 8px; margin-bottom: 7px;
            box-shadow: 0 1px 1px rgba(90, 60, 30, .03);
        }
        .order-chip b { display: block; font-size: 10px; line-height: 1.4; }
        .order-chip span { display: block; font-size: 8.5px; color: var(--muted); margin-top: 2px; }
        .order-chip .tag { display: inline-block; margin-top: 5px; padding: 1px 6px; border-radius: 999px; font-size: 7.5px; font-weight: 700; }
        .tag-warn { background: #f8e3d2; color: #a24a1a; }
        .tag-ok { background: var(--green-soft); color: var(--green-ink); }
        .tag-info { background: #e3ebf4; color: #3f5f7a; }
        html.dark .tag-warn { background: #3a241b; color: #e8a080; }
        html.dark .tag-info { background: #1f2a33; color: #9db8cf; }

        /* ---------- Pricing ---------- */
        .pricing-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; align-items: stretch; }
        .price-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 28px 24px;
            display: flex; flex-direction: column; box-shadow: var(--shadow);
        }
        .price-card.featured {
            border-color: var(--accent-solid); position: relative;
            box-shadow: 0 28px 60px -34px rgba(194, 65, 12, .5);
            transform: translateY(-6px);
        }
        .price-badge {
            position: absolute; top: -12px; right: 24px;
            background: var(--accent-solid); color: #fff7ee;
            font-size: 10px; font-weight: 800; border-radius: 999px; padding: 4px 12px;
        }
        .price-name { font-size: 14px; font-weight: 800; color: var(--muted); }
        .price-amount { display: flex; align-items: baseline; gap: 5px; margin: 10px 0 4px; direction: ltr; justify-content: flex-end; }
        .price-amount b { font-family: var(--font-latin); font-size: 38px; font-weight: 600; line-height: 1; letter-spacing: -.03em; }
        .price-amount span { font-size: 11.5px; color: var(--muted); }
        .price-desc { font-size: 12px; color: var(--muted); min-height: 38px; }
        .price-local { display: flex; flex-wrap: wrap; gap: 4px 10px; margin-top: 10px; font-size: 11px; line-height: 1.7; color: var(--muted); }
        .price-local span { white-space: nowrap; }
        .price-local bdi { font-family: var(--font-latin); font-weight: 600; color: var(--text); }
        .price-local .cur { color: var(--accent); font-weight: 700; }
        .price-list { list-style: none; display: grid; gap: 9px; margin: 18px 0 22px; }
        .price-list li { display: flex; align-items: flex-start; gap: 8px; font-size: 12.5px; color: var(--soft); }
        .price-list .icon { width: 15px; height: 15px; color: var(--green); margin-top: 3px; }
        .price-card .btn { margin-top: auto; }

        .currency-strip { display: flex; flex-wrap: wrap; gap: 7px; justify-content: center; margin: 0 auto 26px; max-width: 820px; }
        .currency-chip {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 999px; padding: 4px 11px;
            font-size: 11px; font-weight: 700; color: var(--muted);
        }
        .currency-chip b { color: var(--text); font-weight: 800; }
        .currency-chip .sym { color: var(--accent); font-weight: 800; }

        .pricing-note { text-align: center; margin-top: 22px; font-size: 12px; color: var(--muted); }
        .pricing-fx { text-align: center; margin-top: 6px; font-size: 11px; line-height: 1.9; color: var(--muted); }
        .pricing-fx b { color: var(--text); font-weight: 700; }

        /* ---------- FAQ ---------- */
        .faq-wrap { max-width: 820px; margin: 0 auto; }
        .faq-list { display: grid; gap: 10px; }
        .faq-list details { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); overflow: hidden; }
        .faq-list summary {
            list-style: none; cursor: pointer; position: relative;
            padding: 16px 20px; font-size: 14.5px; font-weight: 700;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .faq-list summary::-webkit-details-marker { display: none; }
        .faq-list summary::after { content: "+"; font-size: 20px; font-weight: 400; color: var(--accent); line-height: 1; transition: transform .2s ease; }
        .faq-list details[open] summary::after { transform: rotate(45deg); }
        .faq-list details p { padding: 0 20px 18px; font-size: 13.5px; color: var(--muted); line-height: 1.85; }

        /* ---------- Final CTA ---------- */
        .cta-card {
            background: #2b2119; color: #f7e9d8;
            border-radius: 28px; padding: 46px 36px; text-align: center;
            position: relative; overflow: hidden;
            box-shadow: 0 40px 80px -50px rgba(43, 33, 25, .8);
        }
        .cta-card::before {
            content: ""; position: absolute; width: 420px; height: 420px;
            border-radius: 50%; top: -220px; left: -120px;
            background: radial-gradient(circle, rgba(194, 65, 12, .45), transparent 66%);
            pointer-events: none;
        }
        .cta-card .kicker { color: #f0a87e; }
        .cta-card h2 { color: #fff7ee; font-size: clamp(1.7rem, 2.8vw, 2.2rem); font-weight: 800; line-height: 1.35; }
        .cta-card > p { margin: 10px auto 0; font-size: 14px; color: #d9c6b2; max-width: 46ch; }
        .cta-checks {
            display: flex; flex-wrap: wrap; justify-content: center; gap: 8px 22px;
            margin: 22px 0 0; list-style: none; font-size: 12.5px; color: #e6d4c1;
        }
        .cta-checks li { display: inline-flex; align-items: center; gap: 7px; }
        .cta-checks .icon { width: 15px; height: 15px; color: #a9c19f; }
        .cta-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 26px; }
        /* Override the generic `.cta-card > p` rule so the legal line keeps
           the same readable size as the rest of the card. */
        .cta-card .cta-note { margin: 18px auto 0; max-width: none; font-size: 15px; line-height: 1.9; color: #cdbaa6; }
        .cta-card .cta-note a { font: inherit; text-decoration: underline; text-underline-offset: 3px; }
        .cta-card .cta-note a:hover { color: #fff7ee; }

        /* ---------- Footer ---------- */
        footer { border-top: 1px solid var(--border); padding: 30px 0 38px; }
        .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
        .footer-brand { display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: var(--muted); }
        .footer-brand .brand-mark { width: 26px; height: 26px; border-radius: 8px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 18px; font-size: 11.5px; color: var(--muted); }
        .footer-links a:hover { color: var(--accent); }
        .footer-note { font-size: 10.5px; color: var(--muted); }

        /* ---------- Floating WhatsApp ---------- */
        .whatsapp-float {
            position: fixed; left: 22px; bottom: calc(22px + env(safe-area-inset-bottom, 0px));
            z-index: 50; width: 54px; height: 54px; border-radius: 50%;
            background: var(--accent-solid); color: #fff7ee;
            display: grid; place-items: center;
            box-shadow: 0 14px 30px -12px rgba(194, 65, 12, .75);
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .whatsapp-float:hover { background: var(--accent-solid-hover); transform: translateY(-2px); box-shadow: 0 18px 34px -12px rgba(194, 65, 12, .9); }
        .whatsapp-float:focus-visible { outline: 3px solid rgba(194, 65, 12, .4); outline-offset: 3px; }
        .whatsapp-float .icon { width: 28px; height: 28px; }

        /* ---------- Reveal animation ---------- */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
                scroll-behavior: auto !important;
            }
            .reveal { opacity: 1; transform: none; }
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1024px) {
            .hero-grid { gap: 34px; }
            .hero-visual { min-height: 560px; }
            .phone { width: 280px; height: 550px; }
            .float-card { left: -18px; bottom: 48px; width: 224px; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 900px) {
            .nav-inner { grid-template-columns: 1fr auto; }
            .nav-links { display: none; }
            .nav-cta { margin: 0; }
            .hero { padding-top: 40px; }
            .hero-grid { grid-template-columns: 1fr; gap: 12px; }
            .hero-copy { text-align: center; }
            .pill { margin-inline: auto; }
            .lede { margin-inline: auto; }
            .hero-actions { justify-content: center; }
            .micro { text-align: center; }
            .hero-stats { margin-inline: auto; justify-content: center; }
            .hero-visual { min-height: 560px; margin-top: 18px; }
            .cards-3, .steps, .pricing-grid { grid-template-columns: 1fr; }
            .step::after { display: none; }
            .price-card.featured { transform: none; }
            .preview-grid { grid-template-columns: 1fr; gap: 30px; }
            .preview-copy { text-align: center; }
            .preview-copy > p { margin-inline: auto; }
            .preview-copy .checklist { justify-content: center; max-width: 420px; margin-inline: auto; text-align: right; }
            .board { transform: none; }
        }

        @media (max-width: 640px) {
            .container { padding: 0 18px; }
            .announcement { font-size: 10.5px; line-height: 1.6; }
            .nav-inner { min-height: 62px; gap: 10px; }
            .brand-text b { font-size: 15px; }
            .nav-cta { padding: 7px 13px; font-size: 11.5px; }
            .nav-theme { width: 34px; height: 34px; }
            .hero h1 { font-size: clamp(2.15rem, 10vw, 2.8rem); }
            .lede { font-size: 14.5px; }
            .hero-stats { flex-wrap: wrap; gap: 14px 0; }
            .hero-stats div { padding-inline: 14px; }
            .hero-stats b { font-size: 19px; }
            .hero-visual { min-height: 565px; }
            .phone { width: 264px; height: 520px; }
            .float-card { left: 0; bottom: 16px; width: 212px; padding: 10px; }
            .float-badge { right: 0; top: 48px; }
            .section { padding: 56px 0; }
            .section-head { margin-bottom: 26px; }
            .cards-3, .features-grid { grid-template-columns: 1fr; }
            .board-cols { grid-template-columns: 1fr; }
            .board-col { min-height: auto; }
            .cta-card { padding: 32px 20px; border-radius: 22px; }
            .footer-inner { flex-direction: column; text-align: center; }
            .whatsapp-float { width: 50px; height: 50px; left: 16px; bottom: calc(16px + env(safe-area-inset-bottom, 0px)); }
            .whatsapp-float .icon { width: 26px; height: 26px; }
        }
    </style>
    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>
</head>
<body>
    <a class="skip-link" href="#main">تخطي إلى المحتوى</a>

    {{-- SVG sprite --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.5 8.9 8.9 0 0 1-4-.9L3 21l1.9-5.5a8.4 8.4 0 0 1-.9-4A8.4 8.4 0 0 1 12.5 3 8.4 8.4 0 0 1 21 11.5Z"/>
            <path d="M8 10h8M8 14h5"/>
        </symbol>
        <symbol id="i-wallet" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 10h18"/><circle cx="17" cy="15" r="1.4"/>
        </symbol>
        <symbol id="i-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/><path d="M8 15h3"/>
        </symbol>
        <symbol id="i-store" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 10v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9"/><path d="M3 10l2-6h14l2 6"/>
            <path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M9 20v-5h6v5"/>
        </symbol>
        <symbol id="i-board" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16M15 4v16"/><path d="M5.5 8h1M11.5 8h1M17.5 8h1"/>
        </symbol>
        <symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/>
        </symbol>
        <symbol id="i-chart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m5 12 4 4L19 6"/>
        </symbol>
        <symbol id="i-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>
        </symbol>
        <symbol id="i-cake" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 20h16M5 20v-6h14v6"/><path d="M7 14V9h10v5"/><path d="M12 9V6M9 6h6"/><path d="M8 14v2M12 14v2M16 14v2"/>
        </symbol>
        <symbol id="i-whatsapp" viewBox="0 0 448 512" fill="currentColor">
            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
        </symbol>
    </svg>

    <div class="announcement">
        بدء مجاني · بدون بطاقة بنكية · <b>إعداد متجرك في 10 دقائق</b>
    </div>

    {{-- Navigation --}}
    <header class="nav" id="nav">
        <div class="container nav-inner">
            <a class="brand" href="#top" aria-label="{{ $brandName }} — الصفحة الرئيسية">
                <img class="brand-mark" src="{{ asset('brand/dukkani-mark.svg') }}" alt="">
                <span class="brand-text">
                    <b>{{ $brandName }}</b>
                    <small>{{ $brandLatin }}</small>
                </span>
            </a>

            <nav class="nav-links" aria-label="التنقل الرئيسي">
                <a href="#problem">المشكلة</a>
                <a href="#how">كيف يعمل</a>
                <a href="#features">المزايا</a>
                <a href="#pricing">الأسعار</a>
                <a href="#faq">الأسئلة</a>
            </nav>

            <div class="nav-actions">
                <x-theme-toggle class="nav-theme" />
                <a class="nav-login" href="{{ route('login') }}">دخول</a>
                @if ($selfServe)
                    <a class="btn btn-primary nav-cta" href="{{ route('register') }}">إنشاء متجر مجاني</a>
                @endif
            </div>
        </div>
    </header>

    <main id="main">
        {{-- Hero --}}
        <section class="hero" id="top">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="pill"><i></i> صُنع لمشاريع المنزل في العالم العربي</span>

                    <h1>حوّل رسائل واتساب إلى <em>طلبات منظّمة</em></h1>

                    <p class="lede">
                        دكّاني متجر بسيط ولوحة طلبات لمشاريع المنزل. سجّل الطلبات، أكّدها،
                        وذكّر عملاءك — كل ذلك من رابط واحد. العربون اختياري حسب طلب متجرك.
                    </p>

                    <div class="hero-actions">
                        @if ($selfServe)
                            <a class="btn btn-primary" href="{{ route('register') }}">
                                إنشاء متجر مجاني
                                <svg class="icon icon-sm" aria-hidden="true"><use href="#i-check"></use></svg>
                            </a>
                        @else
                            <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endif
                        <a class="btn btn-ghost" href="#how">شاهد كيف يعمل</a>
                    </div>

                    <p class="micro">بدون بطاقة ائتمان · إعداد في 10 دقائق · دعم بالعربي</p>

                    <div class="hero-stats">
                        <div><b>{{ $freeOrderLimit }}</b><span>طلبًا مجانًا شهريًا</span></div>
                        <div><b>0%</b><span>عمولة على الطلبات</span></div>
                        <div><b>{{ $trialDays }} أيام</b><span>تجربة كاملة</span></div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="phone" aria-hidden="true">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="shop-cover">
                                <div class="shop-avatar"><img src="{{ asset('brand/dukkani-mark.svg') }}" alt=""></div>
                            </div>
                            <div class="shop-info">
                                <h3>حلويات أمل</h3>
                                <p>عمّان · توصيل وطلب من الفرع</p>
                                <span class="shop-badge">مفتوح للطلبات</span>
                            </div>
                            <div class="mini-products">
                                <div class="mini-product">
                                    <div class="mini-img pink"><svg class="icon" aria-hidden="true"><use href="#i-cake"></use></svg></div>
                                    <div class="mini-meta"><b>كيكة شوكولاتة</b><span>حجم متوسط · تكفي 8</span></div>
                                    <span class="mini-price">25 د.أ</span>
                                </div>
                                <div class="mini-product">
                                    <div class="mini-img green"><svg class="icon" aria-hidden="true"><use href="#i-cake"></use></svg></div>
                                    <div class="mini-meta"><b>تشيز كيك لوتس</b><span>حجم صغير · تكفي 4</span></div>
                                    <span class="mini-price">18 د.أ</span>
                                </div>
                                <div class="mini-product">
                                    <div class="mini-img caramel"><svg class="icon" aria-hidden="true"><use href="#i-cake"></use></svg></div>
                                    <div class="mini-meta"><b>كيكة عيد ميلاد</b><span>تصميم مخصص · 48 ساعة</span></div>
                                    <span class="mini-price">40 د.أ</span>
                                </div>
                                <div class="mini-product">
                                    <div class="mini-img amber"><svg class="icon" aria-hidden="true"><use href="#i-cake"></use></svg></div>
                                    <div class="mini-meta"><b>معمول بالتمر</b><span>علبة 12 قطعة</span></div>
                                    <span class="mini-price">12 د.أ</span>
                                </div>
                            </div>
                            <span class="mini-btn">اطلب الآن</span>
                        </div>
                    </div>

                    <div class="float-card" aria-hidden="true">
                        <div class="float-dot"><svg class="icon" aria-hidden="true"><use href="#i-bell"></use></svg></div>
                        <div>
                            <b>طلب جديد #1042</b>
                            <p>كيكة شوكولاتة · السبت 5:00 م<br>الدفع: عند الاستلام</p>
                        </div>
                    </div>

                    <div class="float-badge" aria-hidden="true">
                        <svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg>
                        تم تأكيد الطلب
                    </div>
                </div>
            </div>
        </section>

        {{-- Trust strip --}}
        <div class="strip">
            <div class="container strip-inner">
                <span>مصمم للعربي واتجاه RTL</span>
                <span>يعمل على الجوال</span>
                <span>بدون عمولة على الطلبات</span>
                <span>دعم عبر واتساب</span>
            </div>
        </div>

        {{-- Problem --}}
        <section class="section" id="problem">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">المشكلة</span>
                    <h2>كل طلب يبدأ برسالة... وينتهي بفوضى</h2>
                    <p>إذا كنت تدير طلباتك من إنستغرام وواتساب، فأنت تعرف هذه المشاهد.</p>
                </div>

                <div class="cards-3">
                    <article class="card reveal">
                        <div class="card-icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"></use></svg></div>
                        <h3>طلبات مدفونة</h3>
                        <p>رسائل إنستغرام وواتساب تختلط مع الطلبات القديمة. الطلب الجديد يضيع، والعميل ينتظر.</p>
                    </article>

                    <article class="card reveal">
                        <div class="card-icon"><svg class="icon" aria-hidden="true"><use href="#i-wallet"></use></svg></div>
                        <h3>تأكيدات ضائعة</h3>
                        <p>من أكّد طلبه؟ ومن ما زال ينتظر؟ دفتر الملاحظات لا يخبرك، والمحادثات لا تحفظ الحساب.</p>
                    </article>

                    <article class="card reveal">
                        <div class="card-icon"><svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg></div>
                        <h3>مواعيد متضاربة</h3>
                        <p>عيد ميلاد يوم السبت، وتوصيل يوم الجمعة، وطلب ثالث نسيته. السمعة تدفع الثمن.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section class="section section-alt" id="how">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">كيف يعمل</span>
                    <h2>من رسالة مبعثرة إلى طلب جاهز — بثلاث خطوات</h2>
                    <p>بدون إعدادات معقّدة، وبدون الحاجة إلى خبرة تقنية.</p>
                </div>

                <div class="steps">
                    <div class="step reveal">
                        <span class="step-num">01</span>
                        <h3>أنشئ متجرك</h3>
                        <p>أضف منتجاتك وأسعارك وصورك في دقائق. اختر أيام العمل وطريقة الاستلام أو التوصيل.</p>
                    </div>

                    <div class="step reveal">
                        <span class="step-num">02</span>
                        <h3>شارك الرابط</h3>
                        <p>ضع الرابط في بايو إنستغرام أو أرسله للعملاء على واتساب. كل منتجاتك في صفحة واحدة.</p>
                    </div>

                    <div class="step reveal">
                        <span class="step-num">03</span>
                        <h3>استلم الطلبات</h3>
                        <p>كل طلب يصل إلى لوحة واحدة، مع تفاصيله وموعده وحالة تأكيده. أكّد الطلب بضغطة واحدة.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section class="section" id="features">
            <div class="container">
                <div class="section-head reveal">
                    <span class="kicker">المزايا</span>
                    <h2>كل ما تحتاجه مشاريع المنزل — في مكان واحد</h2>
                    <p>أدوات بسيطة، بالعربي، مصمّمة لطريقة عملك اليومية.</p>
                </div>

                <div class="features-grid">
                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-store"></use></svg></div>
                        <h3>رابط متجر احترافي</h3>
                        <p>صفحة أنيقة تعرض منتجاتك وأسعارك، وتفتح مباشرة من إنستغرام أو واتساب.</p>
                    </article>

                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-board"></use></svg></div>
                        <h3>لوحة طلبات</h3>
                        <p>من «جديد» إلى «تم التسليم» — كل طلب له حالة واضحة، حتى لا يضيع أي شيء.</p>
                    </article>

                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-wallet"></use></svg></div>
                        <h3>تذكير بالمواعيد</h3>
                        <p>لا تنسَ أي طلب: دكّاني يذكّرك بموعد كل تسليم قبل وقته. والعربون اختياري حسب طلب متجرك.</p>
                    </article>

                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"></use></svg></div>
                        <h3>رسائل واتساب جاهزة</h3>
                        <p>قوالب تأكيد وتذكير بالعربي، تفتحها بضغطة واحدة وترسلها لعميلك.</p>
                    </article>

                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-users"></use></svg></div>
                        <h3>سجل العملاء</h3>
                        <p>تاريخ كل عميل، طلباته السابقة، وملاحظاته — قبل أن ترد على رسالته.</p>
                    </article>

                    <article class="feature reveal">
                        <div class="feature-icon"><svg class="icon" aria-hidden="true"><use href="#i-chart"></use></svg></div>
                        <h3>تقارير بسيطة</h3>
                        <p>الأكثر مبيعًا، والإيرادات، والعملاء المتكررون. اعرف أين يذهب وقتك وجهدك.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- Preview --}}
        <section class="section section-alt" id="preview">
            <div class="container preview-grid">
                <div class="preview-copy reveal">
                    <span class="kicker">لوحة التحكم</span>
                    <h2>لوحة واحدة لكل طلباتك</h2>
                    <p>شاهد الطلبات الجديدة وأكّدها — بدون فتح محادثات لا نهاية لها.</p>
                    <ul class="checklist">
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> كل طلب مع تفاصيله وموعده وصوره.</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> حالة الطلب واضحة للفريق كله.</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> تنبيه قبل موعد التسليم.</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> سجل كامل لكل عميل، بدون بحث في المحادثات.</li>
                    </ul>
                    @if ($selfServe)
                        <a class="btn btn-primary" href="{{ route('register') }}">جرّب لوحة الطلبات</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
                    @endif
                </div>

                <div class="preview-visual reveal">
                    <div class="board" aria-hidden="true">
                        <div class="board-head">
                            <div class="board-title"><span class="dot"></span> طلبات اليوم</div>
                            <span class="board-count">12 طلبًا</span>
                        </div>
                        <div class="board-cols">
                            <div class="board-col">
                                <div class="col-title">جديد <span>3</span></div>
                                <div class="order-chip">
                                    <b>كيكة شوكولاتة</b>
                                    <span>سارة · السبت 5:00 م</span>
                                    <span class="tag tag-warn">بانتظار التأكيد</span>
                                </div>
                                <div class="order-chip">
                                    <b>تشيز كيك لوتس</b>
                                    <span>ليان · الأحد 12:00 م</span>
                                    <span class="tag tag-ok">مدفوع</span>
                                </div>
                            </div>
                            <div class="board-col">
                                <div class="col-title">مؤكد <span>5</span></div>
                                <div class="order-chip">
                                    <b>كيكة عيد ميلاد</b>
                                    <span>رنا · الجمعة 7:00 م</span>
                                    <span class="tag tag-ok">تم التأكيد</span>
                                </div>
                                <div class="order-chip">
                                    <b>كوب كيك × 24</b>
                                    <span>مدرسة · الخميس 9:00 ص</span>
                                    <span class="tag tag-info">توصيل</span>
                                </div>
                            </div>
                            <div class="board-col">
                                <div class="col-title">قيد التحضير <span>4</span></div>
                                <div class="order-chip">
                                    <b>كيكة فراولة</b>
                                    <span>هبة · اليوم 6:00 م</span>
                                    <span class="tag tag-info">استلام</span>
                                </div>
                                <div class="order-chip">
                                    <b>حلويات مشكّلة</b>
                                    <span>شركة · غدًا 10:00 ص</span>
                                    <span class="tag tag-ok">مدفوع</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pricing --}}
        @php
            $proPrice = (int) config('plans.plans.pro.price.USD', 79);
        @endphp
        <section class="section" id="pricing">
            <div class="container">
                <div class="section-head center reveal">
                    <span class="kicker">الأسعار</span>
                    <h2>ابدأ مجانًا، وادفع عندما تنمو طلباتك</h2>
                    <p>بدون عمولة على الطلبات. يمكنك الترقية أو الإلغاء في أي وقت.</p>
                </div>

                <div class="currency-strip reveal" aria-label="أسعار محلية للخطة المدفوعة">
                    <span class="currency-chip"><b>الأردن</b> <span class="sym">د.أ</span> {{ $localPrices['JOD'] }}</span>
                    <span class="currency-chip"><b>فلسطين</b> <span class="sym">₪</span> {{ $localPrices['ILS'] }}</span>
                    <span class="currency-chip"><b>مصر</b> <span class="sym">ج.م</span> {{ $localPrices['EGP'] }}</span>
                </div>

                <div class="pricing-grid">
                    <article class="price-card reveal">
                        <div class="price-name">مجاني</div>
                        <div class="price-amount"><b>0</b><span>مجاني دائمًا</span></div>
                        <p class="price-desc">للتجربة وإطلاق متجرك الأول.</p>
                        <div class="price-local"><span>بدون بطاقة، وبدون التزام</span></div>
                        <ul class="price-list">
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> حتى {{ $freeProductLimit }} منتجًا</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> حتى {{ $freeOrderLimit }} طلبًا شهريًا</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> متجر ورابط قابل للمشاركة</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> لوحة طلبات أساسية</li>
                        </ul>
                        @if ($selfServe)
                            <a class="btn btn-ghost btn-block" href="{{ route('register') }}">ابدأ مجانًا</a>
                        @else
                            <a class="btn btn-ghost btn-block" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endif
                    </article>

                    <article class="price-card featured reveal">
                        <span class="price-badge">الأنسب لمشروعك</span>
                        <div class="price-name">Starter</div>
                        <div class="price-amount"><b>{{ $starterPrice }}</b><span>{{ $starterSymbol }} / شهريًا</span></div>
                        <p class="price-desc">للمشاريع المنزلية التي تستقبل طلبات بانتظام.</p>
                        <div class="price-local" aria-label="أسعار تقريبية بالعملات المحلية">
                            <span title="الأردن"><bdi>{{ $localPrices['JOD'] }}</bdi> <span class="cur">د.أ</span></span>
                            <span title="فلسطين"><bdi>{{ $localPrices['ILS'] }}</bdi> <span class="cur">₪</span></span>
                            <span title="مصر"><bdi>{{ $localPrices['EGP'] }}</bdi> <span class="cur">ج.م</span></span>
                        </div>
                        <ul class="price-list">
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> طلبات ومنتجات بلا حد</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> سجل العملاء الكامل</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> تذكير بمواعيد التسليم</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> قوالب واتساب جاهزة بالعربي</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> تقارير المبيعات</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> دعم عبر واتساب</li>
                        </ul>
                        @if ($selfServe)
                            <a class="btn btn-primary btn-block" href="{{ route('register') }}">جرّب {{ $trialDays }} أيام مجانًا</a>
                        @else
                            <a class="btn btn-primary btn-block" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endif
                    </article>

                    <article class="price-card reveal">
                        <span class="price-badge">قريبًا</span>
                        <div class="price-name">Pro</div>
                        <div class="price-amount"><b>{{ $proPrice }}</b><span>{{ $starterSymbol }} / شهريًا</span></div>
                        <p class="price-desc">للفرق والمشاريع التي تريد التوسّع.</p>
                        <div class="price-local" aria-label="أسعار تقريبية بالعملات المحلية">
                            <span title="فلسطين"><bdi>{{ (int) config('plans.plans.pro.price.ILS', 265) }}</bdi> <span class="cur">₪</span></span>
                            <span title="مصر"><bdi>{{ (int) config('plans.plans.pro.price.EGP', 4470) }}</bdi> <span class="cur">ج.م</span></span>
                        </div>
                        <ul class="price-list">
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> كل مزايا Starter</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> دومين خاص</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> حسابات فريق</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> ملصقات توصيل</li>
                            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> دعم أولوية</li>
                        </ul>
                        @if ($supportLink)
                            <a class="btn btn-ghost btn-block" href="{{ $supportLink }}" target="_blank" rel="noopener">أخبرني عند الإطلاق</a>
                        @elseif ($selfServe)
                            <a class="btn btn-ghost btn-block" href="{{ route('register') }}">إنشاء متجر مجاني</a>
                        @else
                            <a class="btn btn-ghost btn-block" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endif
                    </article>
                </div>

                <p class="pricing-note reveal">بدون عمولة على الطلبات. الدعم بالعربي، والدفع بعملتك المحلية (د.أ، ₪، ج.م)، والترقية أو الإلغاء في أي وقت.</p>
                <p class="pricing-fx reveal">الأسعار المحلية ثابتة بالدينار الأردني والشيكل والجنيه المصري. أي عملة أخرى تُعرض بالدولار الأمريكي بسعر <b>{{ $starterPrice }} {{ $starterSymbol }}</b>، ويُفعّل الاشتراك يدويًا بعد الدفع.</p>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="section section-alt" id="faq">
            <div class="container faq-wrap">
                <div class="section-head center reveal">
                    <span class="kicker">الأسئلة الشائعة</span>
                    <h2>أسئلة قبل أن تبدأ</h2>
                </div>

                <div class="faq-list">
                    <details class="reveal">
                        <summary>هل أحتاج إلى موقع إلكتروني؟</summary>
                        <p>لا. دكّاني يمنحك رابط متجر جاهز تشاركه في بايو إنستغرام أو على واتساب. لا تحتاج دومين أو استضافة.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل يحتاج عميلك إلى تطبيق؟</summary>
                        <p>لا. يفتح الرابط من المتصفح، يشاهد المنتجات، ويرسل الطلب. ويمكنه بعدها متابعة حالة الطلب من رابط خاص.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل يعمل بالعربي؟</summary>
                        <p>نعم، دكّاني مصمّم للعربي واتجاه RTL من البداية، ويدعم العملات المحلية (الدينار الأردني، الشيكل، والجنيه المصري) في صفحة الأسعار، وأي عملة أخرى بالدولار.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل أستطيع استخدام واتساب؟</summary>
                        <p>نعم. مع خطة Starter نجهّز لك قوالب جاهزة بالعربي بضغطة واحدة (تأكيد الطلب، تذكير بالموعد، الطلب جاهز). لاحقًا يمكن تفعيل الإرسال التلقائي عبر WhatsApp Business API.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل هناك عمولة على الطلبات؟</summary>
                        <p>لا. تدفع اشتراكًا شهريًا فقط، وتحتفظ بكل قيمة الطلب.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل يدعم العربون؟</summary>
                        <p>العربون <b>اختياري حسب طلب كل متجر</b>. الإصدار الحالي يركّز على تنظيم الطلبات والدفع الكامل عند الاستلام أو بالتحويل البنكي، ونفعّل حساب العربون لمتجرك عند الطلب.</p>
                    </details>

                    <details class="reveal">
                        <summary>هل أستطيع تجربته قبل الدفع؟</summary>
                        <p>نعم، {{ $trialDays }} أيام تجربة كاملة على خطة Starter، بدون بطاقة ائتمان. وبعدها يمكنك المتابعة على الخطة المجانية للأبد ({{ $freeOrderLimit }} طلبًا شهريًا).</p>
                    </details>
                </div>
            </div>
        </section>

        {{-- Final CTA --}}
        <section class="section" id="start">
            <div class="container">
                <div class="cta-card reveal">
                    <span class="kicker">ابدأ اليوم</span>
                    <h2>متجرك جاهز قبل أن يبرد الشاي</h2>
                    <p>أنشئ متجرك، أضف أول منتج، وشارك الرابط مع عملائك. بدء مجاني، والقرار لاحقًا.</p>
                    <ul class="cta-checks">
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> إعداد في 10 دقائق</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> بدون بطاقة بنكية</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg> دعم مباشر عبر واتساب</li>
                    </ul>
                    <div class="cta-actions">
                        @if ($selfServe)
                            <a class="btn btn-primary" href="{{ route('register') }}">
                                إنشاء متجر مجاني
                                <svg class="icon icon-sm" aria-hidden="true"><use href="#i-check"></use></svg>
                            </a>
                        @else
                            <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endif
                        @if ($supportLink)
                            <a class="btn btn-ghost" style="border-color:rgba(255,247,238,.25);color:#fff7ee" href="{{ $supportLink }}" target="_blank" rel="noopener">سؤال عبر واتساب</a>
                        @endif
                    </div>
                    <p class="cta-note">
                        بإنشاء المتجر تكون الموافقة على
                        <a href="{{ route('terms') }}">شروط الاستخدام</a> و
                        <a href="{{ route('privacy') }}">سياسة الخصوصية</a>.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <div class="footer-brand">
                <img class="brand-mark" src="{{ asset('brand/dukkani-mark.svg') }}" alt="">
                <span>{{ $brandName }} — أدوات بسيطة لمشاريع المنزل.</span>
            </div>
            <div class="footer-links">
                <a href="#problem">المشكلة</a>
                <a href="#pricing">الأسعار</a>
                <a href="#faq">الأسئلة</a>
                <a href="{{ route('terms') }}">شروط الاستخدام</a>
                <a href="{{ route('privacy') }}">سياسة الخصوصية</a>
                @if ($supportLink)
                    <a href="{{ $supportLink }}" target="_blank" rel="noopener">واتساب</a>
                @endif
                <a href="mailto:{{ config('mail.from.address') }}">تواصل معنا</a>
            </div>
            <span class="footer-note">صُنع للعالم العربي · {{ now()->year }}</span>
        </div>
    </footer>

    @if ($supportLink)
        <a class="whatsapp-float" href="{{ $supportLink }}" target="_blank" rel="noopener" aria-label="تواصل معنا على واتساب">
            <svg class="icon" aria-hidden="true"><use href="#i-whatsapp"></use></svg>
        </a>
    @endif

    <script>
        // Scroll reveal with a no-observer fallback.
        (function () {
            var els = document.querySelectorAll('.reveal');

            if (!('IntersectionObserver' in window)) {
                els.forEach(function (el) { el.classList.add('visible'); });
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

            els.forEach(function (el) { observer.observe(el); });

            setTimeout(function () {
                els.forEach(function (el) { el.classList.add('visible'); });
            }, 2500);
        })();

        // Sticky nav shadow.
        (function () {
            var nav = document.getElementById('nav');
            if (!nav) return;
            var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 8); };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();

        // Keep one FAQ open at a time.
        (function () {
            var details = document.querySelectorAll('.faq-list details');
            details.forEach(function (detail) {
                detail.addEventListener('toggle', function () {
                    if (!detail.open) return;
                    details.forEach(function (other) { if (other !== detail) other.open = false; });
                });
            });
        })();
    </script>
</body>
</html>