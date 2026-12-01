@props([
    'label',
    'loadingLabel' => 'جارٍ…',
])

<button
    type="submit"
    {{ $attributes->merge(['class' => 'btn-primary']) }}
    :disabled="loading"
    :aria-busy="loading"
>
    <svg x-show="loading" x-cloak class="size-4 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
        <path class="opacity-90" fill="currentColor" d="M21 12a9 9 0 0 0-9-9v3a6 6 0 0 1 6 6h3Z"></path>
    </svg>
    <span x-text="loading ? @js($loadingLabel) : @js($label)">{{ $label }}</span>
    @if (! $slot->isEmpty())
        <span x-show="!loading" class="inline-flex shrink-0 items-center">{{ $slot }}</span>
    @endif
</button>
