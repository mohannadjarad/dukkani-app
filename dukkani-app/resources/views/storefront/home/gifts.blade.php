@php
    $story = collect(explode("\n\n", (string) $store->description))
        ->map(fn ($paragraph) => trim($paragraph))
        ->filter()
        ->values();

    $heroGift = $featured->first();
    $otherGifts = $featured->skip(1);
    $occasions = ['عيد ميلاد', 'زفاف', 'مولود جديد', 'شكر وتقدير', 'هدايا شركات'];
    $steps = [
        ['١', 'اختاري المناسبة', 'تصفّحي التصنيفات والبوكسات الجاهزة، أو ابدئي من الهدية نفسها.'],
        ['٢', 'أضيفي لمساتك', 'اختاري التغليف أو البطاقة، واكتبي ملاحظاتك في خطوة الطلب.'],
        ['٣', 'نغلّفها ونوصلها', 'نجهّز الهدية ونغلّفها بعناية، ثم ننسّق التوصيل معك على واتساب.'],
    ];
@endphp

{{-- Centered celebration hero with a wide gift-card cover. --}}
<section class="relative overflow-hidden">
    <div class="pointer-events-none absolute -start-16 top-24 size-56 rounded-full bg-gold/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -end-20 top-10 size-72 rounded-full bg-brand/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-4xl px-5 pt-12 text-center sm:px-8 sm:pt-16">
        <span class="inline-flex items-center gap-2 rounded-full border border-gold/35 bg-gold-soft px-4 py-1.5 text-[10px] font-bold text-gold-ink">
            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H4.5a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m-8.25 3.75h16.5"/></svg>
            هدايا تُغلّف بعناية في {{ $store->city }}
        </span>

        <h1 class="mx-auto mt-6 max-w-2xl font-display text-[2.6rem] font-bold leading-[1.28] text-ink text-balance sm:text-[3.6rem]">
            {{ $store->tagline }}
        </h1>

        @if ($story->isNotEmpty())
            <p class="mx-auto mt-5 max-w-xl text-sm leading-8 text-muted">{{ $story->first() }}</p>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('storefront.menu', $store) }}" class="btn-primary px-7 py-3.5">
                {{ $store->catalogCta() }}
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
            </a>
            <a href="{{ $store->whatsappLink('مرحباً، أبحث عن هدية مناسبة وأحتاج مساعدة.') }}" target="_blank" rel="noopener" class="btn-secondary">اسألي عن هدية</a>
        </div>

        <div class="mt-7 flex flex-wrap justify-center gap-2">
            @foreach ($occasions as $occasion)
                <a href="{{ route('storefront.menu', $store) }}" class="rounded-full border border-line bg-surface px-3.5 py-1.5 text-[10px] font-bold text-ink-soft transition hover:border-brand/30 hover:bg-brand-soft hover:text-brand-dark">
                    {{ $occasion }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="mx-auto mt-10 max-w-6xl px-5 sm:px-8">
        <div class="relative overflow-hidden rounded-[3rem] border-[6px] border-surface bg-brand-soft shadow-[var(--shadow-lift)]">
            <x-store-cover :store="$store" :alt="'غلاف '.$store->name" class="h-[18rem] w-full sm:h-[26rem]" />
            <div class="absolute inset-0 bg-gradient-to-t from-night/45 via-night/5 to-transparent"></div>

            @if ($heroGift)
                <a href="{{ route('storefront.product', [$store, $heroGift]) }}" class="group absolute inset-x-4 bottom-4 flex items-center gap-3 rounded-[1.6rem] border border-white/25 bg-surface/95 p-3 backdrop-blur transition hover:bg-surface sm:inset-x-6 sm:bottom-6 sm:max-w-sm sm:gap-4 sm:p-4">
                    <span class="relative size-16 shrink-0 overflow-hidden rounded-2xl bg-canvas sm:size-20">
                        <x-product-thumb :product="$heroGift" class="size-full object-cover transition duration-500 group-hover:scale-105" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-[0.18em] text-brand">بوكس الشهر</span>
                        <span class="mt-1 block truncate text-sm font-bold text-ink">{{ $heroGift->name }}</span>
                        <span class="mt-1 flex items-center gap-2 text-[10px] text-muted">
                            {{ $heroGift->priceFormatted() }}
                            <span class="size-1 rounded-full bg-gold"></span>
                            جاهز للتسليم
                        </span>
                    </span>
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand text-white">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    </span>
                </a>
            @endif

            <span class="absolute -end-3 -top-3 flex size-20 rotate-6 items-center justify-center rounded-full border-4 border-surface bg-gold text-center text-[9px] font-bold leading-tight text-white shadow-[var(--shadow-soft)] sm:size-24">
                تغليف<br>أنيق
            </span>
        </div>
    </div>
</section>

@if ($categories->isNotEmpty())
    <section class="mx-auto mt-14 max-w-6xl px-5 sm:mt-16 sm:px-8">
        <div class="flex flex-col items-center text-center">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">تصنيفات الهدايا</p>
            <h2 class="mt-2 font-display text-[1.9rem] font-bold text-ink sm:text-3xl">لكل مناسبة، بوكس يليق فيها</h2>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                @php
                    $tone = match ($loop->index % 3) {
                        0 => 'bg-brand-soft/80 text-brand-dark',
                        1 => 'bg-gold-soft/80 text-gold-ink',
                        default => 'bg-sage-soft/80 text-sage',
                    };
                @endphp
                <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $category->id]) }}"
                   class="group relative overflow-hidden rounded-[2.2rem] border border-line/60 bg-surface p-6 transition hover:-translate-y-1 hover:shadow-[var(--shadow-lift)]">
                    <span class="absolute -end-5 -top-5 size-24 rounded-full {{ $tone }} opacity-70"></span>
                    <div class="relative">
                        <span class="flex size-11 items-center justify-center rounded-2xl {{ $tone }}">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $store->type()->icon() }}"/></svg>
                        </span>
                        <p class="mt-8 font-display text-xl font-bold text-ink">{{ $category->name }}</p>
                        <p class="mt-1 text-[10px] text-muted">{{ $category->products_count }} هدية جاهزة</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-[10px] font-bold text-brand transition group-hover:gap-2.5">
                            تصفّحي القسم
                            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif

@if ($featured->isNotEmpty())
    <section class="mx-auto mt-14 max-w-6xl px-5 sm:mt-16 sm:px-8">
        <div class="flex flex-col items-center text-center">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">مغلّفة وجاهزة</p>
            <h2 class="mt-2 font-display text-[1.9rem] font-bold text-ink sm:text-3xl">بوكسات وهدايا تفرح من يستلمها</h2>
            <p class="mt-2 max-w-md text-[11px] leading-6 text-muted">اختيارات جاهزة من المخزون، مع خيار تغليف وبطاقة إهداء.</p>
        </div>

        @if ($heroGift)
            <a href="{{ route('storefront.product', [$store, $heroGift]) }}" class="group mt-7 grid overflow-hidden rounded-[2.5rem] border border-line/80 bg-surface shadow-[var(--shadow-soft)] transition hover:shadow-[var(--shadow-lift)] lg:grid-cols-[0.9fr_1.1fr]">
                <div class="relative min-h-[17rem] overflow-hidden bg-canvas lg:min-h-full">
                    <x-product-thumb :product="$heroGift" size="large" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-[1.03]" />
                    <span class="absolute start-4 top-4 rounded-full bg-gold px-3 py-1 text-[9px] font-bold text-white shadow-sm">هدية مميزة</span>
                </div>
                <div class="flex flex-col justify-center p-6 sm:p-9">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">{{ $heroGift->category?->name ?? 'من تشكيلتنا' }}</p>
                    <h3 class="mt-2 font-display text-[1.7rem] font-bold leading-snug text-ink sm:text-[2rem]">{{ $heroGift->name }}</h3>
                    <p class="mt-3 max-w-md text-xs leading-6 text-muted">{{ $heroGift->description }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        <span class="font-display text-xl font-bold text-brand">{{ $heroGift->priceFormatted() }}</span>
                        <span class="h-4 w-px bg-line"></span>
                        <span class="text-[10px] text-muted">جاهزة للتغليف والتسليم</span>
                    </div>
                    <span class="mt-6 inline-flex w-fit items-center gap-2 rounded-full bg-brand px-5 py-3 text-xs font-bold text-white transition group-hover:gap-3">
                        أضيفيها للسلة
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    </span>
                </div>
            </a>
        @endif

        @if ($otherGifts->isNotEmpty())
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($otherGifts as $product)
                    <x-storefront.product-card :$product :$store />
                @endforeach
            </div>
        @endif
    </section>
@endif

{{-- Gifting steps on a soft band with a dashed gold line. --}}
<section class="mt-16 bg-brand-soft/45 py-14">
    <div class="mx-auto max-w-6xl px-5 sm:px-8">
        <div class="mx-auto max-w-lg text-center">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">كيف تطلبين هدية؟</p>
            <h2 class="mt-2 font-display text-[1.9rem] font-bold text-ink sm:text-3xl">ثلاث خطوات، والهدية في طريقها</h2>
        </div>

        <div class="relative mt-10 grid gap-5 sm:grid-cols-3">
            <div class="pointer-events-none absolute inset-x-16 top-7 hidden border-t border-dashed border-gold/50 sm:block"></div>
            @foreach ($steps as [$number, $title, $body])
                <div class="relative rounded-[2rem] border border-line/70 bg-surface p-6">
                    <span class="relative flex size-11 items-center justify-center rounded-full bg-gold font-display text-base font-bold text-white">{{ $number }}</span>
                    <p class="mt-5 text-sm font-bold text-ink">{{ $title }}</p>
                    <p class="mt-2 text-[11px] leading-6 text-muted">{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="about" class="mx-auto mt-16 max-w-6xl px-5 sm:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand">لماذا {{ $store->name }}؟</p>
            <h2 class="mt-3 max-w-md font-display text-[1.9rem] font-bold leading-snug text-ink text-balance">نهتم بالتفاصيل، من أول بطاقة لآخر شريط.</h2>
            <div class="mt-5 space-y-3 text-sm leading-8 text-muted">
                @forelse ($story as $paragraph)
                    <p>{{ $paragraph }}</p>
                @empty
                    <p>هدايا وبوكسات مناسبات جاهزة للتسليم، مع تغليف أنيق وبطاقة إهداء.</p>
                @endforelse
            </div>

            <div class="mt-7 grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-surface p-4 ring-1 ring-line/70">
                    <p class="font-display text-2xl font-bold text-brand">{{ $productCount }}</p>
                    <p class="mt-1 text-[9px] text-muted">هدية جاهزة</p>
                </div>
                <div class="rounded-2xl bg-surface p-4 ring-1 ring-line/70">
                    <p class="font-display text-2xl font-bold text-brand">{{ $store->lead_time_hours }}</p>
                    <p class="mt-1 text-[9px] text-muted">ساعة تجهيز</p>
                </div>
                <div class="rounded-2xl bg-surface p-4 ring-1 ring-line/70">
                    <p class="font-display text-2xl font-bold text-brand">+{{ $store->delivery_enabled ? 'توصيل' : 'استلام' }}</p>
                    <p class="mt-1 text-[9px] text-muted">{{ $store->city }}</p>
                </div>
            </div>

            <a href="{{ route('storefront.menu', $store) }}" class="btn-primary mt-6">{{ $store->catalogCta() }}</a>
        </div>

        <div class="relative">
            <div class="overflow-hidden rounded-[3rem] border-[6px] border-surface bg-brand-soft shadow-[var(--shadow-soft)]">
                <x-store-cover :store="$store" :alt="'داخل متجر '.$store->name" class="h-[25rem] w-full sm:h-[30rem]" />
            </div>
            <div class="absolute -bottom-5 end-5 max-w-[15rem] rounded-3xl bg-night p-4 text-white shadow-[var(--shadow-lift)]">
                <p class="font-display text-base font-bold leading-relaxed">«أجمل هدية هي اللي مكتوب فيها اسم الشخص اللي بتحبه.»</p>
                <p class="mt-2 text-[9px] font-bold text-gold">{{ $store->owner?->name ?? $store->name }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Corporate gifting is the gift shop's natural high-value CTA. --}}
<section class="mx-auto mt-16 max-w-6xl px-5 pb-2 sm:px-8">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-night p-7 text-white sm:p-10">
        <div class="pointer-events-none absolute -end-14 -top-14 size-56 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute end-20 top-10 size-24 rounded-full border border-gold/25"></div>
        <div class="pointer-events-none absolute -bottom-16 start-1/4 size-48 rounded-full bg-brand/25 blur-3xl"></div>

        <div class="relative flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gold">هدايا الشركات والمناسبات</p>
                <h2 class="mt-2 max-w-lg font-display text-[1.8rem] font-bold leading-snug sm:text-[2.2rem]">بوكسات بالجملة، بتغليف يليق باسم شركتك.</h2>
                <p class="mt-2 max-w-md text-[11px] leading-6 text-white/60">أخبرينا بالمناسبة والعدد، ونرتّب لك بوكسات متجانسة مع بطاقات مخصصة.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ $store->whatsappLink('مرحباً، أود ترتيب هدايا شركات بالجملة.') }}" target="_blank" rel="noopener" class="btn-primary bg-gold text-night hover:bg-gold/90">اطلبي عرضاً</a>
                <a href="{{ route('storefront.menu', $store) }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">تصفّحي الهدايا</a>
            </div>
        </div>
    </div>
</section>
