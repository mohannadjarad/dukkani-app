@props(['size' => 'md', 'light' => false, 'showTagline' => true])

@php
    $mark = match ($size) {
        'sm' => 'size-9 text-base',
        'lg' => 'size-14 text-2xl',
        default => 'size-11 text-lg',
    };
    $title = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        default => 'text-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <img src="{{ asset('brand/dukkani-mark.svg') }}" alt=""
         class="{{ $mark }} shrink-0 drop-shadow-[0_8px_18px_rgba(142,68,37,0.35)]">
    <span class="flex min-w-0 flex-col leading-none">
        <span class="font-display {{ $title }} font-bold {{ $light ? 'text-white' : 'text-ink' }}">{{ $brandName }}</span>
        @if ($showTagline)
            <span class="mt-1.5 text-[9px] font-bold uppercase tracking-[0.34em] {{ $light ? 'text-white/55' : 'text-muted/80' }}">{{ $brandLatin }}</span>
        @endif
    </span>
</span>