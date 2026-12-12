<?php

namespace Tests\Unit;

use App\Support\StorePalette;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StorePaletteTest extends TestCase
{
    /** @return array<string, array{0: ?string}> */
    public static function invalidColours(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'short hex' => ['#fff'],
            'named colour' => ['teal'],
            'missing hash' => ['1F6F78'],
        ];
    }

    #[DataProvider('invalidColours')]
    public function test_invalid_colours_return_no_tokens(?string $colour): void
    {
        $this->assertSame([], StorePalette::tokens($colour));
    }

    public function test_it_derives_the_light_and_dark_brand_tokens(): void
    {
        $tokens = StorePalette::tokens('#1f6f78');

        $this->assertSame('#1F6F78', $tokens['brand']);

        foreach (['brand_dark', 'brand_soft', 'brand_dark_mode', 'brand_dark_mode_link', 'brand_soft_dark'] as $token) {
            $this->assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $tokens[$token]);
            $this->assertNotSame($tokens['brand'], $tokens[$token]);
        }

        $this->assertSame('31 111 120', $tokens['brand_rgb']);
        $this->assertMatchesRegularExpression('/^\d{1,3} \d{1,3} \d{1,3}$/', $tokens['brand_dark_mode_rgb']);
        $this->assertMatchesRegularExpression('/^\d{1,3} \d{1,3} \d{1,3}$/', $tokens['brand_dark_mode_link_rgb']);
    }

    public function test_it_derives_a_tinted_neutral_palette_for_both_modes(): void
    {
        $tokens = StorePalette::tokens('#B25C38');

        $light = ['canvas', 'surface', 'elevated', 'ink', 'ink_soft', 'muted', 'line', 'night'];
        $dark = ['canvas_dark', 'surface_dark', 'elevated_dark', 'ink_dark', 'ink_soft_dark', 'muted_dark', 'line_dark', 'night_dark'];

        foreach ([...$light, ...$dark] as $token) {
            $this->assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $tokens[$token]);
        }

        $this->assertNotSame($tokens['canvas'], $tokens['canvas_dark']);
        $this->assertNotSame($tokens['ink'], $tokens['ink_dark']);
    }

    public function test_the_neutral_palette_follows_the_chosen_hue(): void
    {
        $warm = StorePalette::tokens('#B25C38');
        $cool = StorePalette::tokens('#1F6F78');

        $this->assertNotSame($warm['canvas'], $cool['canvas']);
        $this->assertNotSame($warm['surface_dark'], $cool['surface_dark']);
    }

    /** @return array<string, array{0: string}> */
    public static function readableColours(): array
    {
        return [
            'clay' => ['#B25C38'],
            'teal' => ['#1F6F78'],
            'bright yellow' => ['#FFF176'],
            'charcoal' => ['#3A3F4A'],
            'violet' => ['#7A4E8A'],
        ];
    }

    #[DataProvider('readableColours')]
    public function test_the_derived_text_stays_readable_on_the_derived_background(string $colour): void
    {
        $tokens = StorePalette::tokens($colour);

        $this->assertGreaterThan(7.0, $this->contrast($tokens['ink'], $tokens['canvas']));
        $this->assertGreaterThan(7.0, $this->contrast($tokens['ink_dark'], $tokens['canvas_dark']));
    }

    private function contrast(string $foreground, string $background): float
    {
        $lighter = max($this->luminance($foreground), $this->luminance($background));
        $darker = min($this->luminance($foreground), $this->luminance($background));

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    private function luminance(string $hex): float
    {
        $hex = ltrim($hex, '#');
        $channel = static function (string $value): float {
            $value = hexdec($value) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        };

        return 0.2126 * $channel(substr($hex, 0, 2))
            + 0.7152 * $channel(substr($hex, 2, 2))
            + 0.0722 * $channel(substr($hex, 4, 2));
    }

    public function test_a_bright_colour_is_darkened_until_white_text_is_readable(): void
    {
        $tokens = StorePalette::tokens('#FFF176');

        $this->assertNotSame('#FFF176', $tokens['brand']);
        $this->assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $tokens['brand']);
    }
}
