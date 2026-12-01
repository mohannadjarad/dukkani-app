<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketingPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_root_url_shows_the_landing_page_with_the_signup_call_to_action(): void
    {
        config(['app.demo_mode' => false, 'app.default_store_slug' => null, 'app.self_serve' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('إنشاء متجر مجاني')
            ->assertSee(route('register'), false)
            ->assertSee(route('terms'), false)
            ->assertSee(route('privacy'), false)
            ->assertSee('شروط الاستخدام')
            ->assertSee('سياسة الخصوصية');
    }

    public function test_self_serve_landing_ignores_the_default_store_slug(): void
    {
        config([
            'app.demo_mode' => false,
            'app.self_serve' => true,
            'app.default_store_slug' => 'amal-bakes',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('إنشاء متجر مجاني');
    }

    public function test_the_landing_page_does_not_offer_signup_when_self_serve_is_off(): void
    {
        config(['app.demo_mode' => false, 'app.default_store_slug' => null, 'app.self_serve' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertDontSee(route('register'), false);
    }

    public function test_terms_page_renders_in_arabic(): void
    {
        $this->get('/terms')
            ->assertOk()
            ->assertSee('شروط الاستخدام')
            ->assertSee('من نحن')
            ->assertSee(route('privacy'), false);
    }

    public function test_privacy_page_renders_in_arabic(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('سياسة الخصوصية')
            ->assertSee('البيانات التي نجمعها')
            ->assertSee(route('terms'), false);
    }

    public function test_the_register_form_links_to_terms_and_privacy(): void
    {
        config(['app.self_serve' => true, 'app.demo_mode' => false]);

        $this->get('/register')
            ->assertOk()
            ->assertSee(route('terms'), false)
            ->assertSee(route('privacy'), false);
    }
}
