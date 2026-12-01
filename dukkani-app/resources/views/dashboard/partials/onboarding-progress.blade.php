@php
    $hasProduct = $store->hasProducts();
    $linkShared = $store->shared_at !== null;
    $done = ($hasProduct ? 1 : 0) + ($linkShared ? 1 : 0);
@endphp

<div class="mt-7 mb-5 rounded-3xl border border-brand/20 bg-brand-soft/40 p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-bold text-ink">أكمل إعداد متجرك</p>
            <p class="mt-1 text-[11px] leading-5 text-muted">إضافة أول منتج ومشاركة رابط المتجر مع العملاء.</p>
        </div>
        <span class="shrink-0 rounded-full bg-elevated px-3 py-1 text-[11px] font-bold text-brand-dark">{{ $done }}/2</span>
    </div>

    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
        <li class="flex items-center gap-2.5 rounded-2xl bg-elevated/70 px-3.5 py-2.5 text-[12px]">
            <span class="flex size-5 shrink-0 items-center justify-center rounded-full {{ $hasProduct ? 'bg-sage text-white' : 'bg-brand-soft text-brand-dark' }}">
                @if ($hasProduct)
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                @else
                    <span class="text-[10px] font-bold">1</span>
                @endif
            </span>
            <span class="{{ $hasProduct ? 'text-muted line-through' : 'font-bold text-ink' }}">إضافة أول منتج</span>
        </li>
        <li class="flex items-center gap-2.5 rounded-2xl bg-elevated/70 px-3.5 py-2.5 text-[12px]">
            <span class="flex size-5 shrink-0 items-center justify-center rounded-full {{ $linkShared ? 'bg-sage text-white' : 'bg-brand-soft text-brand-dark' }}">
                @if ($linkShared)
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                @else
                    <span class="text-[10px] font-bold">2</span>
                @endif
            </span>
            <span class="{{ $linkShared ? 'text-muted line-through' : 'font-bold text-ink' }}">مشاركة رابط المتجر</span>
        </li>
    </ul>

    <a href="{{ route('onboarding.show') }}" class="btn-primary btn-sm mt-4">إكمال الإعداد</a>
</div>
