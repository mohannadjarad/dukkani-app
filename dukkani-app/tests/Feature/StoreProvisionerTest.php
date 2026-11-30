<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\StoreHour;
use App\Models\User;
use App\Services\StoreProvisioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreProvisionerTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_default_path_still_verifies_and_onboards(): void
    {
        [$user, $store] = $this->provision();

        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNotNull($store->onboarding_completed_at);
        $this->assertSame('active', $store->status);
        $this->assertSame(7, StoreHour::where('store_id', $store->id)->count());
    }

    public function test_the_self_serve_path_leaves_the_account_unverified_and_unonboarded(): void
    {
        [$user, $store] = $this->provision(verified: false, onboardingCompleted: false);

        $this->assertNull($user->email_verified_at);
        $this->assertFalse($user->hasVerifiedEmail());
        $this->assertNull($store->onboarding_completed_at);
        $this->assertSame('active', $store->status);
        $this->assertSame(7, StoreHour::where('store_id', $store->id)->count());
    }

    public function test_the_self_serve_path_still_starts_the_trial(): void
    {
        [, $store] = $this->provision(verified: false, onboardingCompleted: false);

        $this->assertSame('starter', $store->plan);
        $this->assertTrue($store->is_trial);
        $this->assertNotNull($store->plan_expires_at);
    }

    public function test_whatsapp_falls_back_to_the_store_phone(): void
    {
        [, $store] = $this->provision(whatsapp: null);

        $this->assertSame('0599123456', $store->whatsapp);
    }

    public function test_an_explicit_whatsapp_number_is_kept(): void
    {
        [, $store] = $this->provision(whatsapp: '970599123456');

        $this->assertSame('970599123456', $store->whatsapp);
    }

    public function test_the_new_signup_fields_are_mass_assignable(): void
    {
        $user = User::factory()->create([
            'terms_accepted_at' => now(),
            'signup_ip' => '203.0.113.10',
            'signup_source' => 'instagram',
        ])->fresh();

        $this->assertNotNull($user->terms_accepted_at);
        $this->assertSame('203.0.113.10', $user->signup_ip);
        $this->assertSame('instagram', $user->signup_source);
    }

    /**
     * @return array{0: User, 1: Store}
     */
    private function provision(
        ?string $whatsapp = null,
        bool $verified = true,
        bool $onboardingCompleted = true,
    ): array {
        return app(StoreProvisioner::class)->create([
            'store_name' => 'حلويات جنين',
            'slug' => 'jinin-sweets',
            'owner_name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'password' => 'secret-pass',
            'phone' => '0599123456',
            'whatsapp' => $whatsapp,
            'city' => 'جنين',
            'currency' => 'ILS',
            'country_code' => '970',
            'timezone' => 'Asia/Hebron',
        ], true, $verified, $onboardingCompleted);
    }
}
