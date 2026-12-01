<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Carbon\Carbon;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected Store $store;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        $this->store = Store::where('slug', 'amal-bakes')->firstOrFail();
    }

    public function test_checkout_requires_a_non_empty_cart(): void
    {
        $this->get(route('storefront.checkout', $this->store))
            ->assertRedirect(route('storefront.menu', $this->store));
    }

    public function test_checkout_page_renders_with_the_cart_summary(): void
    {
        $this->addToCart();

        $this->get(route('storefront.checkout', $this->store))
            ->assertOk()
            ->assertSee('إتمام الطلب')
            ->assertSee('بيانات التواصل')
            ->assertSee('طريقة الاستلام')
            ->assertSee('طريقة الدفع')
            ->assertSee('ملخص الطلب')
            ->assertSee('كيكة العسل واللوز');
    }

    public function test_checkout_links_to_the_privacy_policy_and_terms(): void
    {
        $this->addToCart();

        $this->get(route('storefront.checkout', $this->store))
            ->assertOk()
            ->assertSee('بإرسال الطلب تتم الموافقة على', false)
            ->assertSee(route('privacy'), false)
            ->assertSee(route('terms'), false);
    }

    public function test_checkout_records_the_consent_timestamp(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload())
            ->assertRedirect();

        $this->assertNotNull(Order::latest('id')->firstOrFail()->consent_at);
    }

    public function test_checkout_offers_a_whatsapp_country_code_selector(): void
    {
        $this->addToCart();

        $this->get(route('storefront.checkout', $this->store))
            ->assertOk()
            ->assertSee('name="phone_country"', false)
            ->assertSee('الأردن +962')
            ->assertSee('فلسطين +970')
            ->assertSee('فلسطين +972');
    }

    public function test_the_customer_country_code_is_used_for_the_saved_whatsapp_number(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'phone' => '0599123456',
            'phone_country' => '970',
        ]))->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        // The local zero is replaced with the country the customer picked, not
        // the store's country.
        $this->assertSame('970599123456', $order->customer->phone);
        $this->assertSame('https://wa.me/970599123456', $order->customer->whatsappLink());
    }

    public function test_both_palestinian_dial_codes_are_accepted(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'phone' => '0599123456',
            'phone_country' => '972',
        ]))->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        $this->assertSame('972599123456', $order->customer->phone);
        $this->assertSame('https://wa.me/972599123456', $order->customer->whatsappLink());
    }

    public function test_the_phone_example_follows_the_store_country(): void
    {
        // Sweets City is an Egyptian store: the field should look Egyptian,
        // not show a Jordanian-style number.
        $this->store->update(['country_code' => '20', 'currency' => 'EGP']);
        $this->addToCart();

        $this->get(route('storefront.checkout', $this->store))
            ->assertOk()
            ->assertSee('مصر +20')
            ->assertSee('placeholder="10 1234 5678"', false)
            ->assertSee('رمز الدولة +20');
    }

    public function test_an_egyptian_customer_number_is_saved_with_the_egypt_code(): void
    {
        $this->store->update(['country_code' => '20', 'currency' => 'EGP']);
        $this->addToCart();

        // The customer types her local number without the trunk zero; the
        // country code she picked completes it.
        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'phone' => '1012345678',
            'phone_country' => '20',
        ]))->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        $this->assertSame('201012345678', $order->customer->phone);
        $this->assertSame('https://wa.me/201012345678', $order->customer->whatsappLink());
    }

    public function test_an_unsupported_country_code_is_rejected(): void
    {
        $this->addToCart();

        $before = Order::count();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'phone_country' => '999',
        ]))->assertSessionHasErrors('phone_country');

        $this->assertSame($before, Order::count());
    }

    public function test_cash_delivery_order_is_created_and_updates_the_dashboard(): void
    {
        $this->addToCart();

        $response = $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'fulfillment_type' => 'delivery',
            'delivery_address' => 'عمّان، عبدون، شارع الأمير هاشم، بناية ١٤',
            'payment_method' => 'cash',
        ]));

        $order = Order::latest('id')->firstOrFail();

        $response->assertRedirect(route('track.show', $order->public_token));

        $this->assertSame(18500, $order->subtotal_fils);
        $this->assertSame(2000, $order->delivery_fee_fils);
        $this->assertSame(20500, $order->total_fils);
        $this->assertSame(20500, $order->balance_due_fils);
        $this->assertSame(1, $order->items()->count());
        $this->assertStringStartsWith('AB-', $order->number);
        $this->assertSame('962791111001', $order->customer->phone);
        $this->assertNull(session('cart.'.$this->store->id));

        $this->get(route('track.show', $order->public_token))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('وصلنا طلبك، وبانتظار التأكيد')
            ->assertSee('كيكة العسل واللوز');

        $this->actingAs($this->store->owner)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($order->number);
    }

    public function test_pickup_order_has_no_delivery_fee(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'fulfillment_type' => 'pickup',
            'delivery_address' => null,
            'payment_method' => 'cash',
        ]));

        $order = Order::latest('id')->firstOrFail();

        $this->assertSame(0, $order->delivery_fee_fils);
        $this->assertSame(18500, $order->total_fils);
        $this->assertNull($order->delivery_address);
    }

    public function test_cliq_order_pays_the_full_amount_without_a_deposit(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'payment_method' => 'cliq',
        ]));

        $order = Order::latest('id')->firstOrFail();

        $this->assertSame(20500, $order->total_fils);
        $this->assertSame(20500, $order->balance_due_fils);

        $this->get(route('track.show', $order->public_token))
            ->assertOk()
            ->assertSee('تحويل المبلغ كاملاً')
            ->assertDontSee('عربون');
    }

    public function test_schedule_outside_opening_hours_is_rejected(): void
    {
        $this->addToCart();

        $before = Order::count();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'scheduled_time' => '23:00',
        ]))->assertSessionHasErrors('scheduled_time');

        $this->assertSame($before, Order::count());
    }

    public function test_blocked_dates_are_rejected(): void
    {
        $this->addToCart();

        $blocked = $this->store->blockedDates()->firstOrFail();
        $before = Order::count();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'scheduled_date' => $blocked->date->toDateString(),
        ]))->assertSessionHasErrors('scheduled_date');

        $this->assertSame($before, Order::count());
    }

    public function test_lead_time_is_enforced(): void
    {
        $this->addToCart();

        $before = Order::count();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'scheduled_date' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors('scheduled_date');

        $this->assertSame($before, Order::count());
    }

    public function test_consent_and_delivery_address_are_required(): void
    {
        $this->addToCart();

        $this->post(route('storefront.checkout.store', $this->store), $this->payload([
            'delivery_address' => null,
            'consent' => null,
        ]))->assertSessionHasErrors(['delivery_address', 'consent']);
    }

    public function test_unknown_tracking_token_returns_not_found(): void
    {
        $this->get(route('track.show', (string) Str::uuid()))->assertNotFound();
    }

    private function addToCart(int $quantity = 1): void
    {
        $product = Product::where('slug', 'honey-almond-cake')->firstOrFail();
        $option = $product->options()->where('is_required', true)->firstOrFail();
        $value = $option->values()->firstOrFail();

        $this->post(route('storefront.cart.add', $this->store), [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'options' => [$option->id => $value->id],
        ])->assertRedirect();
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'نور الخالدي',
            'phone' => '0791111001',
            'fulfillment_type' => 'delivery',
            'delivery_address' => 'عمّان، عبدون، شارع الأمير هاشم، بناية ١٤',
            'scheduled_date' => $this->openDate()->toDateString(),
            'scheduled_time' => '12:00',
            'payment_method' => 'cash',
            'customer_notes' => 'مناسبة عائلية صغيرة.',
            'consent' => '1',
        ], $overrides);
    }

    private function openDate(): Carbon
    {
        $date = now()->startOfDay()->addDays(5);

        for ($offset = 0; $offset < 45; $offset++) {
            $hours = $this->store->hours()->where('day_of_week', $date->dayOfWeek)->first();

            if ($hours
                && ! $hours->is_closed
                && ! $this->store->blockedDates()->whereDate('date', $date->toDateString())->exists()) {
                return $date->copy();
            }

            $date->addDay();
        }

        $this->fail('No open date found for the demo store.');
    }
}
