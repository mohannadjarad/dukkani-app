<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_forgot_password_page_renders_with_a_whatsapp_fallback(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('نسيتِ كلمة المرور؟')
            ->assertSee('واتساب');
    }

    public function test_a_known_email_receives_a_reset_link(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'sara@example.com']);

        $this->post('/forgot-password', ['email' => 'sara@example.com'])
            ->assertRedirect()
            ->assertSessionHas('status');

        Mail::assertSent(ResetPasswordMail::class, fn (ResetPasswordMail $mail) => $mail->hasTo('sara@example.com'));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'sara@example.com']);
    }

    public function test_an_unknown_email_gets_the_same_message_and_no_mail(): void
    {
        Mail::fake();

        $response = $this->post('/forgot-password', ['email' => 'nobody@example.com']);

        $response->assertRedirect()->assertSessionHas('status');

        // The wording is identical to the known-email case, so the form gives
        // no signal about which addresses have accounts.
        $this->assertSame(
            'إذا كان هذا البريد مسجّلاً لدينا، ستصل رسالة لإعادة تعيين كلمة المرور خلال دقائق.',
            session('status')
        );

        Mail::assertNothingSent();
    }

    public function test_a_valid_token_resets_the_password_and_logs_the_seller_in(): void
    {
        $user = User::factory()->create([
            'email' => 'sara@example.com',
            'password' => 'old-secret1',
        ]);

        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'sara@example.com',
            'password' => 'new-secret2',
            'password_confirmation' => 'new-secret2',
        ])->assertRedirect(route('dashboard'));

        $user->refresh();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('new-secret2', $user->password));
        $this->assertFalse(Hash::check('old-secret1', $user->password));
    }

    public function test_the_reset_form_renders_with_the_email_prefilled(): void
    {
        $user = User::factory()->create(['email' => 'sara@example.com']);
        $token = Password::broker()->createToken($user);

        $this->get('/reset-password/'.$token.'?email=sara@example.com')
            ->assertOk()
            ->assertSee('sara@example.com', false)
            ->assertSee('name="token"', false)
            ->assertSee('واتساب');
    }

    public function test_a_tampered_token_is_rejected_with_a_friendly_arabic_error(): void
    {
        $user = User::factory()->create(['email' => 'sara@example.com']);
        $token = Password::broker()->createToken($user);

        $this->from('/reset-password/'.$token)
            ->post('/reset-password', [
                'token' => $token.'tampered',
                'email' => 'sara@example.com',
                'password' => 'new-secret2',
                'password_confirmation' => 'new-secret2',
            ])
            ->assertRedirect('/reset-password/'.$token)
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_an_expired_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'sara@example.com']);
        $token = Password::broker()->createToken($user);

        DB::table('password_reset_tokens')
            ->where('email', 'sara@example.com')
            ->update(['created_at' => now()->subMinutes(61)]);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'sara@example.com',
            'password' => 'new-secret2',
            'password_confirmation' => 'new-secret2',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_the_sixth_forgot_password_request_from_one_ip_is_throttled(): void
    {
        Mail::fake();

        User::factory()->create(['email' => 'sara@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/forgot-password', ['email' => 'sara@example.com'])->assertRedirect();
        }

        $this->post('/forgot-password', ['email' => 'sara@example.com'])->assertStatus(429);
    }
}
