<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\StoreHour;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.self_serve' => true,
            'app.demo_mode' => false,
        ]);
    }

    public function test_the_registration_page_renders_when_self_serve_is_enabled(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('متجرك يبدأ من هنا')
            ->assertSee('اسم المتجر')
            ->assertSee('إنشاء متجر مجاني');
    }

    public function test_registration_is_not_found_when_self_serve_is_off(): void
    {
        config(['app.self_serve' => false]);

        $this->get('/register')->assertNotFound();
        $this->post('/register', $this->payload())->assertNotFound();
    }

    public function test_registration_is_not_found_in_demo_mode(): void
    {
        config(['app.demo_mode' => true]);

        $this->get('/register')->assertNotFound();
        $this->post('/register', $this->payload())->assertNotFound();
    }

    public function test_a_new_seller_gets_a_user_store_hours_and_a_trial(): void
    {
        $this->post('/register', $this->payload([
            'store_name' => 'حلويات أم عمار',
            'slug' => '',
            'whatsapp' => '079 111 1001',
            'country_code' => '970',
            'city' => 'جنين',
            'signup_source' => 'instagram',
        ]))->assertRedirect(route('onboarding.show'))
            ->assertSessionHas('status');

        $user = User::where('email', 'sara@example.com')->firstOrFail();
        $store = $user->store()->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('سارة أحمد', $user->name);
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertNotNull($user->last_login_at);
        $this->assertSame('127.0.0.1', $user->signup_ip);
        $this->assertSame('instagram', $user->signup_source);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $this->assertSame('حلويات أم عمار', $store->name);
        $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $store->slug);
        $this->assertSame('079 111 1001', $store->phone);
        $this->assertSame('079 111 1001', $store->whatsapp);
        $this->assertSame('ILS', $store->currency);
        $this->assertSame('Asia/Hebron', $store->timezone);
        $this->assertSame('970', $store->country_code);
        $this->assertSame('active', $store->status);
        $this->assertNull($store->onboarding_completed_at);
        $this->assertSame(7, StoreHour::where('store_id', $store->id)->count());
        $this->assertSame('starter', $store->plan);
        $this->assertTrue($store->is_trial);
        $this->assertNotNull($store->plan_expires_at);
    }

    public function test_the_dashboard_renders_for_a_brand_new_store(): void
    {
        $this->post('/register', $this->payload());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('نظرة عامة');
    }

    public function test_the_storefront_is_live_right_after_registration(): void
    {
        $this->post('/register', $this->payload([
            'store_name' => 'حلويات أم عمار',
            'slug' => '',
        ]));

        $store = Store::firstOrFail();

        $this->get('/s/'.$store->slug)
            ->assertOk()
            ->assertSee($store->name);
    }

    public function test_email_is_stored_in_lowercase(): void
    {
        $this->post('/register', $this->payload(['email' => 'SARA@Example.COM']));

        $this->assertDatabaseHas('users', ['email' => 'sara@example.com']);
    }

    public function test_signup_source_is_captured_from_a_campaign_link(): void
    {
        $this->post('/register?utm_source=instagram&utm_medium=story', $this->payload());

        $this->assertSame('instagram/story', User::firstOrFail()->signup_source);
    }

    public function test_arabic_store_name_gets_a_url_safe_slug(): void
    {
        $this->post('/register', $this->payload([
            'store_name' => 'أم عمار للحلويات',
            'slug' => '',
        ]));

        $slug = Store::firstOrFail()->slug;

        $this->assertNotSame('', $slug);
        $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug);
    }

    public function test_a_custom_slug_is_used(): void
    {
        $this->post('/register', $this->payload(['slug' => 'amal-sweets']));

        $this->assertSame('amal-sweets', Store::firstOrFail()->slug);
    }

    public function test_a_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'sara@example.com']);

        $this->post('/register', $this->payload())
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(1, User::count());
        $this->assertSame(0, Store::count());
    }

    public function test_a_duplicate_slug_is_rejected(): void
    {
        $owner = User::factory()->create();

        Store::create([
            'owner_id' => $owner->id,
            'name' => 'Existing Store',
            'slug' => 'taken-slug',
            'phone' => '0791111001',
        ]);

        $this->post('/register', $this->payload(['slug' => 'taken-slug']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, User::count());
    }

    public function test_a_reserved_slug_is_rejected(): void
    {
        $this->post('/register', $this->payload(['slug' => 'admin']))
            ->assertSessionHasErrors('slug');
    }

    public function test_an_invalid_country_is_rejected(): void
    {
        $this->post('/register', $this->payload(['country_code' => '999']))
            ->assertSessionHasErrors('country_code');
    }

    public function test_a_weak_password_without_a_number_is_rejected(): void
    {
        $this->post('/register', $this->payload([
            'password' => 'password',
            'password_confirmation' => 'password',
        ]))->assertSessionHasErrors('password');
    }

    public function test_a_weak_password_without_a_letter_is_rejected(): void
    {
        $this->post('/register', $this->payload([
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]))->assertSessionHasErrors('password');
    }

    public function test_terms_must_be_accepted(): void
    {
        $this->post('/register', $this->payload(['terms' => null]))
            ->assertSessionHasErrors('terms');
    }

    public function test_a_honeypot_submission_is_rejected(): void
    {
        $this->post('/register', $this->payload(['website' => 'https://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, User::count());
    }

    public function test_a_whatsapp_number_needs_digits(): void
    {
        $this->post('/register', $this->payload(['whatsapp' => '+++++++']))
            ->assertSessionHasErrors('whatsapp');
    }

    public function test_a_mail_failure_does_not_block_registration(): void
    {
        Event::listen(Registered::class, function (): void {
            throw new RuntimeException('SMTP is down');
        });

        $this->post('/register', $this->payload())
            ->assertRedirect(route('onboarding.show'));

        $this->assertDatabaseHas('users', ['email' => 'sara@example.com']);
        $this->assertDatabaseHas('stores', ['slug' => 'amal-bakes']);
        $this->assertAuthenticated();
    }

    public function test_the_sixth_signup_from_the_same_ip_is_throttled(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/register', $this->payload([
                'email' => "seller{$i}@example.com",
                'store_name' => "Store {$i}",
                'slug' => "store-{$i}",
            ]))->assertRedirect(route('onboarding.show'));

            $this->post('/logout');
        }

        $this->post('/register', $this->payload([
            'email' => 'seller6@example.com',
            'store_name' => 'Store 6',
            'slug' => 'store-6',
        ]))->assertStatus(429);
    }

    public function test_the_login_page_links_to_registration_when_self_serve_is_enabled(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('إنشاء متجر مجاني')
            ->assertSee(route('register'), false);
    }

    public function test_the_login_page_hides_the_registration_link_in_demo_mode(): void
    {
        config(['app.demo_mode' => true]);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('إنشاء متجر مجاني');
    }

    public function test_authenticated_sellers_are_redirected_away_from_registration(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/register')
            ->assertRedirect(route('dashboard'));
    }

    public function test_a_food_store_starts_with_scheduled_orders(): void
    {
        $this->post('/register', $this->payload([
            'store_type' => 'food',
            'slug' => 'um-ammar-sweets',
            'email' => 'um-ammar@example.com',
        ]))->assertRedirect(route('onboarding.show'));

        $store = Store::where('slug', 'um-ammar-sweets')->firstOrFail();

        $this->assertSame('food', $store->store_type->value);
        $this->assertSame('scheduled', $store->order_mode->value);
    }

    public function test_a_ready_to_ship_store_starts_with_instant_orders(): void
    {
        $this->post('/register', $this->payload([
            'store_type' => 'fashion',
            'slug' => 'leila-shop',
            'email' => 'leila@example.com',
        ]))->assertRedirect(route('onboarding.show'));

        $store = Store::where('slug', 'leila-shop')->firstOrFail();

        $this->assertSame('fashion', $store->store_type->value);
        $this->assertSame('instant', $store->order_mode->value);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
            'store_name' => 'Amal Bakes',
            'slug' => 'amal-bakes',
            'country_code' => '962',
            'city' => 'عمّان',
            'whatsapp' => '0791111001',
        ], $overrides);
    }
}
