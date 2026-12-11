<?php

namespace Tests\Feature;

use App\Enums\Community;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/fad/forgot-password')->assertOk()->assertInertia(
            fn ($p) => $p->component('Auth/ForgotPassword')
                ->where('community.key', 'fad')
        );
    }

    public function test_forgot_password_sends_reset_notification(): void
    {
        Notification::fake();
        $u = User::factory()->create(['community' => Community::FAD]);

        $this->post('/fad/forgot-password', ['email' => $u->email])
            ->assertRedirect();

        Notification::assertSentTo($u, ResetPassword::class);
    }

    public function test_forgot_password_unknown_email_is_uniform_and_sends_nothing(): void
    {
        Notification::fake();

        $this->post('/fad/forgot-password', ['email' => 'tidak-ada@lafagen.test'])
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertNothingSent();
    }

    public function test_reset_password_page_renders_with_token(): void
    {
        $u = User::factory()->create(['community' => Community::FAD]);
        $token = Password::broker()->createToken($u);

        $this->get('/reset-password/'.$token.'?email='.urlencode($u->email))
            ->assertOk()
            ->assertInertia(fn ($p) => $p->component('Auth/ResetPassword')
                ->where('email', $u->email)
                ->where('token', $token));
    }

    public function test_reset_password_updates_password(): void
    {
        $u = User::factory()->create(['community' => Community::FAD]);
        $token = Password::broker()->createToken($u);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $u->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertRedirect('/fad/login');

        $this->assertTrue(Hash::check('PasswordBaru123', $u->fresh()->password));
    }

    public function test_reset_password_rejects_invalid_token(): void
    {
        $u = User::factory()->create(['community' => Community::FAD]);

        $this->post('/reset-password', [
            'token' => 'token-palsu',
            'email' => $u->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $u->fresh()->password));
    }

    public function test_reset_password_requires_valid_confirmation_and_length(): void
    {
        $u = User::factory()->create(['community' => Community::FAD]);
        $token = Password::broker()->createToken($u);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $u->email,
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['password']);
    }

    public function test_forgot_password_route_is_community_scoped(): void
    {
        $this->get('/tidak-ada/forgot-password')->assertNotFound();
    }

    public function test_reset_password_requires_combination(): void
    {
        $u = User::factory()->create(['community' => Community::FAD]);
        $token = Password::broker()->createToken($u);

        // Tanpa huruf besar → ditolak kebijakan kombinasi.
        $this->post('/reset-password', [
            'token' => $token,
            'email' => $u->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $u->fresh()->password));
    }
}
