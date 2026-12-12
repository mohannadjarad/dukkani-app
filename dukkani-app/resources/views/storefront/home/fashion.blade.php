@php
    $story = collect(explode("\n\n", (string) $store->description))
        ->map(fn ($paragraph) => trim($paragraph))
        ->filter()
        ->values();

    $heroProduct = $featured->first();
    $listProducts = $featured->skip(1)->take(3);
    $gridProducts = $featured->skip(4);
    $today = $store->todayHours();
    $isOpen = $store->isOpenNow();
@endphp

{{-- Editorial hero: large type, arched cover, no dark food-style order card. --}}
<section class="relative overflow-hidden">
    <div class="pointer-events-none absolute -top-10 start-1/2 -translate-x-1/2 select-none font-display text-[9rem] font-bold uppercase leading-none tracking-[0.18em] text-brand/[0.045] sm:text-[14rem]">
        Atelier
    </div>

    <div class="relative mx-auto grid max-w-6xl gap-12 px-5 pb-16 pt-10 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-16 lg:pb-24 lg:pt-16">
        <div>
            <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.22em] text-brand">
                <span class="h-px w-9 bg-brand/45"></span>
                تشكيلة {{ $store->name }} — {{ $store->city }}
            </p>

            <h1 class="mt-6 max-w-xl font-display text-[2.7rem] font-bold leading-[1.22] text-ink text-balance sm:text-[3.8rem]">
                {{ $store->tagline }}
            </h1>

            @if ($story->isNotEmpty())
                <p class="mt-6 max-w-md text-sm leading-8 text-muted">{{ $story->first() }}</p>
            @endif

            <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="{{ route('storefront.menu', $store) }}" class="btn-primary px-7 py-3.5">
                    {{ $store->catalogCta() }}
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                </a>
                <a href="{{ $store->whatsappLink('مرحباً، أحتاج مساعدة في اختيار المقاس أو التنسيق.') }}" target="_blank" rel="noopener" class="group inline-flex items-center gap-2 text-sm font-bold text-ink-soft transition hover:text-brand">
                    استشارة تنسيق
                    <span class="flex size-8 items-center justify-center rounded-full border border-line transition group-hover:border-brand/40 group-hover:bg-brand-soft">
                        <svg class="size-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </span>
                </a>
            </div>

            <dl class="mt-11 grid max-w-md grid-cols-3 gap-5 border-t border-line pt-6">
                <div>
                    <dt class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted/70">القطع</dt>
                    <dd class="mt-1 font-display text-2xl font-bold text-ink">{{ $productCount }}</dd>
                </div>
                <div>
                    <dt class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted/70">التجهيز</dt>
                    <dd class="mt-1 font-display text-2xl font-bold text-ink">{{ $store->lead_time_hours }}<span class="ms-1 text-[10px] font-sans font-bold text-muted">ساعة</span></dd>
                </div>
                <div>
                    <dt class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted/70">الاستلام</dt>
                    <dd class="mt-1 font-display text-2xl font-bold text-ink">{{ $store->delivery_enabled ? 'توصيل' : 'من المتجر' }}</dd>
                </div>
            </dl>
        </div>

        <div class="relative">
            <div class="absolute -start-4 -top-4 hidden h-full w-full rounded-[10rem_10rem_2.5rem_2.5rem] border border-brand/25 sm:block"></div>
            <div class="relative overflow-hidden rounded-[10rem_10rem_2.5rem_2.5rem] bg-brand-soft shadow-[var(--shadow-lift)]">
                <x-store-cover :store="$store" :alt="'غلاف '.$store->name" class="aspect-[4/5] w-full sm:aspect-[5/6]" />
                <div class="absolute inset-0 bg-gradient-to-t from-night/55 via-night/5 to-transparent"></div>

                <div class="absolute inset-x-5 bottom-5 flex items-end justify-between gap-3">
                    <div class="max-w-[14rem] rounded-2xl border border-white/25 bg-surface/95 p-3.5 backdrop-blur">
                        <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-brand">وصل حديثاً</p>
                        <p class="mt-1 line-clamp-1 text-sm font-bold text-ink">{{ $heroProduct?->name ?? 'تشكيلة الموسم' }}</p>
                        @if ($heroProduct)
                            <p class="mt-0.5 text-[10px] text-muted">{{ $heroProduct->priceFormatted() }}</p>
                        @endif
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-night/55 px-3 py-1.5 text-[9px] font-bold text-white backdrop-blur">
                        <span class="size-1.5 rounded-full {{ $isOpen ? 'bg-emerald-300' : 'bg-white/50' }}"></span>
                        {{ $isOpen ? 'مفتوح الآن' : 'مغلق حالياً' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Thin values strip --}}
<section class="border-y border-line/70 bg-surface/70">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-8 gap-y-3 px-5 py-4 text-[10px] font-bold tracking-[0.12em] text-muted sm:px-8">
        @foreach (['قطع مختارة بعناية', 'مقاسات وخيارات واضحة', 'تغليف أنيق', 'دفع عند الاستلام'] as $line)
            <span class="flex items-center gap-2"><span class="size-1 rounded-full bg-gold"></span>{{ $line }}</span>
        @endforeach
    </div>
</section>

@if ($categories->isNotEmpty())
    <section class="mx-auto max-w-6xl px-5 pt-14 sm:px-8 sm:pt-16">
        <div class="flex items-end justify-between gap-4 border-b border-line pb-5">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">فهرس التشكيلة</p>
                <h2 class="mt-2 font-display text-[1.8rem] font-bold text-ink sm:text-3xl">اختاري من أين تبدئين</h2>
            </div>
            <a href="{{ route('storefront.menu', $store) }}" class="hidden items-center gap-1 text-[11px] font-bold text-brand transition hover:gap-2 sm:flex">
                كل المنتجات
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
            </a>
        </div>

        <div class="divide-y divide-line/70">
            @foreach ($categories as $category)
                <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $category->id]) }}"
                   class="group flex items-center gap-5 py-5 transition hover:px-2">
                    <span class="w-8 shrink-0 font-display text-lg text-muted/40">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-display text-xl font-bold text-ink transition group-hover:text-brand">{{ $category->name }}</p>
                        <p class="mt-0.5 text-[10px] text-muted">{{ $category->products_count }} قطعة</p>
                    </div>
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full border border-line text-brand transition group-hover:border-brand group-hover:bg-brand group-hover:text-white">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endif

@if ($featured->isNotEmpty())
    <section class="mx-auto max-w-6xl px-5 pt-14 sm:px-8 sm:pt-16">
        <div class="grid gap-5 lg:grid-cols-[0.82fr_1.18fr]">
            <div class="flex flex-col justify-between rounded-[2.5rem] bg-brand-soft/75 p-6 sm:p-8">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">مختارات المحرر</p>
                    <h2 class="mt-3 max-w-xs font-display text-[1.8rem] font-bold leading-snug text-ink sm:text-[2rem]">قطع تستحق أن تُرى عن قرب</h2>
                    <p class="mt-3 text-[11px] leading-6 text-muted">اختياراتنا لهذا الأسبوع من التشكيلة الجاهزة — كل قطعة بكمية محدودة.</p>
                </div>

                <div class="mt-8">
                    @foreach ($listProducts as $product)
                        <a href="{{ route('storefront.product', [$store, $product]) }}" class="group flex items-center gap-3 border-t border-brand/15 py-3.5">
                            <span class="w-5 shrink-0 text-[9px] font-bold text-brand/60">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="min-w-0 flex-1 truncate text-xs font-bold text-ink-soft transition group-hover:text-brand">{{ $product->name }}</span>
                            <span class="shrink-0 text-[10px] font-bold text-muted">{{ $product->priceFormatted() }}</span>
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('storefront.menu', $store) }}" class="mt-5 inline-flex items-center gap-2 text-[11px] font-bold text-brand transition hover:gap-3">
                    تصفّحي كل القطع
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                </a>
            </div>

            @if ($heroProduct)
                <a href="{{ route('storefront.product', [$store, $heroProduct]) }}" class="group relative flex min-h-[26rem] flex-col justify-end overflow-hidden rounded-[2.5rem] bg-night p-6 shadow-[var(--shadow-lift)] sm:min-h-[32rem] sm:p-8">
                    <x-product-thumb :product="$heroProduct" size="large" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-[1.04]" />
                    <div class="absolute inset-0 bg-gradient-to-t from-night/95 via-night/35 to-night/5"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-white/15 px-3 py-1 text-[9px] font-bold text-white backdrop-blur">{{ $heroProduct->category?->name ?? 'مختارة' }}</span>
                            @if ($heroProduct->isSoldOut())
                                <span class="rounded-full bg-danger px-3 py-1 text-[9px] font-bold text-white">نفدت الكمية</span>
                            @elseif ($heroProduct->isLowStock())
                                <span class="rounded-full bg-gold-soft px-3 py-1 text-[9px] font-bold text-gold-ink">باقي {{ $heroProduct->stock_quantity }} فقط</span>
                            @endif
                        </div>
                        <h3 class="mt-3 max-w-md font-display text-[1.9rem] font-bold leading-tight text-white sm:text-4xl">{{ $heroProduct->name }}</h3>
                        <p class="mt-2 line-clamp-2 max-w-md text-xs leading-6 text-white/65">{{ $heroProduct->description }}</p>
                        <div class="mt-6 flex items-center justify-between border-t border-white/15 pt-4">
                            <span class="text-sm font-bold text-white">{{ $heroProduct->priceFormatted() }}</span>
                            <span class="flex items-center gap-2 rounded-full bg-white px-4 py-2 text-[11px] font-bold text-night transition group-hover:gap-3">
                                اكتشفي القطعة
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
            @endif
        </div>

        @if ($gridProducts->isNotEmpty())
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($gridProducts as $product)
                    <x-storefront.product-card :$product :$store />
                @endforeach
            </div>
        @endif
    </section>
@endif

{{-- Story: the quote and the owner's words sit on a light editorial spread. --}}
<section id="about" class="mx-auto mt-16 max-w-6xl px-5 sm:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:gap-14">
        <div class="relative">
            <div class="overflow-hidden rounded-[2.5rem]">
                <x-store-cover :store="$store" :alt="'داخل متجر '.$store->name" class="h-[25rem] w-full sm:h-[30rem]" />
            </div>
            <div class="absolute -bottom-5 start-5 max-w-[16rem] rounded-3xl border border-line bg-surface p-4 shadow-[var(--shadow-lift)]">
                <p class="font-display text-base font-bold leading-relaxed text-ink">«القطعة الصح تخلّيك تحسّ حالك أنت — مش بس ترند.»</p>
                <p class="mt-2 text-[9px] font-bold text-brand">{{ $store->owner?->name ?? $store->name }}</p>
            </div>
        </div>

        <div class="pt-5 lg:pt-0">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">حكايتنا</p>
            <h2 class="mt-3 max-w-md font-display text-[1.9rem] font-bold leading-snug text-ink text-balance">من قلب {{ $store->city }}، إلى بابك.</h2>
            <div class="mt-5 space-y-3 text-sm leading-8 text-muted">
                @forelse ($story as $paragraph)
                    <p>{{ $paragraph }}</p>
                @empty
                    <p>تشكيلة مختارة بعناية، جاهزة للشحن بعد تأكيد طلبك.</p>
                @endforelse
            </div>

            <div class="mt-7 flex flex-wrap gap-2">
                <a href="{{ route('storefront.menu', $store) }}" class="btn-primary">{{ $store->catalogCta() }}</a>
                <a href="{{ $store->whatsappLink('مرحباً، أود الاستفسار عن المقاسات والتوصيل.') }}" target="_blank" rel="noopener" class="btn-secondary">اسألي عن المقاس</a>
            </div>
        </div>
    </div>
</section>

{{-- Closing: a quiet, typographic CTA instead of the bakery's filled panel. --}}
<section class="mx-auto mt-16 max-w-6xl px-5 sm:px-8">
    <div class="border-t border-line pt-10 pb-2 text-center">
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brand">هل تحتاجين تنسيقاً كاملاً؟</p>
        <h2 class="mx-auto mt-3 max-w-xl font-display text-[1.9rem] font-bold leading-snug text-ink text-balance sm:text-[2.4rem]">نساعدك في اختيار المقاس أو تنسيق كامل.</h2>
        <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-muted">مقاس غير متوفر، كمية لمناسبة، أو تنسيق خاص — أرسلي لنا التفاصيل على واتساب.</p>
        <a href="{{ $store->whatsappLink('مرحباً، أحتاج تنسيقاً كاملاً أو مقاساً معيناً.') }}" target="_blank" rel="noopener" class="btn-primary mt-6">تحدّثي معنا على واتساب</a>
    </div>
</section>
