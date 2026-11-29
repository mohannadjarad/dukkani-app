<?php

namespace App\Support;

use App\Models\Store;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Turns a store name into the public URL slug used by /s/{slug}.
 *
 * Arabic names are romanized through portable-ascii; names that cannot be
 * transliterated fall back to a random "store-xxxxxx" slug so provisioning
 * never fails on an empty string.
 */
class StoreSlug
{
    /**
     * Build a unique slug for a new store. An explicit slug from the seller is
     * rejected when it is reserved; an automatically generated one silently
     * avoids the reserved list.
     */
    public static function make(string $name, ?string $preferred = null): string
    {
        $base = static::base($preferred ?? $name);

        if ($preferred !== null && static::isReserved($base)) {
            throw new InvalidArgumentException("The store slug [{$base}] is reserved.");
        }

        if (static::isReserved($base)) {
            $base .= '-store';
        }

        return static::unique($base);
    }

    /**
     * Transliterate a name into a URL-safe base. Arabic names are romanized;
     * names with no transliterable characters get a random fallback.
     */
    public static function base(string $value): string
    {
        $slug = trim(Str::slug(trim($value), '-', 'ar'), '-');

        return $slug !== '' ? $slug : 'store-'.Str::lower(Str::random(6));
    }

    /**
     * Append -2, -3, ... until the slug is free. Reserved slugs are skipped as
     * well, so an automatically generated slug never lands on one.
     */
    public static function unique(string $base): string
    {
        $slug = $base;
        $suffix = 1;

        while (static::isReserved($slug) || Store::where('slug', $slug)->exists()) {
            $suffix++;
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }

    public static function isReserved(string $slug): bool
    {
        return in_array(Str::lower(trim($slug)), static::reserved(), true);
    }

    /**
     * @return array<int, string>
     */
    public static function reserved(): array
    {
        return array_map(
            fn (string $slug) => Str::lower($slug),
            (array) config('app.reserved_slugs', []),
        );
    }
}
