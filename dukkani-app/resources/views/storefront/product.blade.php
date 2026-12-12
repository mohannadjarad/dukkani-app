@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
    @php
        $type = $store->type();
        $isFood = $type === \App\Enums\StoreType::Food;
        $isFashion = $type === \App\Enums\StoreType::Fashion;
        $isGifts = $type === \App\Enums\StoreType::Gifts;
        $soldOut = $product->isSoldOut();
        $maxQuantity = min(20, $product->availableQuantity() ?? 20);
        $leadTime = $product->lead_time_hours ?: $store->lead_time_hours;
        $stockIcon = 'M20.25 7.5 12 3.75 3.75 7.5m16.5 0-8.25 3.75m8.25-3.75v9L12 20.25m8.25-12.75L12 11.25m0 9L3.75 16.5v-9M12 11.25 3.75 7.5';
        $cakeIcon = 'M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5';
        $clockIcon = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $giftIcon = 'M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H4.5a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12';
        $truckIcon = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12';

        $meta = match ($type) {
            \App\Enums\StoreType::Food => [
                ['طازج', 'يُخبز بعد التأكيد', $cakeIcon],
                ['تحضير', $leadTime.' ساعة', $clockIcon],
                ['تغليف', 'بعناية وهدية', $giftIcon],
            ],
            \App\Enums\StoreType::Fashion => [
                [$product->tracksStock() ? 'المخزون' : 'جاهز للشحن', $product->tracksStock() ? $product->stockLabel() : 'من المخزون', $stockIcon],
                ['التجهيز', $leadTime.' ساعة', $clockIcon],
                ['التغليف', 'أنيق وآمن', $giftIcon],
            ],
            \App\Enums\StoreType::Gifts => [
                [$product->tracksStock() ? 'المخزون' : 'جاهز للإهداء', $product->tracksStock() ? $product->stockLabel() : 'من المخزون', $stockIcon],
                ['الإهداء', 'بطاقة وتغليف', $giftIcon],
                ['التجهيز', $leadTime.' ساعة', $clockIcon],
            ],
            default => [
                [$product->tracksStock() ? 'المخزون' : 'جاهز للشحن', $product->tracksStock() ? $product->stockLabel() : 'من المخزون', $stockIcon],
                ['التجهيز', $leadTime.' ساعة', $clockIcon],
                ['الشحن', $store->delivery_enabled ? 'توصيل '.$store->city : 'استلام من المتجر', $truckIcon],
            ],
        };

        $addLabel = $isFashion || $isGifts ? 'أضيفي إلى السلة' : 'إضافة إلى السلة';
    @endphp

    <section class="mx-auto max-w-6xl px-5 pt-8 sm:px-8 sm:pt-10">
        <nav class="flex flex-wrap items-center gap-1.5 text-[10px] font-medium text-muted/70">
            <a href="{{ route('storefront.home', $store) }}" class="transition hover:text-brand">الرئيسية</a>
            <svg class="size-3 text-muted/40" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19.5-7.5-7.5L15 4.5"/></svg>
            <a href="{{ route('storefront.menu', $store) }}" class="transition hover:text-brand">{{ $store->catalogLabel() }}</a>
            @if ($product->category)
                <svg class="size-3 text-muted/40" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19.5-7.5-7.5L15 4.5"/></svg>
                <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $product->category->id]) }}" class="transition hover:text-brand">{{ $product->category->name }}</a>
            @endif
            <svg class="size-3 text-muted/40" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19.5-7.5-7.5L15 4.5"/></svg>
            <span class="text-ink-soft">{{ $product->name }}</span>
        </nav>

        <div class="mt-5 grid gap-8 lg:grid-cols-[1fr_1fr] lg:gap-12">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <div class="relative overflow-hidden rounded-[2.5rem] bg-canvas shadow-[var(--shadow-soft)]">
                    <x-product-thumb :product="$product" size="large" loading="" class="{{ $isFashion ? 'aspect-[4/5]' : 'aspect-square' }} w-full object-cover" />
                    <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-4">
                        @if ($product->is_featured)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-soft/95 px-3 py-1.5 text-[10px] font-bold text-gold-ink shadow-sm backdrop-blur">
                                <span class="size-1.5 rounded-full bg-gold"></span>
                                {{ $isFood ? 'الأكثر طلباً' : 'مختارة' }}
                            </span>
                        @else
                            <span></span>
                        @endif
                        @if ($product->category)
                            <span class="rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-bold text-night shadow-sm backdrop-blur">{{ $product->category->name }}</span>
                        @endif
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2.5">
                    @foreach ($meta as [$title, $subtitle, $icon])
                        <div class="rounded-2xl border border-line/70 bg-surface px-3 py-3 text-center">
                            <svg class="mx-auto size-4 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                            <p class="mt-1.5 text-[10px] font-bold text-ink">{{ $title }}</p>
                            <p class="mt-0.5 text-[9px] text-muted">{{ $subtitle }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div x-data="productForm(@js($productConfig))">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">{{ $product->category?->name ?? match ($type) {
                    \App\Enums\StoreType::Food => 'من المنيو',
                    \App\Enums\StoreType::Fashion => 'من التشكيلة',
                    \App\Enums\StoreType::Gifts => 'من الهدايا',
                    default => 'من المتجر',
                } }}</p>
                <h1 class="mt-2 font-display text-[2.1rem] font-bold leading-tight text-ink text-balance sm:text-[2.6rem]">{{ $product->name }}</h1>

                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <span class="font-display text-2xl font-bold text-brand" x-text="money(unit)">{{ $product->priceFormatted() }}</span>
                    <span class="h-4 w-px bg-line"></span>
                    @if ($isFood)
                        <span class="flex items-center gap-1.5 text-[10px] text-muted">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            تحضير {{ $product->lead_time_hours ?: $store->lead_time_hours }} ساعة
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-[10px] {{ $soldOut ? 'font-bold text-danger' : ($product->isLowStock() ? 'font-bold text-gold-ink' : 'text-muted') }}">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 3.75 3.75 7.5m16.5 0-8.25 3.75m8.25-3.75v9L12 20.25m8.25-12.75L12 11.25m0 9L3.75 16.5v-9M12 11.25 3.75 7.5"/></svg>
                            {{ $product->tracksStock() ? $product->stockLabel() : 'جاهز للشحن' }}
                        </span>
                    @endif
                    @if ($product->options->isNotEmpty())
                        <span class="flex items-center gap-1.5 text-[10px] text-muted">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                            خيارات متاحة
                        </span>
                    @endif
                </div>

                <p class="mt-4 text-sm leading-7 text-muted">{{ $product->description }}</p>

                <form method="POST" action="{{ route('storefront.cart.add', $store) }}" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if ($errors->any())
                        <div class="flex items-start gap-3 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3.5 text-xs text-danger">
                            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.35 17.6A1.5 1.5 0 0 0 3.65 20h16.7a1.5 1.5 0 0 0 1.3-2.4L13.7 3.86a1.5 1.5 0 0 0-2.6 0Z"/></svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if ($soldOut)
                        <div class="flex items-start gap-3 rounded-2xl border border-danger/20 bg-danger-soft px-4 py-3.5 text-xs text-danger">
                            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 2.35 17.6A1.5 1.5 0 0 0 3.65 20h16.7a1.5 1.5 0 0 0 1.3-2.4L13.7 3.86a1.5 1.5 0 0 0-2.6 0Z"/></svg>
                            <span>نفدت الكمية من هذه القطعة حالياً. يمكنك مراسلتنا على واتساب لمعرفة موعد توفرها.</span>
                        </div>
                    @endif

                    @foreach ($product->options as $option)
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <p class="text-[13px] font-bold text-ink-soft">
                                    {{ $option->name }}
                                    @if ($option->is_required)
                                        <span class="text-brand">*</span>
                                    @endif
                                </p>
                                <span class="text-[9px] text-muted/60">{{ $option->is_required ? 'مطلوب' : 'اختياري' }}</span>
                            </div>

                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach ($option->values as $value)
                                    <label class="group relative flex cursor-pointer items-start gap-3 rounded-2xl border border-line bg-elevated p-3.5 transition hover:border-brand/30 has-[:checked]:border-brand has-[:checked]:bg-brand-soft/40">
                                        <input type="radio" name="options[{{ $option->id }}]" value="{{ $value->id }}"
                                               x-model="selected[{{ $option->id }}]"
                                               @checked((string) old('options.'.$option->id) === (string) $value->id)
                                               @if ($option->is_required) required @endif
                                               class="mt-0.5 size-4 shrink-0 border-line text-brand focus:ring-brand/20">
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-xs font-bold text-ink">{{ $value->value }}</span>
                                            <span class="mt-0.5 block text-[10px] text-muted">
                                                {{ $value->price_delta_fils > 0 ? $value->deltaLabel() : 'بدون فرق سعر' }}
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('options')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="notes" class="text-[13px] font-bold text-ink-soft">ملاحظات على الطلب</label>
                            <span class="text-[9px] text-muted/60">اختياري</span>
                        </div>
                        <textarea id="notes" name="notes" rows="2" maxlength="200" x-model="notes"
                                  class="textarea min-h-20 text-xs" placeholder="{{ match ($type) {
                                      \App\Enums\StoreType::Food => 'مثلاً: كتابة على الكيك، حساسية من المكسرات، وقت مناسب للتوصيل…',
                                      \App\Enums\StoreType::Fashion => 'مثلاً: تنسيق معين، استفسار عن المقاس، أو ملاحظة على التغليف…',
                                      \App\Enums\StoreType::Gifts => 'مثلاً: نص بطاقة الإهداء، تغليف خاص، أو وقت التسليم…',
                                      default => 'مثلاً: استفسار عن المنتج، الكمية المطلوبة، أو وقت التوصيل…',
                                  } }}">{{ old('notes') }}</textarea>
                        <p class="mt-1.5 text-[9px] text-muted/60"><span x-text="200 - notes.length">200</span> حرفاً متبقياً</p>
                    </div>

                    <div class="flex flex-col gap-3 rounded-3xl border border-line/80 bg-surface p-4 sm:flex-row sm:items-center">
                        <div class="flex items-center justify-between gap-3 sm:justify-start">
                            <span class="text-[11px] font-bold text-muted">الكمية</span>
                            <div class="flex items-center gap-1 rounded-full border border-line bg-elevated p-1">
                                <button type="button" @click="setQty(qty - 1)" :disabled="soldOut" class="flex size-8 items-center justify-center rounded-full text-ink-soft transition hover:bg-canvas disabled:opacity-40" aria-label="تقليل الكمية">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                                </button>
                                <input type="number" name="quantity" min="1" max="{{ $maxQuantity }}" x-model.number="qty" value="{{ old('quantity', 1) }}"
                                       @change="setQty($event.target.value)" :disabled="soldOut"
                                       class="w-8 border-0 bg-transparent p-0 text-center text-sm font-bold text-ink focus:ring-0 disabled:opacity-40" aria-label="الكمية">
                                <button type="button" @click="setQty(qty + 1)" :disabled="soldOut" class="flex size-8 items-center justify-center rounded-full text-ink-soft transition hover:bg-canvas disabled:opacity-40" aria-label="زيادة الكمية">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary flex-1 justify-between" :disabled="missingRequired || soldOut">
                            <span class="flex items-center gap-2">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                                {{ $soldOut ? 'نفدت الكمية' : $addLabel }}
                            </span>
                            <span x-text="money(total)">{{ $product->priceFormatted() }}</span>
                        </button>
                    </div>

                    <p x-show="missingRequired" x-cloak class="text-center text-[10px] font-medium text-brand">
                        اختيار الخيارات المطلوبة أولاً (المعلّمة بـ *).
                    </p>
                </form>

                <div class="mt-6 space-y-2.5 rounded-3xl bg-canvas/70 p-4 text-[10px] leading-6 text-muted">
                    <p class="flex items-start gap-2">
                        <svg class="mt-1 size-3.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        @if ($isFood)
                            نبدأ التحضير بعد تأكيد الطلب، لذا نرجو الالتزام بأقل مدة تحضير {{ $leadTime }} ساعة.
                        @elseif ($isGifts)
                            الهدية تُجهّز وتُغلّف بعد التأكيد خلال {{ $leadTime }} ساعة، ويُحدّث المخزون تلقائياً بعد كل طلب.
                        @else
                            الكمية محدودة من المخزون الجاهز، وتُحدّث تلقائياً بعد كل طلب. نجهّز طلبك خلال {{ $leadTime }} ساعة من التأكيد.
                        @endif
                    </p>
                    <p class="flex items-start gap-2">
                        <svg class="mt-1 size-3.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        @if ($isFood)
                            لأي حساسية أو طلب خاص، تُكتب في الملاحظات وسنتواصل معك للتأكيد.
                        @elseif ($isGifts)
                            لأي نص بطاقة أو تغليف خاص، اكتبيه في الملاحظات وسنتواصل معك للتأكيد.
                        @elseif ($isFashion)
                            لأي استفسار عن المقاس أو اللون، اكتبيه في الملاحظات وسنتواصل معك للتأكيد.
                        @else
                            لأي استفسار عن المنتج أو الكمية، اكتبيه في الملاحظات وسنتواصل معك للتأكيد.
                        @endif
                    </p>
                    <p class="flex items-start gap-2">
                        <svg class="mt-1 size-3.5 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        الدفع نقداً عند الاستلام{{ in_array('bank_transfer', $store->allowedPaymentMethods(), true) ? '، أو بالحوالة البنكية للمبلغ كاملاً للطلبات الخاصة' : '' }}.
                    </p>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="mx-auto mt-16 max-w-6xl px-5 sm:px-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand">قد يعجبك أيضاً</p>
                    <h2 class="mt-2 font-display text-2xl font-bold text-ink">{{ match ($type) {
                        \App\Enums\StoreType::Food => 'من نفس المنيو',
                        \App\Enums\StoreType::Fashion => 'قطع أخرى من التشكيلة',
                        \App\Enums\StoreType::Gifts => 'هدايا مشابهة',
                        default => 'منتجات من نفس القسم',
                    } }}</h2>
                </div>
                <a href="{{ route('storefront.menu', ['store' => $store, 'category' => $product->category_id]) }}" class="hidden items-center gap-1 text-[11px] font-bold text-brand transition hover:gap-2 sm:flex">
                    عرض الكل
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 19.5 12m0 0-9-7.5m9 7.5H3"/></svg>
                </a>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $relatedProduct)
                    <x-storefront.product-card :product="$relatedProduct" :$store />
                @endforeach
            </div>
        </section>
    @endif
@endsection