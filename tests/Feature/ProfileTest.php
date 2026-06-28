<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_portal_profile_update_without_avatar_upload_preserves_existing_avatar(): void
    {
        $user = User::factory()->create([
            'avatar' => 'avatar.png',
            'number' => '+966512345678',
            'preferred_locale' => 'en',
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/user/my-profile')
            ->post(route('user_My_Manage_Profile_Update'), [
                'name' => 'PSFM Portal User',
                'email' => $user->email,
                'number' => '+966512345678',
                'preferred_locale' => 'ar',
            ]);

        $response
            ->assertSessionMissing('error_message')
            ->assertRedirect('/user/my-profile');

        $user->refresh();

        $this->assertSame('avatar.png', $user->avatar);
        $this->assertSame('PSFM Portal User', $user->name);
        $this->assertSame('ar', $user->preferred_locale);
    }

    public function test_portal_shell_controls_do_not_use_fragment_links(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get(route('user_My_Dashboard'))
            ->assertOk()
            ->assertSee('id="nav-toggle"', false)
            ->assertSee('id="dropdownUser"', false)
            ->assertSee('aria-label="Toggle portal navigation"', false)
            ->assertDontSee('href="#"', false)
            ->assertDontSee("href='#'", false);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull(User::find($user->id));
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
