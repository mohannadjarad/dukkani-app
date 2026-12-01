<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ea">
    @include('partials.theme-script')
    <title>@yield('title', 'دكّاني — متجرك الإلكتروني جاهز في دقيقة')</title>
    <meta name="description" content="@yield('meta_description', 'دكّاني منصة عربية تمنح أصحاب المشاريع المنزلية متجراً إلكترونياً برابط خاص، ولوحة طلبات بسيطة تعمل من الهاتف. بدء مجاني.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:locale" content="ar_JO">
    <meta property="og:title" content="@yield('title', 'دكّاني — متجرك الإلكتروني جاهز في دقيقة')">
    <meta property="og:description" content="@yield('meta_description', 'دكّاني منصة عربية تمنح أصحاب المشاريع المنزلية متجراً إلكترونياً برابط خاص، ولوحة طلبات بسيطة تعمل من الهاتف.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-canvas text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-elevated focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-ink">
        تخطّي إلى المحتوى
    </a>

    @php
        $signupOpen = (bool) config('app.self_serve') && ! config('app.demo_mode');
    @endphp

    <header class="sticky top-0 z-40 border-b border-line/70 bg-canvas/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $brandName }} — الصفحة الرئيسية">
                <x-brand-mark size="sm" />
            </a>

            <nav class="hidden items-center gap-6 text-[13px] font-bold text-muted lg:flex" aria-label="روابط الصفحة">
                <a href="{{ route('home') }}#how" class="transition hover:text-brand">كيف يعمل</a>
                <a href="{{ route('home') }}#features" class="transition hover:text-brand">المزايا</a>
                <a href="{{ route('home') }}#pricing" class="transition hover:text-brand">الأسعار</a>
                <a href="{{ route('home') }}#faq" class="transition hover:text-brand">الأسئلة</a>
            </nav>

            <div class="flex items-center gap-2">
                <x-theme-toggle />
                <a href="{{ route('login') }}" class="rounded-full px-3 py-2 text-[11px] font-bold text-ink-soft transition hover:text-brand sm:text-xs">دخول</a>
                @if ($signupOpen)
                    <a href="{{ route('register') }}" class="btn-primary !px-3.5 !py-2 text-[11px] sm:!px-5 sm:text-xs">إنشاء متجر</a>
                @else
                    <span class="rounded-full bg-gold-soft px-3 py-2 text-[10px] font-bold text-gold-ink">التسجيل قريباً</span>
                @endif
            </div>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="border-t border-line/70 bg-surface/60">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="sm:col-span-2 lg:col-span-1">
                    <x-brand-mark size="sm" />
                    <p class="mt-3 max-w-xs text-[12px] leading-6 text-muted">
                        منصة عربية لأصحاب المشاريع المنزلية: متجر برابط خاص، طلبات منظّمة، وتقارير بسيطة — من الهاتف.
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-ink">المنصة</p>
                    <ul class="mt-3 space-y-2 text-[12px] text-muted">
                        <li><a href="{{ route('home') }}#how" class="transition hover:text-brand">كيف يعمل</a></li>
                        <li><a href="{{ route('home') }}#pricing" class="transition hover:text-brand">الأسعار</a></li>
                        <li><a href="{{ route('login') }}" class="transition hover:text-brand">تسجيل الدخول</a></li>
                        @if ($signupOpen)
                            <li><a href="{{ route('register') }}" class="transition hover:text-brand">إنشاء متجر</a></li>
                        @endif
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-ink">قانوني</p>
                    <ul class="mt-3 space-y-2 text-[12px] text-muted">
                        <li><a href="{{ route('terms') }}" class="transition hover:text-brand">شروط الاستخدام</a></li>
                        <li><a href="{{ route('privacy') }}" class="transition hover:text-brand">سياسة الخصوصية</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-ink">الدعم والتواصل</p>
                    <ul class="mt-3 space-y-2 text-[12px] text-muted">
                        @php
                            $supportNumber = (string) config('plans.support.whatsapp');
                            $footerSupportLink = $supportNumber !== ''
                                ? \App\Support\Phone::whatsappLink($supportNumber, 'مرحباً، عندي سؤال عن دكّاني.')
                                : null;
                        @endphp
                        @if ($footerSupportLink)
                            <li><a href="{{ $footerSupportLink }}" target="_blank" rel="noopener" class="transition hover:text-brand">واتساب الدعم</a></li>
                        @endif
                        <li><a href="mailto:{{ config('mail.from.address') }}" class="transition hover:text-brand" dir="ltr">{{ config('mail.from.address') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-2 border-t border-line/60 pt-5 text-[10px] text-muted/80 sm:flex-row sm:items-center sm:justify-between">
                <span>© {{ now()->year }} {{ $brandName }} — جميع الحقوق محفوظة.</span>
                <span>صُنع بحب لخدمة المتاجر المنزلية في العالم العربي.</span>
            </div>
        </div>
    </footer>
</body>
</html>
