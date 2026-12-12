<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\StoreType;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Services\OrderService;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTypeAndStockTest extends TestCase
{
    use RefreshDatabase;

    protected Store $bakery;

    protected Store $fashion;

    protected Store $gifts;

    protected Store $general;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        $this->bakery = Store::where('slug', 'amal-bakes')->firstOrFail();
        $this->fashion = Store::where('slug', 'leila-style')->firstOrFail();
        $this->gifts = Store::where('slug', 'lamsa-gifts')->firstOrFail();
        $this->general = Store::where('slug', 'raffi-market')->firstOrFail();
    }

    public function test_each_store_type_renders_its_own_storefront_theme(): void
    {
        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertSee('theme-fashion', false)
            ->assertSee('تسوّق الآن')
            ->assertSee('ليلى ستايل');

        $this->get(route('storefront.home', $this->bakery))
            ->assertOk()
            ->assertSee('theme-food', false)
            ->assertSee('المنيو');
    }

    public function test_every_store_type_renders_a_distinct_home_design(): void
    {
        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertSee('مختارات المحرر')
            ->assertSee('اختاري من أين تبدئين');

        $this->get(route('storefront.home', $this->gifts))
            ->assertOk()
            ->assertSee('theme-gifts', false)
            ->assertSee('بوكس الشهر')
            ->assertSee('ثلاث خطوات، والهدية في طريقها');

        $this->get(route('storefront.home', $this->general))
            ->assertOk()
            ->assertSee('theme-general', false)
            ->assertSee('تسوّق حسب القسم')
            ->assertSee('الأكثر طلباً الآن');

        $this->get(route('storefront.home', $this->bakery))
            ->assertOk()
            ->assertSee('حلويات يحبها عملاؤنا');
    }

    public function test_gift_and_general_menus_use_their_own_catalog_copy(): void
    {
        $this->get(route('storefront.menu', $this->gifts))
            ->assertOk()
            ->assertSee('اختاري هدية تفرح من يستلمها')
            ->assertSee('هدية جاهزة');

        $this->get(route('storefront.menu', $this->general))
            ->assertOk()
            ->assertSee('كل اللي تحتاجه، بمكان واحد.')
            ->assertSee('منتج متاح');
    }

    public function test_the_owner_can_override_the_palette_with_a_custom_colour(): void
    {
        $this->actingAs($this->fashion->owner)
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '#1f6f78',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertSame('#1F6F78', $this->fashion->theme_color);
        $this->assertSame('#1F6F78', $this->fashion->palette()['brand']);

        $palette = $this->fashion->palette();

        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertSee('--color-brand: #1F6F78', false)
            ->assertSee('--color-brand-dark: '.$palette['brand_dark'], false)
            ->assertSee('--color-brand-soft: '.$palette['brand_soft'], false)
            ->assertSee('--color-canvas: '.$palette['canvas'], false)
            ->assertSee('--color-surface: '.$palette['surface'], false)
            ->assertSee('--color-elevated: '.$palette['elevated'], false)
            ->assertSee('--color-ink: '.$palette['ink'], false)
            ->assertSee('--color-ink-soft: '.$palette['ink_soft'], false)
            ->assertSee('--color-muted: '.$palette['muted'], false)
            ->assertSee('--color-line: '.$palette['line'], false)
            ->assertSee('--color-night: '.$palette['night'], false)
            ->assertSee('--brand-rgb: '.$palette['brand_rgb'], false)
            ->assertSee('html.dark body.theme-fashion', false)
            ->assertSee('--color-brand: '.$palette['brand_dark_mode'], false)
            ->assertSee('--color-brand-dark: '.$palette['brand_dark_mode_link'], false)
            ->assertSee('--color-brand-soft: '.$palette['brand_soft_dark'], false)
            ->assertSee('--color-canvas: '.$palette['canvas_dark'], false)
            ->assertSee('--color-surface: '.$palette['surface_dark'], false)
            ->assertSee('--color-elevated: '.$palette['elevated_dark'], false)
            ->assertSee('--color-ink: '.$palette['ink_dark'], false)
            ->assertSee('--color-ink-soft: '.$palette['ink_soft_dark'], false)
            ->assertSee('--color-muted: '.$palette['muted_dark'], false)
            ->assertSee('--color-line: '.$palette['line_dark'], false)
            ->assertSee('--color-night: '.$palette['night_dark'], false)
            ->assertSee('--brand-rgb: '.$palette['brand_dark_mode_rgb'], false)
            ->assertSee('--brand-light-rgb: '.$palette['brand_dark_mode_link_rgb'], false)
            ->assertSee('--brand-hover: '.$palette['brand_dark'], false)
            ->assertSee('theme-fashion', false);
    }

    public function test_the_dashboard_uses_its_own_custom_palette(): void
    {
        $this->fashion->update(['dashboard_theme_color' => '#1F6F78']);
        $palette = $this->fashion->dashboardPalette();

        $this->actingAs($this->fashion->owner->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('--color-canvas: '.$palette['canvas'], false)
            ->assertSee('--color-brand: #1F6F78', false)
            ->assertSee('html.dark body', false)
            ->assertSee('window.DukkaniPalette', false)
            ->assertSee('"brand":"#1F6F78"', false);

        // The storefront keeps its own default palette.
        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertDontSee('--color-brand: #1F6F78', false);
    }

    public function test_clearing_the_storefront_colour_returns_only_the_storefront_to_default(): void
    {
        $this->fashion->update([
            'theme_color' => '#1F6F78',
            'dashboard_theme_color' => '#B25C38',
        ]);

        $this->actingAs($this->fashion->owner)
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '',
                'dashboard_theme_color' => '#B25C38',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertNull($this->fashion->theme_color);
        $this->assertSame('#B25C38', $this->fashion->dashboard_theme_color);
        $this->assertSame([], $this->fashion->palette());

        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertDontSee('--color-brand: #1F6F78', false)
            ->assertDontSee('--color-canvas:', false);

        // The dashboard colour is untouched by the storefront reset.
        $this->actingAs($this->fashion->owner->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('--color-brand: '.$this->fashion->dashboardPalette()['brand'], false);
    }

    public function test_an_invalid_store_colour_is_rejected(): void
    {
        $this->actingAs($this->fashion->owner)
            ->from(route('settings.index', ['tab' => 'profile']))
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => 'teal',
            ])
            ->assertSessionHasErrors('theme_color');

        $this->assertNull($this->fashion->refresh()->theme_color);
    }

    public function test_a_product_without_an_image_uses_the_store_type_placeholder(): void
    {
        $this->assertSame(asset('images/placeholder-product.svg'), Product::placeholderUrl(StoreType::Food));
        $this->assertSame(asset('images/placeholder-fashion.svg'), Product::placeholderUrl(StoreType::Fashion));
        $this->assertSame(asset('images/placeholder-gifts.svg'), Product::placeholderUrl(StoreType::Gifts));
        $this->assertSame(asset('images/placeholder-general.svg'), Product::placeholderUrl(StoreType::General));

        $this->productWithoutImage($this->gifts, 'test-gift-box');
        $this->get(route('storefront.menu', $this->gifts))
            ->assertOk()
            ->assertSee('images/placeholder-gifts.svg', false);

        $this->productWithoutImage($this->fashion, 'test-fashion-piece');
        $this->get(route('storefront.menu', $this->fashion))
            ->assertOk()
            ->assertSee('images/placeholder-fashion.svg', false);
    }

    public function test_store_and_dashboard_colours_are_independent(): void
    {
        $this->fashion->update([
            'theme_color' => '#1F6F78',
            'dashboard_theme_color' => '#B25C38',
        ]);

        $dashboard = $this->fashion->dashboardPalette();

        $this->get(route('storefront.home', $this->fashion))
            ->assertOk()
            ->assertSee('--color-brand: #1F6F78', false)
            ->assertDontSee('--color-brand: '.$dashboard['brand'], false);

        $this->actingAs($this->fashion->owner->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('--color-brand: '.$dashboard['brand'], false)
            ->assertDontSee('--color-brand: #1F6F78', false);
    }

    public function test_changing_one_colour_never_resets_the_other(): void
    {
        $this->fashion->update([
            'theme_color' => '#1F6F78',
            'dashboard_theme_color' => '#B25C38',
        ]);

        $this->actingAs($this->fashion->owner)
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '#2F6B57',
                'dashboard_theme_color' => '#B25C38',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertSame('#2F6B57', $this->fashion->theme_color);
        $this->assertSame('#B25C38', $this->fashion->dashboard_theme_color);

        // Clearing the storefront colour leaves the dashboard colour untouched.
        $this->actingAs($this->fashion->owner->fresh())
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '',
                'dashboard_theme_color' => '#B25C38',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertNull($this->fashion->theme_color);
        $this->assertSame('#B25C38', $this->fashion->dashboard_theme_color);

        // Clearing the dashboard colour leaves the storefront colour untouched.
        $this->fashion->update(['theme_color' => '#1F6F78']);

        $this->actingAs($this->fashion->owner->fresh())
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '#1F6F78',
                'dashboard_theme_color' => '',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertSame('#1F6F78', $this->fashion->theme_color);
        $this->assertNull($this->fashion->dashboard_theme_color);
    }

    public function test_the_profile_update_saves_both_colours(): void
    {
        $this->actingAs($this->fashion->owner)
            ->patch(route('settings.profile'), [
                'name' => $this->fashion->name,
                'slug' => $this->fashion->slug,
                'phone' => $this->fashion->phone,
                'city' => $this->fashion->city,
                'theme_color' => '#1f6f78',
                'dashboard_theme_color' => '#b25c38',
            ])
            ->assertRedirect(route('settings.index', ['tab' => 'profile']));

        $this->fashion->refresh();

        $this->assertSame('#1F6F78', $this->fashion->theme_color);
        $this->assertSame('#B25C38', $this->fashion->dashboard_theme_color);
    }

    private function productWithoutImage(Store $store, string $slug): Product
    {
        return Product::create([
            'store_id' => $store->id,
            'name' => 'منتج بلا صورة',
            'slug' => $slug,
            'price_fils' => 1000,
            'is_active' => true,
        ]);
    }

    public function test_the_ready_to_ship_menu_uses_shop_copy_and_shows_sold_out_pieces(): void
    {
        $this->get(route('storefront.menu', $this->fashion))
            ->assertOk()
            ->assertSee('قطع مختارة وجاهزة للشحن')
            ->assertSee('قطعة متاحة')
            ->assertSee('نفدت الكمية')
            ->assertSee('شمعة عود فاخرة');
    }

    public function test_instant_checkout_hides_the_schedule_and_creates_a_now_order(): void
    {
        $product = $this->abaya();
        $this->addToCart($product, quantity: 2);

        $this->get(route('storefront.checkout', $this->fashion))
            ->assertOk()
            ->assertSee('الطلب فوري')
            ->assertDontSee('name="scheduled_date"', false)
            ->assertDontSee('name="scheduled_time"', false);

        $before = $product->stock_quantity;

        $this->post(route('storefront.checkout.store', $this->fashion), $this->payload())
            ->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        $this->assertTrue($order->scheduled_at->between(now()->subMinute(), now()->addMinute()));
        $this->assertSame($before - 2, $product->refresh()->stock_quantity);
        $this->assertNull(session('cart.'.$this->fashion->id));
    }

    public function test_a_quantity_above_stock_is_rejected_when_adding_to_the_cart(): void
    {
        $product = $this->abaya();

        $this->post(route('storefront.cart.add', $this->fashion), [
            'product_id' => $product->id,
            'quantity' => $product->stock_quantity + 1,
            'options' => $this->optionPayload($product),
        ])->assertSessionHasErrors('quantity');

        $this->assertNull(session('cart.'.$this->fashion->id));
    }

    public function test_a_sold_out_product_cannot_be_added_to_the_cart(): void
    {
        $soldOut = Product::where('store_id', $this->fashion->id)->where('slug', 'oud-candle')->firstOrFail();

        $this->post(route('storefront.cart.add', $this->fashion), [
            'product_id' => $soldOut->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('product');
    }

    public function test_a_stock_change_blocks_checkout_until_the_cart_is_fixed(): void
    {
        $product = $this->abaya();
        $this->addToCart($product, quantity: 2);

        $product->update(['stock_quantity' => 1]);

        $this->get(route('storefront.cart', $this->fashion))
            ->assertOk()
            ->assertSee('الكمية المطلوبة غير متوفرة حالياً');

        $this->get(route('storefront.checkout', $this->fashion))
            ->assertRedirect(route('storefront.cart', $this->fashion));
    }

    public function test_cancelling_an_instant_order_returns_the_stock(): void
    {
        $product = $this->abaya();
        $this->addToCart($product, quantity: 3);

        $this->post(route('storefront.checkout.store', $this->fashion), $this->payload())
            ->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        $this->assertSame(5, $product->refresh()->stock_quantity);

        app(OrderService::class)->transition($order, OrderStatus::Cancelled);

        $this->assertSame(8, $product->refresh()->stock_quantity);
    }

    public function test_a_ready_to_ship_product_can_start_tracking_stock_from_the_dashboard(): void
    {
        $product = $this->abaya();

        $this->actingAs($this->fashion->owner)
            ->patch(route('products.update', $product), [
                'name' => $product->name,
                'price' => '42.000',
                'is_active' => '1',
                'track_stock' => '1',
                'stock_quantity' => 7,
            ])
            ->assertRedirect(route('products.index'));

        $product->refresh();

        $this->assertTrue($product->tracksStock());
        $this->assertSame(7, $product->stock_quantity);
    }

    /** The featured linen abaya has a required size option and eight pieces. */
    protected function abaya(): Product
    {
        return Product::where('store_id', $this->fashion->id)->where('slug', 'black-linen-abaya')->firstOrFail();
    }

    /** @return array<int, int> */
    protected function optionPayload(Product $product): array
    {
        $payload = [];

        foreach ($product->options()->with('values')->get() as $option) {
            if ($option->is_required) {
                $payload[$option->id] = $option->values->first()->id;
            }
        }

        return $payload;
    }

    protected function addToCart(Product $product, int $quantity = 1): void
    {
        $this->post(route('storefront.cart.add', $this->fashion), [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'options' => $this->optionPayload($product),
        ])->assertRedirect();
    }

    /** @return array<string, mixed> */
    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'نور الخالدي',
            'phone' => '0791111001',
            'fulfillment_type' => 'delivery',
            'delivery_address' => 'عمّان، عبدون، شارع الأمير هاشم، بناية ١٤',
            'payment_method' => 'cash',
            'consent' => '1',
        ], $overrides);
    }
}
