<?php

namespace App\Support;

/**
 * Turns the single accent colour a seller picks into the full storefront
 * palette: the brand shades, plus tinted background, surface, text, border
 * and dark-mode neutrals. Keeping the maths here means every store type gets
 * the same readable light/dark treatment.
 */
class StorePalette
{
    /** @return array<int, array{color: string, label: string}> */
    public static function presets(): array
    {
        return [
            ['color' => '#B25C38', 'label' => 'طيني دافئ'],
            ['color' => '#9C5A70', 'label' => 'وردي داكن'],
            ['color' => '#2F6B57', 'label' => 'أخضر زيتي'],
            ['color' => '#4B5F8A', 'label' => 'أزرق هادئ'],
            ['color' => '#7A4E8A', 'label' => 'بنفسجي'],
            ['color' => '#A33B5C', 'label' => 'توتي'],
            ['color' => '#1F6F78', 'label' => 'فيروزي'],
            ['color' => '#A97C2F', 'label' => 'ذهبي'],
            ['color' => '#6B4A3A', 'label' => 'كاكاو'],
            ['color' => '#3E6B4F', 'label' => 'أخضر غامق'],
            ['color' => '#B04A36', 'label' => 'مرجاني'],
            ['color' => '#3A3F4A', 'label' => 'فحمي'],
        ];
    }

    /**
     * @return array{
     *   brand: string, brand_dark: string, brand_soft: string,
     *   brand_dark_mode: string, brand_dark_mode_link: string, brand_soft_dark: string,
     *   brand_rgb: string, brand_dark_mode_rgb: string, brand_dark_mode_link_rgb: string,
     *   canvas: string, surface: string, elevated: string, ink: string,
     *   ink_soft: string, muted: string, line: string, night: string,
     *   canvas_dark: string, surface_dark: string, elevated_dark: string, ink_dark: string,
     *   ink_soft_dark: string, muted_dark: string, line_dark: string, night_dark: string
     * }|array{}
     */
    public static function tokens(?string $color): array
    {
        if (! self::isValid($color)) {
            return [];
        }

        $brand = self::readable(strtoupper($color));
        $brandDarkMode = self::mix($brand, '#FFFFFF', 0.12);
        $brandDarkModeLink = self::mix($brand, '#FFFFFF', 0.48);
        $light = self::neutrals($brand, false);
        $dark = self::neutrals($brand, true);

        return [
            'brand' => $brand,
            'brand_dark' => self::mix($brand, '#000000', 0.18),
            'brand_soft' => self::mix($brand, '#FFFFFF', 0.88),
            'brand_dark_mode' => $brandDarkMode,
            'brand_dark_mode_link' => $brandDarkModeLink,
            'brand_soft_dark' => self::mix($brand, '#14110E', 0.82),
            'brand_rgb' => self::triplet($brand),
            'brand_dark_mode_rgb' => self::triplet($brandDarkMode),
            'brand_dark_mode_link_rgb' => self::triplet($brandDarkModeLink),
            'canvas' => $light['canvas'],
            'surface' => $light['surface'],
            'elevated' => $light['elevated'],
            'ink' => $light['ink'],
            'ink_soft' => $light['ink_soft'],
            'muted' => $light['muted'],
            'line' => $light['line'],
            'night' => $light['night'],
            'canvas_dark' => $dark['canvas'],
            'surface_dark' => $dark['surface'],
            'elevated_dark' => $dark['elevated'],
            'ink_dark' => $dark['ink'],
            'ink_soft_dark' => $dark['ink_soft'],
            'muted_dark' => $dark['muted'],
            'line_dark' => $dark['line'],
            'night_dark' => $dark['night'],
        ];
    }

    public static function isValid(?string $color): bool
    {
        return is_string($color) && preg_match('/^#[0-9a-f]{6}$/i', $color) === 1;
    }

    /**
     * White text sits on the primary button, so bright custom colours are
     * darkened until the contrast is acceptable instead of producing an
     * unreadable storefront.
     */
    private static function readable(string $hex): string
    {
        [$r, $g, $b] = self::rgb($hex);
        $guard = 0;

        while (self::luminance($r, $g, $b) > 0.17 && $guard < 24) {
            $r = (int) round($r * 0.94);
            $g = (int) round($g * 0.94);
            $b = (int) round($b * 0.94);
            $guard++;
        }

        return self::hex($r, $g, $b);
    }

    private static function mix(string $hex, string $with, float $weight): string
    {
        [$r1, $g1, $b1] = self::rgb($hex);
        [$r2, $g2, $b2] = self::rgb($with);
        $weight = max(0, min(1, $weight));

        return self::hex(
            (int) round($r1 * (1 - $weight) + $r2 * $weight),
            (int) round($g1 * (1 - $weight) + $g2 * $weight),
            (int) round($b1 * (1 - $weight) + $b2 * $weight),
        );
    }

    /** @return array{canvas: string, surface: string, elevated: string, ink: string, ink_soft: string, muted: string, line: string, night: string} */
    private static function neutrals(string $brand, bool $dark): array
    {
        [$hue, $saturation] = self::hsl($brand);
        $tint = min($saturation, 0.26);

        if ($dark) {
            return [
                'canvas' => self::fromHsl($hue, $tint * 0.65, 0.075),
                'surface' => self::fromHsl($hue, $tint * 0.55, 0.11),
                'elevated' => self::fromHsl($hue, $tint * 0.45, 0.145),
                'ink' => self::fromHsl($hue, min($tint, 0.18), 0.95),
                'ink_soft' => self::fromHsl($hue, min($tint, 0.15), 0.85),
                'muted' => self::fromHsl($hue, min($tint, 0.10), 0.68),
                'line' => self::fromHsl($hue, min($tint, 0.14), 0.24),
                'night' => self::fromHsl($hue, $tint * 0.55, 0.05),
            ];
        }

        return [
            'canvas' => self::fromHsl($hue, $tint * 0.85, 0.955),
            'surface' => self::fromHsl($hue, $tint * 0.75, 0.985),
            'elevated' => self::fromHsl($hue, $tint * 0.35, 0.997),
            'ink' => self::fromHsl($hue, min($tint, 0.20), 0.14),
            'ink_soft' => self::fromHsl($hue, min($tint, 0.17), 0.27),
            'muted' => self::fromHsl($hue, min($tint, 0.12), 0.43),
            'line' => self::fromHsl($hue, $tint * 0.85, 0.89),
            'night' => self::fromHsl($hue, $tint * 0.85, 0.12),
        ];
    }

    /** @return array{0: float, 1: float, 2: float} Hue in degrees, saturation and lightness 0-1. */
    private static function hsl(string $hex): array
    {
        [$red, $green, $blue] = self::rgb($hex);
        $red /= 255;
        $green /= 255;
        $blue /= 255;

        $max = max($red, $green, $blue);
        $min = min($red, $green, $blue);
        $lightness = ($max + $min) / 2;
        $delta = $max - $min;

        if ($delta <= 0.0) {
            return [0.0, 0.0, $lightness];
        }

        $saturation = $delta / (1 - abs(2 * $lightness - 1));

        if ($max === $red) {
            $hue = 60 * fmod(($green - $blue) / $delta, 6);
        } elseif ($max === $green) {
            $hue = 60 * ((($blue - $red) / $delta) + 2);
        } else {
            $hue = 60 * ((($red - $green) / $delta) + 4);
        }

        if ($hue < 0) {
            $hue += 360;
        }

        return [$hue, $saturation, $lightness];
    }

    private static function fromHsl(float $hue, float $saturation, float $lightness): string
    {
        $hue = fmod($hue, 360.0);
        $hue = $hue < 0 ? $hue + 360 : $hue;
        $saturation = max(0.0, min(1.0, $saturation));
        $lightness = max(0.0, min(1.0, $lightness));

        $chroma = (1 - abs(2 * $lightness - 1)) * $saturation;
        $second = $chroma * (1 - abs(fmod($hue / 60, 2) - 1));
        $offset = $lightness - $chroma / 2;

        if ($hue < 60) {
            [$red, $green, $blue] = [$chroma, $second, 0.0];
        } elseif ($hue < 120) {
            [$red, $green, $blue] = [$second, $chroma, 0.0];
        } elseif ($hue < 180) {
            [$red, $green, $blue] = [0.0, $chroma, $second];
        } elseif ($hue < 240) {
            [$red, $green, $blue] = [0.0, $second, $chroma];
        } elseif ($hue < 300) {
            [$red, $green, $blue] = [$second, 0.0, $chroma];
        } else {
            [$red, $green, $blue] = [$chroma, 0.0, $second];
        }

        return self::hex(
            (int) round(($red + $offset) * 255),
            (int) round(($green + $offset) * 255),
            (int) round(($blue + $offset) * 255),
        );
    }

    /** @return array{0: int, 1: int, 2: int} */
    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            (int) hexdec(substr($hex, 0, 2)),
            (int) hexdec(substr($hex, 2, 2)),
            (int) hexdec(substr($hex, 4, 2)),
        ];
    }

    /** The "r g b" triplet consumed by rgb(var(--token) / alpha) in CSS. */
    private static function triplet(string $hex): string
    {
        return implode(' ', self::rgb($hex));
    }

    private static function luminance(int $r, int $g, int $b): float
    {
        $channel = static function (int $value): float {
            $value /= 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        };

        return 0.2126 * $channel($r) + 0.7152 * $channel($g) + 0.0722 * $channel($b);
    }

    private static function hex(int $r, int $g, int $b): string
    {
        return sprintf(
            '#%02X%02X%02X',
            max(0, min(255, $r)),
            max(0, min(255, $g)),
            max(0, min(255, $b)),
        );
    }
}
