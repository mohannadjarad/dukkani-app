@php
    $story = collect(explode("\n\n", (string) $store->description))
        ->map(fn ($paragraph) => trim($paragraph))
        ->filter()
        ->values();

    $heroProduct = $featured->first();
    $today = $store->todayHours();
    $isOpen = $store->isOpenNow();
    $services = [
        ['توصيل سريع', $store->delivery_enabled ? 'داخل '.$store->city : 'استلام من المتجر', 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
        ['مخزون محدّث', 'الكميات تظهر مباشرة', 'M20.25 7.5 12 3.75 3.75 7.5m16.5 0-8.25 3.75m8.25-3.75v9L12 20.25m8.25-12.75L12 11.25m0 9L3.75 16.5v-9M12 11.25 3.75 7.5'],
        ['دفع مرن', 'نقداً عند الاستلام', 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z'],
        ['دعم مباشر', 'على واتساب', 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155'],
    ];
@endphp

{{-- Utility hero: search-first, compact, and information-dense. --}}
<section class="border-b border-line/70 bg-surface">
    <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8 sm:py-12">
        <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:gap-12">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1.5 text-[10px] font-bold text-brand-dark">
                        <span class="size-1.5 rounded-full bg-brand"></span>
                        متجر من {{ $store->city }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-canvas px-3 py-1.5 text-[10px] font-bold {{ $isOpen ? 'text-sage' : 'text-muted' }}">
                        <span class="size-1.5 rounded-full {{ $isOpen ? 'bg-sage' : 'bg-muted/50' }}"></span>
                        {{ $isOpen ? 'نستقبل الطلبات' : 'مغلق حالياً' }}
                    </span>
                </div>

                <h1 class="mt-5 max-w-xl font-display text-[2.4rem] font-bold leading-[1.25] text-ink text-balance sm:text-[3.1rem]">
                    {{ $store->tagline }}
                </h1>

                @if ($story->isNotEmpty())
                    <p class="mt-4 max-w-lg text-sm leading-7 text-muted">{{ $story->first() }}</p>
                @endif

                <form method="GET" action="{{ route('storefront.menu', $store) }}" class="mt-6 flex max-w-xl flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute inset-y-0 start-4 flex items-center text-muted/50">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        </span>
                        <input type="search" name="q" placeholder="ابحث عن منتج في المتجر…" aria-label="بحث في المتجر" class="input py-3.5 ps-11">
                    </div>
                    <button class="btn-primary shrink-0 px-6">بحث</button>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted/60">الأقسام:</span>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $category->id]) }}" class="rounded-full border border-line bg-elevated px-3 py-1.5 text-[10px] font-bold text-ink-soft transition hover:border-brand/30 hover:text-brand">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-[2rem] border border-line bg-canvas shadow-[var(--shadow-soft)]">
                    <x-store-cover :store="$store" :alt="'غلاف '.$store->name" class="aspect-[4/3] w-full" />
                </div>

                <div class="absolute -bottom-4 start-4 flex items-center gap-3 rounded-2xl border border-line bg-surface px-4 py-3 shadow-[var(--shadow-lift)]">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-brand-soft text-brand">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/></svg>
                    </span>
                    <span>
                        <span class="block font-display text-lg font-bold leading-none text-ink">{{ $productCount }}</span>
                        <span class="mt-1 block text-[9px] text-muted">منتج متاح الآن</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ($services as [$title, $body, $icon])
                <div class="flex items-start gap-3 rounded-2xl border border-line/70 bg-canvas/60 p-3.5">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-surface text-brand ring-1 ring-line/70">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    </span>
                    <span>
                        <span class="block text-[11px] font-bold text-ink">{{ $title }}</span>
                        <span class="mt-0.5 block text-[9px] text-muted">{{ $body }}</span>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if ($categories->isNotEmpty())
    <section class="mx-auto max-w-6xl px-5 pt-12 sm:px-8 sm:pt-14">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">أقسام المتجر</p>
                <h2 class="mt-2 font-display text-2xl font-bold text-ink sm:text-[1.8rem]">تسوّق حسب القسم</h2>
            </div>
            <a href="{{ route('storefront.menu', $store) }}" class="hidden items-center gap-1 text-[11px] font-bold text-brand transition hover:gap-2 sm:flex">
                عرض الكل
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
            </a>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $category->id]) }}"
                   class="group flex items-center gap-3 rounded-2xl border border-line/80 bg-surface p-4 transition hover:border-brand/30 hover:shadow-[var(--shadow-soft)]">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-canvas text-brand transition group-hover:bg-brand group-hover:text-white">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $store->type()->icon() }}"/></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-xs font-bold text-ink">{{ $category->name }}</span>
                        <span class="mt-0.5 block text-[9px] text-muted">{{ $category->products_count }} منتج</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endif

@if ($featured->isNotEmpty())
    <section class="mx-auto max-w-6xl px-5 pt-12 sm:px-8 sm:pt-14">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">اختيارات المتجر</p>
                <h2 class="mt-2 font-display text-2xl font-bold text-ink sm:text-[1.8rem]">الأكثر طلباً الآن</h2>
                <p class="mt-1.5 text-[11px] text-muted">منتجات جاهزة من المخزون، تُجهّز وتُشحن بعد التأكيد.</p>
            </div>
            <a href="{{ route('storefront.menu', $store) }}" class="hidden items-center gap-1 text-[11px] font-bold text-brand transition hover:gap-2 sm:flex">
                كل المنتجات
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
            </a>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured as $product)
                <x-storefront.product-card :$product :$store />
            @endforeach
        </div>
    </section>
@endif

<section id="about" class="mx-auto mt-14 max-w-6xl px-5 sm:px-8 sm:mt-16">
    <div class="grid items-center gap-8 rounded-[2.5rem] border border-line/80 bg-surface p-5 sm:p-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
        <div class="relative overflow-hidden rounded-[2rem]">
            <x-store-cover :store="$store" :alt="'داخل متجر '.$store->name" class="h-[22rem] w-full sm:h-[26rem]" />
        </div>

        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">عن المتجر</p>
            <h2 class="mt-2 max-w-md font-display text-[1.8rem] font-bold leading-snug text-ink text-balance">منتجات عملية، ومخزون واضح، وطلب بسيط.</h2>
            <div class="mt-4 space-y-3 text-sm leading-7 text-muted">
                @forelse ($story as $paragraph)
                    <p>{{ $paragraph }}</p>
                @empty
                    <p>منتجات متنوعة جاهزة للشحن أو الاستلام، مع مخزون محدّث بعد كل طلب.</p>
                @endforelse
            </div>

            <dl class="mt-6 grid grid-cols-3 gap-3 border-t border-line pt-5">
                <div>
                    <dt class="text-[9px] text-muted">التجهيز</dt>
                    <dd class="mt-1 text-sm font-bold text-ink">{{ $store->lead_time_hours }} ساعة</dd>
                </div>
                <div>
                    <dt class="text-[9px] text-muted">{{ $store->delivery_enabled ? 'التوصيل' : 'الاستلام' }}</dt>
                    <dd class="mt-1 text-sm font-bold text-ink">{{ $store->delivery_enabled ? \App\Support\Money::format($store->delivery_fee_fils) : 'من المتجر' }}</dd>
                </div>
                <div>
                    <dt class="text-[9px] text-muted">اليوم</dt>
                    <dd class="mt-1 text-xs font-bold text-ink" dir="ltr">{{ $today?->label() ?? 'مغلق' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('storefront.menu', $store) }}" class="btn-primary">{{ $store->catalogCta() }}</a>
                <a href="{{ $store->whatsappLink('مرحباً، عندي استفسار عن منتج أو طلب كمية.') }}" target="_blank" rel="noopener" class="btn-secondary">استفسار سريع</a>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto mt-12 max-w-6xl px-5 pb-2 sm:px-8">
    <div class="flex flex-col items-start justify-between gap-5 rounded-[2rem] bg-gradient-to-l from-brand-soft via-surface to-gold-soft/50 p-6 sm:flex-row sm:items-center sm:p-8">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">طلبات خاصة أو كميات؟</p>
            <h2 class="mt-2 max-w-lg font-display text-xl font-bold leading-snug text-ink sm:text-2xl">محتاج منتجاً غير معروض أو كمية أكبر؟ كلمنا.</h2>
            <p class="mt-1.5 text-[11px] text-muted">نجهّز الطلبات الخاصة والكميات حسب توفر المخزون.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <a href="{{ $store->whatsappLink('مرحباً، أحتاج منتجاً أو كمية خاصة.') }}" target="_blank" rel="noopener" class="btn-primary">تواصل عبر واتساب</a>
            <a href="{{ route('storefront.menu', $store) }}" class="btn-secondary">{{ $store->catalogLabel() }}</a>
        </div>
    </div>
</section>
