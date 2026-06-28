<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_support_login_screen_can_be_rendered_with_portal_copy(): void
    {
        $this
            ->get('/support-login')
            ->assertOk()
            ->assertSee('PSFM Support Portal')
            ->assertSee('name="intended_portal" value="support"', false)
            ->assertSee(route('employee_Login'), false)
            ->assertSee(route('supplier_Login'), false);
    }

    public function test_arabic_support_login_screen_can_be_rendered(): void
    {
        $this
            ->get('/support-login?lang=ar')
            ->assertOk()
            ->assertSee('دعم بوابة PSFM')
            ->assertSee('name="intended_portal" value="support"', false);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
