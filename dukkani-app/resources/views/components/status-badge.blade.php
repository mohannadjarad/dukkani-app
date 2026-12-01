@props(['status'])

@php
    $palette = match ($status->color()) {
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-200/80 dark:bg-amber-400/15 dark:text-amber-300 dark:ring-amber-400/25',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-200/80 dark:bg-blue-400/15 dark:text-blue-300 dark:ring-blue-400/25',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-200/80 dark:bg-violet-400/15 dark:text-violet-300 dark:ring-violet-400/25',
        'teal' => 'bg-teal-50 text-teal-700 ring-teal-200/80 dark:bg-teal-400/15 dark:text-teal-300 dark:ring-teal-400/25',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-200/80 dark:bg-orange-400/15 dark:text-orange-300 dark:ring-orange-400/25',
        'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/80 dark:bg-emerald-400/15 dark:text-emerald-300 dark:ring-emerald-400/25',
        'red' => 'bg-red-50 text-red-700 ring-red-200/80 dark:bg-red-400/15 dark:text-red-300 dark:ring-red-400/25',
        default => 'bg-stone-100 text-stone-600 ring-stone-200/80 dark:bg-stone-400/15 dark:text-stone-300 dark:ring-stone-400/25',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge {$palette}"]) }}>
    <span class="size-1.5 rounded-full bg-current"></span>
    {{ $status->label() }}
</span>
