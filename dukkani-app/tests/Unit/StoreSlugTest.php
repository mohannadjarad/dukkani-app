<?php

namespace Tests\Unit;

use App\Models\Store;
use App\Models\User;
use App\Support\StoreSlug;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class StoreSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_arabic_names_get_a_non_empty_slug(): void
    {
        $slug = StoreSlug::make('أم عمار للحلويات');

        $this->assertNotSame('', $slug);
        $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug);
        $this->assertSame('am-aamar-llhloyat', $slug);
    }

    public function test_names_without_transliterable_characters_get_a_random_fallback(): void
    {
        $slug = StoreSlug::make('🎂🎂');

        $this->assertMatchesRegularExpression('/^store-[a-z0-9]{6}$/', $slug);
    }

    public function test_duplicate_names_get_a_numeric_suffix(): void
    {
        $this->assertSame('amal-bakes', StoreSlug::make('Amal Bakes'));

        $this->makeStore('amal-bakes');
        $this->assertSame('amal-bakes-2', StoreSlug::make('Amal Bakes'));

        $this->makeStore('amal-bakes-2');
        $this->assertSame('amal-bakes-3', StoreSlug::make('Amal Bakes'));
    }

    public function test_reserved_slugs_are_detected(): void
    {
        $this->assertTrue(StoreSlug::isReserved('admin'));
        $this->assertTrue(StoreSlug::isReserved('api'));
        $this->assertTrue(StoreSlug::isReserved('register'));
        $this->assertTrue(StoreSlug::isReserved(' ADMIN '));
        $this->assertFalse(StoreSlug::isReserved('amal-bakes'));
    }

    public function test_an_explicit_reserved_slug_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StoreSlug::make('Amal Bakes', 'admin');
    }

    public function test_generated_slugs_avoid_the_reserved_list(): void
    {
        $this->assertSame('admin-store', StoreSlug::make('Admin'));
    }

    private function makeStore(string $slug): Store
    {
        return Store::create([
            'owner_id' => User::factory()->create()->id,
            'name' => 'Test Store',
            'slug' => $slug,
            'phone' => '0599000000',
        ]);
    }
}
