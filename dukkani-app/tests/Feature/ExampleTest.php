<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_shows_the_landing_page_when_no_store_exists(): void
    {
        config(['app.demo_mode' => false, 'app.default_store_slug' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee('كيف يعمل')
            ->assertSee(route('login'), false);
    }
}
