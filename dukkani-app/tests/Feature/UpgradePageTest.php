<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpgradePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_upgrade_page_shows_the_starter_price_and_a_prefilled_whatsapp_link(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->get(route('upgrade'))
            ->assertOk()
            ->assertSee('Starter')
            ->assertSee('29')
            ->assertSee('كيف تتدرّج الخطط')
            ->assertSee('wa.me', false)
            ->assertSee(rawurlencode($store->name), false);
    }

    public function test_the_upgrade_page_no_longer_offers_cliq(): void
    {
        [$user] = $this->seller();

        $this->actingAs($user)
            ->get(route('upgrade'))
            ->assertOk()
            ->assertDontSee('CliQ')
            ->assertDontSee('طريقة الدفع')
            ->assertSee('الترقية عبر واتساب');
    }

    public function test_the_price_follows_the_store_currency(): void
    {
        [$user] = $this->seller(['currency' => 'ILS']);

        $this->actingAs($user)
            ->get(route('upgrade'))
            ->assertOk()
            ->assertSee('131');
    }

    public function test_a_store_without_a_local_price_sees_the_usd_fallback(): void
    {
        [$user] = $this->seller(['currency' => 'SAR', 'country_code' => '966']);

        $this->actingAs($user)
            ->get(route('upgrade'))
            ->assertOk()
            ->assertSee('39 $')
            ->assertDontSee('29 ر.س');
    }

    public function test_the_settings_page_links_to_the_full_upgrade_screen(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee(route('upgrade'), false)
            ->assertSee('الترقية عبر واتساب')
            ->assertSee('wa.me', false)
            ->assertSee(rawurlencode($store->name), false);
    }

    public function test_the_settings_plan_section_hides_whatsapp_during_the_trial(): void
    {
        [$user] = $this->seller([
            'plan' => 'starter',
            'is_trial' => true,
            'plan_expires_at' => now()->addDays(2),
        ]);

        $this->actingAs($user)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('قيمة خطتك الحالية')
            ->assertDontSee('الترقية عبر واتساب')
            ->assertDontSee('تجديد عبر واتساب')
            ->assertDontSee('تواصل عبر واتساب');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('upgrade'))->assertRedirect(route('login'));
    }

    private function seller(array $storeOverrides = []): array
    {
        $user = User::factory()->unverified()->create(['name' => 'سارة']);

        $store = Store::create(array_merge([
            'owner_id' => $user->id,
            'name' => 'Amal Bakes',
            'slug' => 'amal-bakes',
            'phone' => '0791111001',
            'whatsapp' => '0791111001',
            'city' => 'عمّان',
            'currency' => 'JOD',
            'country_code' => '962',
            'status' => 'active',
            'plan' => 'free',
            'is_trial' => false,
            'plan_expires_at' => null,
        ], $storeOverrides));

        return [$user, $store];
    }
}
