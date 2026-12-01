<?php

namespace Tests\Feature;

use App\Mail\NewStoreMail;
use App\Mail\ResetPasswordMail;
use App\Mail\VerifyEmailMail;
use App\Mail\WelcomeMail;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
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

    public function test_signing_up_sends_the_welcome_verification_and_admin_emails(): void
    {
        Mail::fake();
        config(['app.admin_email' => 'owner@dukkani.test']);

        $this->post('/register', $this->payload())->assertRedirect(route('onboarding.show'));

        Mail::assertSent(WelcomeMail::class, fn (WelcomeMail $mail) => $mail->hasTo('sara@example.com'));
        Mail::assertSent(VerifyEmailMail::class, fn (VerifyEmailMail $mail) => $mail->hasTo('sara@example.com'));
        Mail::assertSent(NewStoreMail::class, fn (NewStoreMail $mail) => $mail->hasTo('owner@dukkani.test'));
    }

    public function test_the_verify_notice_renders_for_an_unverified_seller(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get('/email/verify')
            ->assertOk()
            ->assertSee('تأكيد البريد الإلكتروني')
            ->assertSee('إعادة إرسال رابط التأكيد');
    }

    public function test_a_verified_seller_is_redirected_away_from_the_notice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/email/verify')
            ->assertRedirect(route('dashboard'));
    }

    public function test_a_signed_link_verifies_the_email(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'sara@example.com']);

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('dashboard'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_link_with_the_wrong_hash_is_rejected(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'sara@example.com']);

        // Validly signed, but the hash points at somebody else's address.
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1('someone-else@example.com'),
        ]);

        $this->actingAs($user)->get($url)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_tampered_signed_link_is_rejected(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'sara@example.com']);

        $url = str_replace(
            sha1($user->email),
            sha1('tampered@example.com'),
            URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ])
        );

        $this->actingAs($user)->get($url)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_an_expired_verification_link_is_rejected(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'sara@example.com']);

        $url = URL::temporarySignedRoute('verification.verify', now()->subMinute(), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertForbidden();
    }

    public function test_resend_sends_a_fresh_verification_email(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create(['email' => 'sara@example.com']);

        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertRedirect()
            ->assertSessionHas('status');

        Mail::assertSent(VerifyEmailMail::class, fn (VerifyEmailMail $mail) => $mail->hasTo('sara@example.com'));
    }

    public function test_resend_is_throttled_after_three_attempts(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();

        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($user)
                ->post('/email/verification-notification')
                ->assertRedirect();
        }

        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertStatus(429);
    }

    public function test_an_unverified_seller_can_still_use_the_dashboard_and_storefront(): void
    {
        $user = User::factory()->unverified()->create(['name' => 'سارة']);
        $store = Store::create([
            'owner_id' => $user->id,
            'name' => 'Amal Bakes',
            'slug' => 'amal-bakes',
            'phone' => '0791111001',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('لم يتم تأكيد بريدك الإلكتروني');

        $this->get('/s/'.$store->slug)->assertOk();
    }

    public function test_the_four_emails_render_in_arabic_rtl(): void
    {
        $user = User::factory()->create(['name' => 'سارة']);
        $store = Store::create([
            'owner_id' => $user->id,
            'name' => 'Amal Bakes',
            'slug' => 'amal-bakes',
            'phone' => '0791111001',
            'city' => 'عمّان',
        ]);

        $mails = [
            'welcome' => [new WelcomeMail($user, $store), 'زيارة المتجر'],
            'verify' => [new VerifyEmailMail($user, 'https://app.dukkani.jo/email/verify/1/hash'), 'تأكيد البريد الإلكتروني'],
            'reset' => [new ResetPasswordMail($user, 'https://app.dukkani.jo/reset-password/token'), 'إعادة تعيين كلمة المرور'],
            'new-store' => [new NewStoreMail($user, $store), 'متجر جديد على دكّاني'],
        ];

        foreach ($mails as $name => [$mail, $needle]) {
            $html = $mail->render();

            $this->assertStringContainsString('lang="ar"', $html, $name);
            $this->assertStringContainsString('dir="rtl"', $html, $name);
            $this->assertStringContainsString($needle, $html, $name);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        return [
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
        ];
    }
}
