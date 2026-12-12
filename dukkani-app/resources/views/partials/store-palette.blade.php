@php
    $palette = $palette ?? $store->palette();
    $paletteSelector = $selector ?? 'body.theme-'.$store->type()->value;
@endphp

@if ($palette !== [])
    {{-- The seller's accent colour wins over the type palette, in both modes. --}}
    <style>
        {{ $paletteSelector }} {
            --color-brand: {{ $palette['brand'] }};
            --color-brand-dark: {{ $palette['brand_dark'] }};
            --color-brand-soft: {{ $palette['brand_soft'] }};
            --color-canvas: {{ $palette['canvas'] }};
            --color-surface: {{ $palette['surface'] }};
            --color-elevated: {{ $palette['elevated'] }};
            --color-ink: {{ $palette['ink'] }};
            --color-ink-soft: {{ $palette['ink_soft'] }};
            --color-muted: {{ $palette['muted'] }};
            --color-line: {{ $palette['line'] }};
            --color-night: {{ $palette['night'] }};
            --brand-rgb: {{ $palette['brand_rgb'] }};
        }

        html.dark {{ $paletteSelector }} {
            --color-brand: {{ $palette['brand_dark_mode'] }};
            --color-brand-dark: {{ $palette['brand_dark_mode_link'] }};
            --color-brand-soft: {{ $palette['brand_soft_dark'] }};
            --color-canvas: {{ $palette['canvas_dark'] }};
            --color-surface: {{ $palette['surface_dark'] }};
            --color-elevated: {{ $palette['elevated_dark'] }};
            --color-ink: {{ $palette['ink_dark'] }};
            --color-ink-soft: {{ $palette['ink_soft_dark'] }};
            --color-muted: {{ $palette['muted_dark'] }};
            --color-line: {{ $palette['line_dark'] }};
            --color-night: {{ $palette['night_dark'] }};
            --brand-rgb: {{ $palette['brand_dark_mode_rgb'] }};
            --brand-light-rgb: {{ $palette['brand_dark_mode_link_rgb'] }};
            --brand-hover: {{ $palette['brand_dark'] }};
        }
    </style>
@endif
