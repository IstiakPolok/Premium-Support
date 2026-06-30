<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response
            ->assertStatus(200)
            ->assertSee('Reset Portal Password')
            ->assertSee('Send Password Reset Link')
            ->assertSee('placeholder="name@company.com"', false)
            ->assertSee('autocomplete="email"', false)
            ->assertSee('Back to Login')
            ->assertDontSee('Sign in')
            ->assertDontSee('placeholder=""', false)
            ->assertDontSee('alt="logo-icon"', false);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response
                ->assertStatus(200)
                ->assertSee('Set New Portal Password')
                ->assertSee('Create a secure password for your approved PSFM portal account.')
                ->assertSee('autocomplete="username"', false)
                ->assertSee('placeholder="Create a secure password"', false)
                ->assertSee('placeholder="Confirm your secure password"', false)
                ->assertSee('autocomplete="new-password"', false)
                ->assertSee('Back to Login')
                ->assertDontSee('Sign in')
                ->assertDontSee('placeholder=""', false)
                ->assertDontSee('alt="logo-icon"', false);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
