<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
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

    public function test_portal_profile_form_renders_field_guidance_without_empty_placeholders(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('user_My_profile'));

        $response
            ->assertOk()
            ->assertSee('placeholder="Full name"', false)
            ->assertSee('placeholder="+966 5X XXX XXXX"', false)
            ->assertSee('autocomplete="name"', false)
            ->assertSee('autocomplete="tel"', false)
            ->assertSee('Change Password')
            ->assertDontSee('placeholder=""', false);
    }

    public function test_portal_profile_validation_returns_field_errors_without_generic_alert(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('user_My_profile'))
            ->post(route('user_My_Manage_Profile_Update'), [
                'name' => '',
                'email' => 'not-an-email',
                'number' => 'abc',
            ]);

        $response
            ->assertSessionHasErrors(['name', 'email', 'number'])
            ->assertSessionMissing('error_message')
            ->assertRedirect(route('user_My_profile'));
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

    public function test_portal_shell_uses_psfm_branding_and_real_quick_links(): void
    {
        $user = User::factory()->create([
            'name' => 'PSFM Portal User',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('user_My_Dashboard'));

        $response
            ->assertOk()
            ->assertSee('Portal Dashboard')
            ->assertSee('aria-label="Portal quick links"', false)
            ->assertSee('href="' . route('user_My_Dashboard') . '"', false)
            ->assertSee('href="' . route('user_My_profile') . '"', false)
            ->assertSee('href="' . route('user_My_Change_Password') . '"', false)
            ->assertSee('alt="PSFM Portal User profile photo"', false)
            ->assertDontSee('Codescandy')
            ->assertDontSee('Search Entire Dashboard')
            ->assertDontSee('alt="avatar"', false);
    }

    public function test_portal_change_password_form_does_not_render_stored_password_confirmation(): void
    {
        $user = User::factory()->create([
            'password_confirmation' => 'temporary-plain-password',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('user_My_Change_Password'));

        $response
            ->assertOk()
            ->assertSee('autocomplete="current-password"', false)
            ->assertSee('autocomplete="new-password"', false)
            ->assertDontSee('temporary-plain-password', false)
            ->assertDontSee('value="temporary-plain-password"', false);

        $this->assertSame(1, substr_count($response->getContent(), '<form action="' . route('user_My_Change_Password_Update') . '"'));
    }

    public function test_portal_change_password_updates_hash_and_clears_plaintext_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('current-password'),
            'password_confirmation' => 'current-password',
        ]);

        $response = $this
            ->actingAs($user)
            ->from(route('user_My_Change_Password'))
            ->post(route('user_My_Change_Password_Update'), [
                'current_password' => 'current-password',
                'password' => 'NewSecure123!',
                'password_confirmation' => 'NewSecure123!',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('user_My_Change_Password'));

        $user->refresh();

        $this->assertTrue(Hash::check('NewSecure123!', $user->password));
        $this->assertNull($user->password_confirmation);
        if (Schema::hasColumn('users', 'password_changed_at')) {
            $this->assertNotNull($user->password_changed_at);
        }
    }

    public function test_portal_account_invoice_renders_psfm_branding_without_password_exposure(): void
    {
        $user = User::factory()->create([
            'name' => 'PSFM Portal Invoice User',
            'username' => 'psfm-portal-invoice-user',
            'password_confirmation' => 'temporary-plain-password',
            'country' => 'Saudi Arabia',
            'city' => 'Jeddah',
            'status' => 1,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('user_My_Invoice', $user->id));

        $response
            ->assertOk()
            ->assertSee('PSFM Portal Account Overview')
            ->assertSee('Portal Account Overview')
            ->assertSee('Premium Support Facility Management Company Ltd')
            ->assertSee('alt="PSFM portal account logo"', false)
            ->assertSee('Professional facility management, manpower, cleaning, maintenance, and operational support in Saudi Arabia.')
            ->assertDontSee('Empowering Innovation, Connecting the World')
            ->assertDontSee('Your source for high-quality digital products')
            ->assertDontSee('Password')
            ->assertDontSee('temporary-plain-password');
    }

    public function test_portal_account_invoice_blocks_other_users(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this
            ->actingAs($user)
            ->get(route('user_My_Invoice', $otherUser->id))
            ->assertForbidden();
    }

    public function test_portal_account_invoice_download_returns_pdf_for_owner(): void
    {
        $user = User::factory()->create([
            'name' => 'PSFM Portal Invoice Download User',
            'username' => 'psfm-portal-invoice-download-user',
            'password_confirmation' => 'temporary-plain-password',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('user_My_Invoice_Download', $user->id));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment; filename="psfm-account-overview.pdf"', (string) $response->headers->get('content-disposition'));
        $this->assertStringNotContainsString('temporary-plain-password', $response->getContent());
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
