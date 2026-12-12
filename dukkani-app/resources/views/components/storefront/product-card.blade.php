@props(['product', 'store'])

@php
    $type = $store->type();
    $isFood = $type === \App\Enums\StoreType::Food;
    $isFashion = $type === \App\Enums\StoreType::Fashion;
    $isGifts = $type === \App\Enums\StoreType::Gifts;
    $soldOut = $product->isSoldOut();
    $lowStock = $product->isLowStock();
    $stockText = $product->tracksStock() ? $product->stockLabel() : 'جاهز للشحن';
@endphp

@if ($isFashion)
    <a href="{{ route('storefront.product', [$store, $product]) }}" class="group flex flex-col">
        <div class="relative aspect-[3/4] overflow-hidden rounded-[1.8rem] bg-brand-soft">
            <x-product-thumb :product="$product" :store="$store" :class="'size-full object-cover transition duration-700 group-hover:scale-[1.04] '.($soldOut ? 'grayscale' : '')" />
            <div class="absolute inset-0 bg-gradient-to-t from-night/40 via-transparent to-transparent"></div>

            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3.5">
                <div class="flex flex-col items-start gap-1.5">
                    @if ($soldOut)
                        <span class="inline-flex items-center gap-1 rounded-full bg-danger/95 px-2.5 py-1 text-[9px] font-bold text-white shadow-sm backdrop-blur">
                            نفدت الكمية
                        </span>
                    @elseif ($product->is_featured)
                        <span class="inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[9px] font-bold text-brand-dark shadow-sm backdrop-blur">
                            <span class="size-1.5 rounded-full bg-gold"></span>
                            مختارة
                        </span>
                    @endif

                    @if (! $soldOut && $lowStock)
                        <span class="inline-flex items-center gap-1 rounded-full bg-gold-soft/95 px-2.5 py-1 text-[9px] font-bold text-gold-ink shadow-sm backdrop-blur">
                            باقي {{ $product->stock_quantity }} فقط
                        </span>
                    @endif
                </div>

                @if ($product->category)
                    <span class="rounded-full bg-night/25 px-2.5 py-1 text-[9px] font-bold text-white backdrop-blur">{{ $product->category->name }}</span>
                @endif
            </div>

            @unless ($soldOut)
                <span class="absolute bottom-3.5 end-3.5 flex size-9 translate-y-2 items-center justify-center rounded-full bg-surface text-brand opacity-0 shadow-[var(--shadow-soft)] transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                </span>
            @endunless
        </div>

        <div class="flex flex-1 flex-col px-1 pt-4">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-muted/65">{{ $product->category?->name ?? 'من التشكيلة' }}</p>
                    <h3 class="mt-1.5 font-display text-xl font-bold leading-snug text-ink transition group-hover:text-brand">{{ $product->name }}</h3>
                </div>
                <span class="shrink-0 pt-4 text-sm font-bold text-brand">{{ $product->priceFormatted() }}</span>
            </div>

            <p class="mt-2 line-clamp-2 text-[11px] leading-6 text-muted">{{ $product->description }}</p>

            <div class="mt-auto flex items-center justify-between gap-2 border-t border-line/70 pt-3.5">
                <span class="flex items-center gap-1 text-[10px] {{ $soldOut ? 'font-bold text-danger/80' : ($lowStock ? 'font-bold text-gold-ink' : 'text-muted/70') }}">
                    <span class="size-1 rounded-full {{ $soldOut ? 'bg-danger' : ($lowStock ? 'bg-gold' : 'bg-sage') }}"></span>
                    {{ $soldOut ? 'غير متوفر' : $stockText }}
                </span>
                <span class="flex items-center gap-1 text-[10px] font-bold {{ $soldOut ? 'text-muted' : 'text-brand transition group-hover:gap-2' }}">
                    {{ $soldOut ? 'نفدت الكمية' : 'اكتشفي القطعة' }}
                    @unless ($soldOut)
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    @endunless
                </span>
            </div>
        </div>
    </a>
@elseif ($isGifts)
    <a href="{{ route('storefront.product', [$store, $product]) }}" class="group relative flex flex-col overflow-hidden rounded-[2rem] border border-line/80 bg-surface p-2.5 shadow-[var(--shadow-soft)] transition duration-300 hover:-translate-y-1 hover:shadow-[var(--shadow-lift)]">
        <div class="relative aspect-square overflow-hidden rounded-[1.55rem] bg-canvas">
            <x-product-thumb :product="$product" :store="$store" :class="'size-full object-cover transition duration-700 group-hover:scale-[1.04] '.($soldOut ? 'grayscale' : '')" />

            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3">
                <div class="flex flex-col items-start gap-1.5">
                    @if ($soldOut)
                        <span class="inline-flex items-center gap-1 rounded-full bg-danger/95 px-2.5 py-1 text-[9px] font-bold text-white shadow-sm backdrop-blur">
                            نفدت الكمية
                        </span>
                    @elseif ($product->is_featured)
                        <span class="inline-flex items-center gap-1 rounded-full bg-gold-soft/95 px-2.5 py-1 text-[9px] font-bold text-gold-ink shadow-sm backdrop-blur">
                            <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H4.5a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m-8.25 3.75h16.5"/></svg>
                            هدية مختارة
                        </span>
                    @endif

                    @if (! $soldOut && $lowStock)
                        <span class="inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[9px] font-bold text-gold-ink shadow-sm backdrop-blur">
                            باقي {{ $product->stock_quantity }} فقط
                        </span>
                    @endif
                </div>
            </div>

            @unless ($soldOut)
                <span class="absolute -end-8 top-4 rotate-45 bg-gold px-9 py-1 text-[8px] font-bold text-white shadow-sm">هدية</span>
            @endunless
        </div>

        <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-muted/65">{{ $product->category?->name ?? 'من تشكيلتنا' }}</p>
            <h3 class="mt-1.5 font-display text-lg font-bold leading-snug text-ink transition group-hover:text-brand">{{ $product->name }}</h3>
            <p class="mt-1.5 line-clamp-2 text-[11px] leading-5 text-muted">{{ $product->description }}</p>

            <div class="mt-auto flex items-end justify-between gap-2 border-t border-line/60 pt-3.5">
                <div>
                    <p class="text-sm font-bold text-brand">{{ $product->priceFormatted() }}</p>
                    <p class="mt-0.5 flex items-center gap-1 text-[9px] {{ $soldOut ? 'font-bold text-danger/80' : ($lowStock ? 'font-bold text-gold-ink' : 'text-muted/70') }}">
                        <span class="size-1 rounded-full {{ $soldOut ? 'bg-danger' : ($lowStock ? 'bg-gold' : 'bg-sage') }}"></span>
                        {{ $soldOut ? 'غير متوفر' : $stockText }}
                    </p>
                </div>
                <span class="flex size-8 shrink-0 items-center justify-center rounded-full {{ $soldOut ? 'bg-canvas text-muted' : 'bg-brand-soft text-brand transition group-hover:bg-brand group-hover:text-white' }}">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                </span>
            </div>
        </div>
    </a>
@elseif ($type === \App\Enums\StoreType::General)
    <a href="{{ route('storefront.product', [$store, $product]) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-line/80 bg-surface transition duration-200 hover:border-brand/30 hover:shadow-[var(--shadow-soft)]">
        <div class="relative aspect-[4/3] overflow-hidden bg-canvas">
            <x-product-thumb :product="$product" :store="$store" :class="'size-full object-cover transition duration-500 group-hover:scale-[1.03] '.($soldOut ? 'grayscale' : '')" />

            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-2.5">
                <div class="flex flex-col items-start gap-1">
                    @if ($soldOut)
                        <span class="rounded-full bg-danger/95 px-2 py-0.5 text-[8px] font-bold text-white shadow-sm">نفدت الكمية</span>
                    @elseif ($product->is_featured)
                        <span class="rounded-full bg-white/95 px-2 py-0.5 text-[8px] font-bold text-brand-dark shadow-sm">مختار</span>
                    @endif

                    @if (! $soldOut && $lowStock)
                        <span class="rounded-full bg-gold-soft/95 px-2 py-0.5 text-[8px] font-bold text-gold-ink shadow-sm">باقي {{ $product->stock_quantity }}</span>
                    @endif
                </div>

                @if ($product->category)
                    <span class="rounded-full bg-night/25 px-2 py-0.5 text-[8px] font-bold text-white backdrop-blur">{{ $product->category->name }}</span>
                @endif
            </div>
        </div>

        <div class="flex flex-1 flex-col p-3.5">
            <div class="flex items-start justify-between gap-2">
                <h3 class="text-[13px] font-bold leading-snug text-ink transition group-hover:text-brand">{{ $product->name }}</h3>
                <span class="shrink-0 text-[11px] font-bold text-brand">{{ $product->priceFormatted() }}</span>
            </div>

            <p class="mt-1 line-clamp-2 text-[10px] leading-5 text-muted">{{ $product->description }}</p>

            <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                <span class="flex items-center gap-1 text-[9px] {{ $soldOut ? 'font-bold text-danger/80' : ($lowStock ? 'font-bold text-gold-ink' : 'text-muted/70') }}">
                    <span class="size-1 rounded-full {{ $soldOut ? 'bg-danger' : ($lowStock ? 'bg-gold' : 'bg-sage') }}"></span>
                    {{ $soldOut ? 'غير متوفر' : $stockText }}
                </span>
                <span class="flex items-center gap-1 text-[9px] font-bold {{ $soldOut ? 'text-muted' : 'text-brand transition group-hover:gap-1.5' }}">
                    {{ $soldOut ? 'نفدت' : 'عرض' }}
                    @unless ($soldOut)
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    @endunless
                </span>
            </div>
        </div>
    </a>
@else
    {{-- Bakery card: unchanged from the original storefront. --}}
    <a href="{{ route('storefront.product', [$store, $product]) }}" class="group card card-hover flex flex-col overflow-hidden">
        <div class="relative aspect-[4/3] overflow-hidden bg-canvas">
            <x-product-thumb :product="$product" :store="$store" :class="'size-full object-cover transition duration-500 group-hover:scale-[1.04] '.($soldOut ? 'grayscale' : '')" />

            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3">
                <div class="flex flex-col items-start gap-1.5">
                    @if ($soldOut)
                        <span class="inline-flex items-center gap-1 rounded-full bg-danger/95 px-2.5 py-1 text-[9px] font-bold text-white shadow-sm backdrop-blur">
                            نفدت الكمية
                        </span>
                    @elseif ($product->is_featured)
                        <span class="inline-flex items-center gap-1 rounded-full bg-gold-soft/95 px-2.5 py-1 text-[9px] font-bold text-gold-ink shadow-sm backdrop-blur">
                            <span class="size-1.5 rounded-full bg-gold"></span>
                            {{ $isFood ? 'الأكثر طلباً' : 'مختارة' }}
                        </span>
                    @endif

                    @if (! $soldOut && $lowStock)
                        <span class="inline-flex items-center gap-1 rounded-full bg-gold-soft/95 px-2.5 py-1 text-[9px] font-bold text-gold-ink shadow-sm backdrop-blur">
                            باقي {{ $product->stock_quantity }} فقط
                        </span>
                    @endif
                </div>

                @if ($product->category)
                    <span class="rounded-full bg-white/90 px-2.5 py-1 text-[9px] font-bold text-night shadow-sm backdrop-blur">{{ $product->category->name }}</span>
                @endif
            </div>
        </div>

        <div class="flex flex-1 flex-col p-4">
            <div class="flex items-start justify-between gap-2">
                <h3 class="font-display text-lg font-bold leading-snug text-ink">{{ $product->name }}</h3>
                <span class="shrink-0 rounded-full bg-brand-soft px-2.5 py-1 text-[11px] font-bold text-brand-dark">{{ $product->priceFormatted() }}</span>
            </div>

            <p class="mt-1.5 line-clamp-2 text-[11px] leading-5 text-muted">{{ $product->description }}</p>

            <div class="mt-auto flex items-center justify-between gap-2 pt-4">
                @if ($isFood)
                    <span class="flex items-center gap-1 text-[10px] text-muted/70">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        تحضير {{ $product->lead_time_hours ?: $store->lead_time_hours }} ساعة
                    </span>
                @else
                    <span class="flex items-center gap-1 text-[10px] {{ $soldOut ? 'text-danger/80' : ($lowStock ? 'text-gold-ink' : 'text-muted/70') }}">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 3.75 3.75 7.5m16.5 0-8.25 3.75m8.25-3.75v9L12 20.25m8.25-12.75L12 11.25m0 9L3.75 16.5v-9M12 11.25 3.75 7.5"/></svg>
                        {{ $product->tracksStock() ? $product->stockLabel() : 'جاهز للشحن' }}
                    </span>
                @endif

                <span class="flex items-center gap-1 text-[11px] font-bold {{ $soldOut ? 'text-muted' : 'text-brand transition group-hover:gap-2' }}">
                    {{ $soldOut ? 'غير متوفر' : ($isFood ? 'اطلب الآن' : 'تسوّق الآن') }}
                    @unless ($soldOut)
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                    @endunless
                </span>
            </div>
        </div>
    </a>
@endif
