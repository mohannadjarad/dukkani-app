@extends('layouts.marketing')

@section('title', 'دكّاني — متجرك الإلكتروني جاهز في دقيقة')
@section('meta_description', 'متجر إلكتروني برابط خاص لطلبات واتساب: منتجات، طلبات منظّمة، وتقارير بسيطة — من الهاتف. بدء مجاني بدون بطاقة.')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 pattern-dots opacity-[0.35]" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 pb-14 pt-10 sm:px-6 sm:pt-14 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12 lg:pb-20 lg:pt-20">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-line bg-surface/80 px-3.5 py-1.5 text-[11px] font-bold text-muted">
                    <span class="size-1.5 rounded-full bg-sage"></span>
                    منصة عربية للمتاجر المنزلية
                </p>

                <h1 class="mt-5 font-display text-[2.1rem] font-bold leading-[1.3] text-ink sm:text-[2.7rem] lg:text-[3.1rem]">
                    من رسائل واتساب<br class="hidden sm:block">
                    إلى <span class="text-brand">طلبات منظّمة</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm leading-7 text-muted sm:text-[15px]">
                    دكّاني يمنح متجرك رابطاً خاصاً ولوحة طلبات بسيطة تعمل من الهاتف.
                    إضافة المنتجات، ومشاركة الرابط، واستقبال الطلبات مرتّبة — بدون تصميم وبدون تعقيد.
                </p>

                <div class="mt-7 flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    @if ($selfServe)
                        <a href="{{ route('register') }}" class="btn-primary w-full px-6 py-3.5 text-sm sm:w-auto">
                            إنشاء متجر مجاني
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full px-6 py-3.5 text-sm sm:w-auto">تسجيل الدخول</a>
                    @endif
                    <a href="#how" class="btn-secondary w-full px-6 py-3.5 text-sm sm:w-auto">طريقة العمل</a>
                </div>

                <ul class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] font-bold text-muted">
                    <li class="flex items-center gap-1.5">
                        <svg class="size-4 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        {{ $trialDays }} أيام تجربة مجانية
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="size-4 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        بدون بطاقة بنكية
                    </li>
                    <li class="flex items-center gap-1.5">
                        <svg class="size-4 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        جاهز من الهاتف
                    </li>
                </ul>
            </div>

            {{-- Product mock --}}
            <div class="relative mx-auto w-full max-w-sm lg:max-w-none">
                <div class="absolute -inset-4 rounded-[2.5rem] bg-gradient-to-bl from-brand-soft/70 via-gold-soft/40 to-transparent blur-2xl" aria-hidden="true"></div>

                <div class="relative rounded-[2rem] border border-line/70 bg-surface p-4 shadow-lift sm:p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-brand font-display text-lg font-bold text-white">ح</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-ink">حلويات سارة</p>
                            <p class="mt-0.5 truncate text-[10px] text-muted" dir="ltr">dukkani.app/s/sara-sweets</p>
                        </div>
                        <span class="ms-auto rounded-full bg-sage-soft px-2.5 py-1 text-[10px] font-bold text-sage">مفتوح</span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2.5">
                        <div class="overflow-hidden rounded-2xl border border-line/60">
                            <div class="h-20 bg-gradient-to-br from-[#e8c9a8] to-[#c98a5e]"></div>
                            <div class="px-3 py-2">
                                <p class="text-[11px] font-bold text-ink">كيكة العسل</p>
                                <p class="mt-0.5 text-[10px] font-bold text-brand">12 د.أ</p>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-2xl border border-line/60">
                            <div class="h-20 bg-gradient-to-br from-[#d9c6e6] to-[#a982bd]"></div>
                            <div class="px-3 py-2">
                                <p class="text-[11px] font-bold text-ink">بوكس ضيافة</p>
                                <p class="mt-0.5 text-[10px] font-bold text-brand">25 د.أ</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-2">
                        <div class="flex items-center gap-2.5 rounded-2xl bg-canvas/70 px-3 py-2.5">
                            <span class="size-2 rounded-full bg-brand"></span>
                            <p class="text-[10px] font-bold text-ink">طلب جديد #1042</p>
                            <span class="ms-auto text-[10px] text-muted">قبل دقيقة</span>
                        </div>
                        <div class="flex items-center gap-2.5 rounded-2xl bg-canvas/70 px-3 py-2.5">
                            <span class="size-2 rounded-full bg-sage"></span>
                            <p class="text-[10px] font-bold text-ink">تم تأكيد الطلب #1041</p>
                            <span class="ms-auto text-[10px] text-muted">قبل ٨ دقائق</span>
                        </div>
                    </div>

                    <a href="#how" class="mt-3 flex items-center justify-center gap-1.5 rounded-2xl bg-brand-soft/70 px-3 py-2.5 text-[11px] font-bold text-brand-dark">
                        هكذا تبدو لوحتك
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Pain → relief --}}
    <section class="border-y border-line/60 bg-surface/50">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:py-14">
            <div>
                <h2 class="font-display text-2xl font-bold leading-snug text-ink sm:text-[1.75rem]">
                    كل طلب يبدأ برسالة…<br class="hidden sm:block"> وينتهي بفوضى؟
                </h2>
                <p class="mt-3 max-w-md text-sm leading-7 text-muted">
                    رسائل مبعثرة، أسماء مكررة، وطلبات تضيع بين المحادثات. دكّاني يرتّب كل هذا في مكان واحد،
                    ويوفّر الوقت لما يهم فعلاً: صناعة المنتج.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-line/70 bg-surface p-4">
                    <p class="text-[11px] font-bold text-muted">قبل</p>
                    <p class="mt-1 text-[12px] leading-6 text-ink-soft">طلبات مبعثرة بين واتساب وإنستغرام والملاحظات.</p>
                </div>
                <div class="rounded-2xl border border-line/70 bg-surface p-4">
                    <p class="text-[11px] font-bold text-muted">قبل</p>
                    <p class="mt-1 text-[12px] leading-6 text-ink-soft">«كم طلب اليوم؟» — لا أحد يعرف بالضبط.</p>
                </div>
                <div class="rounded-2xl border border-brand/20 bg-brand-soft/60 p-4">
                    <p class="text-[11px] font-bold text-brand-dark">مع دكّاني</p>
                    <p class="mt-1 text-[12px] leading-6 text-ink-soft">رابط واحد، طلبات مرقّمة، وحالة واضحة لكل طلب.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="scroll-mt-24">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.28em] text-brand">المزايا</p>
                <h2 class="mt-3 font-display text-2xl font-bold leading-snug text-ink sm:text-[2rem]">كل ما تحتاجه مشاريع المنزل — في مكان واحد</h2>
                <p class="mt-3 text-sm leading-7 text-muted">أدوات مصممة للبدء اليوم، لا بعد دورة تدريبية.</p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card p-5">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-soft text-brand-dark">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-ink">رابط متجر خاص</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">رابط واحد يُشارك على واتساب أو إنستغرام، ويفتح العملاء المتجر مباشرة.</p>
                </div>

                <div class="card p-5">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-sage-soft text-sage">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-ink">طلبات منظّمة</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">كل طلب يصل برقم وحالة وتفاصيل، بدل محادثة تطول ولا تنتهي.</p>
                </div>

                <div class="card p-5">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-gold-soft text-[#8a672c]">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-ink">واتساب جاهز</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">زر تواصل مباشر مع كل عميل، ورسالة تأكيد جاهزة بضغطة.</p>
                </div>

                <div class="card p-5">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-soft text-brand-dark">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-ink">تقارير بسيطة</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">إيرادات واضحة، وأكثر المنتجات مبيعاً، وأيام الذروة — بدون جداول معقّدة.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how" class="scroll-mt-24 border-y border-line/60 bg-surface/50">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.28em] text-brand">كيف يعمل</p>
                <h2 class="mt-3 font-display text-2xl font-bold leading-snug text-ink sm:text-[2rem]">من رسالة مبعثرة إلى طلب جاهز — بثلاث خطوات</h2>
            </div>

            <ol class="mt-8 grid gap-4 sm:grid-cols-3">
                <li class="relative rounded-2xl border border-line/70 bg-surface p-5">
                    <span class="flex size-9 items-center justify-center rounded-full bg-brand font-display text-sm font-bold text-white">١</span>
                    <h3 class="mt-4 text-sm font-bold text-ink">إنشاء المتجر</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">اسم المتجر، رقم واتساب، وكلمة مرور. أقل من دقيقة، وبدون بطاقة.</p>
                </li>
                <li class="relative rounded-2xl border border-line/70 bg-surface p-5">
                    <span class="flex size-9 items-center justify-center rounded-full bg-brand font-display text-sm font-bold text-white">٢</span>
                    <h3 class="mt-4 text-sm font-bold text-ink">إضافة المنتجات</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">صورة، اسم، وسعر. المنتجات تظهر فوراً على رابط المتجر.</p>
                </li>
                <li class="relative rounded-2xl border border-brand/25 bg-brand-soft/50 p-5">
                    <span class="flex size-9 items-center justify-center rounded-full bg-brand-dark font-display text-sm font-bold text-white">٣</span>
                    <h3 class="mt-4 text-sm font-bold text-ink">مشاركة الرابط واستقبال الطلبات</h3>
                    <p class="mt-1.5 text-[12px] leading-6 text-muted">نشر الرابط على واتساب، ومتابعة الطلبات من اللوحة على الهاتف.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Pricing --}}
    <section id="pricing" class="scroll-mt-24">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.28em] text-brand">الأسعار</p>
                <h2 class="mt-3 font-display text-2xl font-bold leading-snug text-ink sm:text-[2rem]">بدء مجاني، والدفع عندما تنمو الطلبات</h2>
                <p class="mt-3 text-sm leading-7 text-muted">بدون بطاقة، وبدون التزام. التجربة المجانية تبدأ من أول يوم.</p>
            </div>

            <div class="mt-8 grid gap-4 lg:grid-cols-2">
                <div class="card p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-display text-xl font-bold text-ink">المجانية</h3>
                        <span class="rounded-full bg-canvas px-3 py-1 text-[10px] font-bold text-muted">للبدء</span>
                    </div>
                    <p class="mt-3 font-display text-3xl font-bold text-ink">مجاناً</p>
                    <p class="mt-2 text-[12px] leading-6 text-muted">متجر كامل برابط خاص، مناسب لأول الطلبات.</p>
                    <ul class="mt-5 space-y-2.5 text-[12px] text-ink-soft">
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> حتى {{ $freeProductLimit }} منتجاً</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> حتى {{ $freeOrderLimit }} طلباً في الشهر</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> رابط متجر وزر واتساب</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> لوحة طلبات من الهاتف</li>
                    </ul>
                    @if ($selfServe)
                        <a href="{{ route('register') }}" class="btn-secondary mt-6 w-full py-3">بدء مجاني</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary mt-6 w-full py-3">تسجيل الدخول</a>
                    @endif
                </div>

                <div class="relative overflow-hidden rounded-[1.75rem] border border-brand/25 bg-gradient-to-bl from-brand-soft/80 via-surface to-gold-soft/40 p-6 shadow-soft sm:p-7">
                    <span class="absolute end-5 top-5 rounded-full bg-brand px-3 py-1 text-[10px] font-bold text-white">الأكثر اختياراً</span>
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-display text-xl font-bold text-ink">Starter</h3>
                    </div>
                    <p class="mt-3 font-display text-3xl font-bold text-ink">{{ $starterPrice }} <span class="font-sans text-sm font-medium text-muted">{{ $starterSymbol }} / شهرياً</span></p>
                    <p class="mt-2 text-[12px] leading-6 text-muted">للمتاجر التي كبرت طلباتها وتريد مساحة بلا حدود.</p>
                    <ul class="mt-5 space-y-2.5 text-[12px] text-ink-soft">
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> طلبات ومنتجات بلا حد</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> سجل الزبائن وأوسمتهم</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> التقارير والتحليلات</li>
                        <li class="flex items-center gap-2"><span class="text-sage">✓</span> دعم بالعربي عبر واتساب</li>
                    </ul>
                    @if ($selfServe)
                        <a href="{{ route('register') }}" class="btn-primary mt-6 w-full py-3">تجربة {{ $trialDays }} أيام مجاناً</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary mt-6 w-full py-3">تسجيل الدخول</a>
                    @endif
                    <p class="mt-3 text-center text-[10px] leading-5 text-muted">
                        الأسعار المحلية: {{ $localPrices['JOD'] }} د.أ (الأردن) · {{ $localPrices['ILS'] }} ₪ (فلسطين) · {{ $localPrices['EGP'] }} ج.م (مصر).
                        وتُفعّل الخطة يدوياً بعد الدفع عبر CliQ أو التحويل البنكي.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="scroll-mt-24 border-t border-line/60 bg-surface/50">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:py-20">
            <p class="text-[11px] font-bold uppercase tracking-[0.28em] text-brand">الأسئلة</p>
            <h2 class="mt-3 font-display text-2xl font-bold leading-snug text-ink sm:text-[2rem]">أسئلة قبل البدء</h2>

            <div class="mt-7 space-y-2.5">
                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        في أي الدول يتوفر دكّاني؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">
                        الأردن، فلسطين، سوريا، لبنان، مصر، السعودية، الإمارات، قطر، البحرين، الكويت، وعُمان.
                        التسجيل متاح من أي منها، والأسعار تُعرض بعملة المتجر المحلية أو بالدولار عند الحاجة.
                    </p>
                </details>

                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        هل أحتاج بطاقة بنكية للتسجيل؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">لا. التسجيل والتجربة المجانية بدون بطاقة. الدفع فقط عند الانتقال إلى خطة Starter.</p>
                </details>

                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        كيف يستلم العملاء طلباتهم؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">العميل يطلب من رابط المتجر، ويصل الطلب إلى اللوحة. التوصيل والدفع بين المتجر والعميل كما يتفقان.</p>
                </details>

                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        هل أحتاج موقعاً أو تصميمًا؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">لا. المتجر يُنشأ تلقائياً بتصميم جاهز ومتوافق مع الهاتف. الشعار والصورة يمكن إضافتهما في أي وقت.</p>
                </details>

                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        ماذا يحدث بعد انتهاء التجربة؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">ينتقل المتجر تلقائياً إلى الخطة المجانية بحدودها، ولا يُحذف أي منتج أو طلب. يمكنك الترقية في أي وقت.</p>
                </details>

                <details class="group rounded-2xl border border-line/70 bg-surface px-4 py-3.5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-ink">
                        بأي عملة تُحتسب الأسعار؟
                        <span class="text-brand transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-2.5 text-[12px] leading-6 text-muted">
                        أسعار المنتجات بعملة المتجر المحلية. اشتراك Starter يُعرض بعملة المتجر عند الترقية،
                        أو بالدولار الأمريكي للعملات التي لا تتوفر لها أسعار محلية.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
        <div class="relative overflow-hidden rounded-[2rem] bg-ink px-6 py-12 text-center sm:px-10 sm:py-16">
            <div class="absolute inset-0 pattern-dots opacity-10" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-xl">
                <h2 class="font-display text-2xl font-bold leading-snug text-white sm:text-[2rem]">متجرك جاهز قبل ما يبرد الشاي</h2>
                <p class="mt-3 text-sm leading-7 text-white/70">
                    دكّاني لأصحاب المشاريع المنزلية الذين رتّبوا طلباتهم. بدء مجاني، والقرار لاحقاً.
                </p>
                <div class="mt-7 flex flex-col items-center justify-center gap-2.5 sm:flex-row">
                    @if ($selfServe)
                        <a href="{{ route('register') }}" class="btn-primary w-full px-6 py-3.5 sm:w-auto">إنشاء متجر مجاني</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full px-6 py-3.5 sm:w-auto">تسجيل الدخول</a>
                    @endif
                    @if ($supportLink)
                        <a href="{{ $supportLink }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/20 bg-white/10 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/15 sm:w-auto">
                            سؤال عبر واتساب
                        </a>
                    @endif
                </div>
                <p class="mt-4 text-[10px] text-white/45">
                    بإنشاء المتجر تكون الموافقة على
                    <a href="{{ route('terms') }}" class="underline underline-offset-2 hover:text-white/70">شروط الاستخدام</a>
                    و
                    <a href="{{ route('privacy') }}" class="underline underline-offset-2 hover:text-white/70">سياسة الخصوصية</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
