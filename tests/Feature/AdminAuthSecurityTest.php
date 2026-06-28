<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthSecurityTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): Admin
    {
        return Admin::create([
            'name' => 'Security Test Admin',
            'username' => 'security-admin-' . uniqid(),
            'email' => 'security-admin-' . uniqid() . '@example.test',
            'type' => 'limited',
            'role_preset' => 'custom',
            'permissions' => ['dashboard.view'],
            'password' => Hash::make('password'),
            'password_confirmation' => 'password',
            'status' => 1,
        ]);
    }

    public function test_admin_login_is_rate_limited_after_repeated_failures(): void
    {
        $admin = $this->admin();
        $login = $admin->email;
        RateLimiter::clear(strtolower($login) . '|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin_Login'), [
                'login' => $login,
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->from(route('admin_Login'))->post(route('admin_Login'), [
            'login' => $login,
            'password' => 'wrong-password',
        ])->assertRedirect(route('admin_Login'));

        $this->assertGuest('admin');
        RateLimiter::clear(strtolower($login) . '|127.0.0.1');
    }

    public function test_admin_logout_requires_post_and_invalidates_session(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin_Logout_Legacy'))
            ->assertRedirect(route('backend_Home_Index'));

        $this->assertTrue(Auth::guard('admin')->check());

        $this->post(route('admin_Logout'))
            ->assertRedirect(route('admin_Login'));

        $this->assertGuest('admin');
    }
}
