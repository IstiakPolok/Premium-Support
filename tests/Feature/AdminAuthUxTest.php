<?php

namespace Tests\Feature;

use App\Models\Logo;
use Tests\TestCase;

class AdminAuthUxTest extends TestCase
{
    public function test_admin_login_renders_polished_auth_portal(): void
    {
        $this
            ->get(route('admin_Login'))
            ->assertOk()
            ->assertSee('psfm-admin-auth-shell')
            ->assertSee('PSFM Admin Portal')
            ->assertSee('Secure PSFM operations access')
            ->assertSee('Review-first automation')
            ->assertSee('Sign in securely');
    }

    public function test_disabled_admin_register_view_has_no_missing_submit_route(): void
    {
        Logo::query()->firstOrCreate([], [
            'favicon' => 'favicon.png',
            'frontlogo' => 'frontlogo.png',
            'backlogo' => 'backlogo.png',
        ]);

        $this
            ->view('backend.auth.register', ['countries' => collect()])
            ->assertSee('Admin self-registration is disabled for PSFM security')
            ->assertSee('Create Free Account')
            ->assertDontSee('action="#"', false)
            ->assertSee('disabled', false)
            ->assertDontSee('admin_Register_DB');
    }
}
