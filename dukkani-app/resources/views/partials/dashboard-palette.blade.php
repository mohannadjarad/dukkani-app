@php
    $store = auth()->user()?->store;
    $palette = $store?->dashboardPalette() ?? [];
@endphp

@if ($palette !== [])
    {{-- The store colour re-tints the whole dashboard, not just its accents. --}}
    @include('partials.store-palette', ['store' => $store, 'selector' => 'body', 'palette' => $palette])

    @php
        // Charts read these so revenue and weekday bars match the store colour.
        $chartPalette = [
            'light' => [
                'text' => $palette['muted'],
                'grid' => $palette['line'],
                'tooltip' => $palette['night'],
                'surface' => $palette['surface'],
                'brand' => $palette['brand'],
                'brandRgb' => str_replace(' ', ', ', $palette['brand_rgb']),
                'idleBar' => $palette['line'],
            ],
            'dark' => [
                'text' => $palette['muted_dark'],
                'grid' => $palette['line_dark'],
                'tooltip' => $palette['night_dark'],
                'surface' => $palette['surface_dark'],
                'brand' => $palette['brand_dark_mode'],
                'brandRgb' => str_replace(' ', ', ', $palette['brand_dark_mode_rgb']),
                'idleBar' => $palette['line_dark'],
            ],
        ];
    @endphp

    <script>
        window.DukkaniPalette = @json($chartPalette);
    </script>
@endif
