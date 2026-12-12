@props([
    'name',
    'label',
    'hint' => null,
    'value' => null,
    'default' => '#B25C38',
    'typeLabel' => 'النوع',
])

<div x-data="{ color: @js(strtoupper((string) old($name, $value ?? ''))) }"
     @reset-theme-colors.window="color = ''">
    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <label class="label !mb-1">{{ $label }}</label>
            @if ($hint)
                <p class="text-[9px] leading-5 text-muted/70">{{ $hint }}</p>
            @endif
        </div>
        <button type="button" @click="color = ''" class="text-[10px] font-bold text-brand transition hover:text-brand-dark">استخدام اللون الافتراضي</button>
    </div>

    <input type="hidden" name="{{ $name }}" :value="color">

    <div class="mt-3 flex flex-wrap items-center gap-2.5">
        @foreach (\App\Support\StorePalette::presets() as $preset)
            <button type="button"
                    @click="color = '{{ strtoupper($preset['color']) }}'"
                    class="relative size-9 rounded-full border-2 transition duration-150 focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/20"
                    :class="color.toUpperCase() === '{{ strtoupper($preset['color']) }}' ? 'scale-110 border-ink shadow-[var(--shadow-soft)]' : 'border-surface ring-1 ring-line hover:scale-105'"
                    style="background-color: {{ $preset['color'] }}"
                    title="{{ $preset['label'] }}" aria-label="{{ $preset['label'] }}"
                    :aria-pressed="color.toUpperCase() === '{{ strtoupper($preset['color']) }}'">
                <svg x-show="color.toUpperCase() === '{{ strtoupper($preset['color']) }}'" x-cloak class="absolute inset-0 m-auto size-3.5 text-white drop-shadow" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </button>
        @endforeach

        <label class="ms-1 inline-flex cursor-pointer items-center gap-2 rounded-full border border-line bg-elevated px-3 py-2 text-[10px] font-bold text-ink-soft transition hover:border-brand/30">
            لون مخصص
            <input type="color" x-model="color" class="size-5 cursor-pointer rounded-full border-0 bg-transparent p-0" aria-label="لون مخصص">
        </label>
    </div>

    <div class="mt-3 flex items-center gap-2 text-[10px] text-muted">
        <span class="size-4 rounded-full ring-1 ring-line" :style="'background-color:' + (color || '{{ $default }}')"></span>
        <span x-text="color || 'لون {{ $typeLabel }} الافتراضي'"></span>
        @if ($value)
            <span class="text-muted/50">• المحفوظ حالياً {{ $value }}</span>
        @endif
    </div>

    @error($name) <p class="field-error">{{ $message }}</p> @enderror
</div>
