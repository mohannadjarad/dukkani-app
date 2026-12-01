<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_welcome_screen_shows_the_live_store_link(): void
    {
        [$user, $store] = $this->seller();

        // The wizard opens on the first unfinished screen and always shows the
        // live link in its header.
        $this->actingAs($user)
            ->get('/dashboard/welcome')
            ->assertOk()
            ->assertSee('متجرك جاهز')
            ->assertSee(route('storefront.home', $store), false);

        // The share screen carries the WhatsApp action.
        $this->actingAs($user)
            ->get('/dashboard/welcome?step=share')
            ->assertOk()
            ->assertSee('مشاركة على واتساب')
            ->assertSee(route('storefront.home', $store), false);
    }

    public function test_saving_the_store_screen_updates_the_name_and_advances(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.store'), ['name' => 'مخبز أمل', 'tagline' => 'خبز طازج كل صباح'])
            ->assertRedirect(route('onboarding.show', ['step' => 'location']));

        $store->refresh();
        $this->assertSame('مخبز أمل', $store->name);
        $this->assertSame('خبز طازج كل صباح', $store->tagline);
    }

    public function test_saving_the_location_screen_advances_to_the_product(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.location'), [
                'city' => 'إربد',
                'address' => 'شارع الحصن',
                'phone' => '0791111001',
                'whatsapp' => '0791111001',
            ])
            ->assertRedirect(route('onboarding.show', ['step' => 'product']));

        $store->refresh();
        $this->assertSame('إربد', $store->city);
        $this->assertSame('شارع الحصن', $store->address);
    }

    public function test_the_product_form_continues_to_the_share_screen(): void
    {
        [$user] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.product'), ['name' => 'كيكة عسل', 'price' => '9', 'step' => 'share'])
            ->assertRedirect(route('onboarding.show', ['step' => 'share']));
    }

    public function test_a_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard/welcome')->assertRedirect(route('login'));
    }

    public function test_adding_the_first_product_creates_a_featured_active_product(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.product'), ['name' => 'كيكة عسل', 'price' => '12'])
            ->assertRedirect(route('onboarding.show'));

        $product = Product::where('store_id', $store->id)->firstOrFail();

        $this->assertSame('كيكة عسل', $product->name);
        $this->assertSame(12000, $product->price_fils);
        $this->assertTrue($product->is_active);
        $this->assertTrue($product->is_featured);
        $this->assertNotSame('', $product->slug);

        // The product is live on the storefront straight away.
        $this->get('/s/'.$store->slug)->assertOk()->assertSee('كيكة عسل');
    }

    public function test_a_product_alone_does_not_complete_onboarding(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.product'), ['name' => 'كيكة عسل', 'price' => '12']);

        $this->assertNull($store->fresh()->onboarding_completed_at);
    }

    public function test_sharing_the_link_stamps_shared_at(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.shared'))
            ->assertRedirect(route('onboarding.show'));

        $this->assertNotNull($store->fresh()->shared_at);
    }

    public function test_the_whatsapp_button_marks_shared_and_redirects_to_whatsapp(): void
    {
        [$user, $store] = $this->seller();

        $next = $store->whatsappLink('تفضلوا بزيارة متجرنا');

        $this->actingAs($user)
            ->post(route('onboarding.shared'), ['next' => $next])
            ->assertRedirect($next);

        $this->assertNotNull($store->fresh()->shared_at);
    }

    public function test_the_share_redirect_refuses_an_external_url(): void
    {
        [$user, $store] = $this->seller();

        $this->actingAs($user)
            ->post(route('onboarding.shared'), ['next' => 'https://evil.example/phish'])
            ->assertRedirect(route('onboarding.show'));

        // The link is still recorded as shared; only the redirect is refused.
        $this->assertNotNull($store->fresh()->shared_at);
    }

    public function test_onboarding_completes_only_with_a_product_and_a_shared_link(): void
    {
        [$user, $store] = $this->seller();

        // Share first, then add a product — the order of the two steps must not matter.
        $this->actingAs($user)->post(route('onboarding.shared'));
        $this->assertNull($store->fresh()->onboarding_completed_at);

        $this->actingAs($user)->post(route('onboarding.product'), ['name' => 'معمول', 'price' => '7']);

        $this->assertNotNull($store->fresh()->onboarding_completed_at);
    }

    public function test_the_dashboard_shows_the_progress_card_while_onboarding_is_incomplete(): void
    {
        [$user] = $this->seller();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('أكمل إعداد متجرك');
    }

    public function test_the_dashboard_shows_the_share_card_after_onboarding(): void
    {
        [$user] = $this->seller([
            'shared_at' => now(),
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('مشاركة رابط المتجر لوصول أول طلب');
    }

    public function test_the_share_card_disappears_after_the_first_order(): void
    {
        [$user, $store] = $this->seller([
            'shared_at' => now(),
            'onboarding_completed_at' => now(),
        ]);

        $customer = Customer::create([
            'store_id' => $store->id,
            'name' => 'زبونة',
            'phone' => '0791111999',
        ]);

        Order::create([
            'store_id' => $store->id,
            'customer_id' => $customer->id,
            'number' => 'AB-260101-001',
            'status' => OrderStatus::New,
            'fulfillment_type' => 'pickup',
            'scheduled_at' => now()->addDay(),
            'subtotal_fils' => 5000,
            'total_fils' => 5000,
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('مشاركة رابط المتجر لوصول أول طلب');
    }

    public function test_onboarding_data_is_isolated_between_sellers(): void
    {
        [$userA, $storeA] = $this->seller();
        [$userB, $storeB] = $this->seller(['name' => 'متجر باء', 'slug' => 'store-b']);

        $this->actingAs($userA)
            ->post(route('onboarding.product'), ['name' => 'منتج خاص بأ', 'price' => '5']);

        // Drop seller A's flash toast so we assert on B's page, not on session
        // leftovers carried between requests in this single test.
        $this->flushSession();

        // Seller B's welcome screen must never reveal seller A's product.
        $this->actingAs($userB)
            ->get('/dashboard/welcome')
            ->assertOk()
            ->assertDontSee('منتج خاص بأ');

        $this->assertSame(1, Product::where('store_id', $storeA->id)->count());
        $this->assertSame(0, Product::where('store_id', $storeB->id)->count());
    }

    /**
     * A seller with a fresh, active trial store — the state a real signup
     * produces.
     *
     * @param  array<string, mixed>  $storeOverrides
     * @return array{0: User, 1: Store}
     */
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
            'plan' => 'starter',
            'is_trial' => true,
            'plan_expires_at' => now()->addDays(3),
            'onboarding_completed_at' => null,
            'shared_at' => null,
        ], $storeOverrides));

        return [$user, $store];
    }
}
