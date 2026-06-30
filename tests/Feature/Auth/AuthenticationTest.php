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

        $response
            ->assertStatus(200)
            ->assertSee('Approved account')
            ->assertSee('Verified profile')
            ->assertSee('Secure access')
            ->assertDontSee('admin panel')
            ->assertDontSee('ERP linked')
            ->assertDontSee('internal ERP record');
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

    public function test_employee_and_supplier_login_help_uses_client_facing_profile_copy(): void
    {
        $this
            ->get('/employee-login')
            ->assertOk()
            ->assertSee('The account must match an approved PSFM employee profile.')
            ->assertDontSee('employee record')
            ->assertDontSee('linked to a PSFM');

        $this
            ->get('/supplier-login')
            ->assertOk()
            ->assertSee('The account must match an approved PSFM supplier profile.')
            ->assertDontSee('vendor record')
            ->assertDontSee('linked to a PSFM');
    }

    public function test_arabic_support_login_screen_can_be_rendered(): void
    {
        $this
            ->get('/support-login?lang=ar')
            ->assertOk()
            ->assertSee('دعم بوابة PSFM')
            ->assertSee('name="intended_portal" value="support"', false)
            ->assertSee('حساب معتمد')
            ->assertSee('ملف مطابق')
            ->assertSee('وصول آمن')
            ->assertDontSee('ربط بسجل ERP')
            ->assertDontSee('سجل داخلي');
    }

    public function test_arabic_employee_and_supplier_login_help_uses_profile_copy(): void
    {
        $this
            ->get('/employee-login?lang=ar')
            ->assertOk()
            ->assertSee('يجب أن يكون الحساب مطابقا لملف موظف معتمد لدى PSFM.')
            ->assertDontSee('سجل موظف');

        $this
            ->get('/supplier-login?lang=ar')
            ->assertOk()
            ->assertSee('يجب أن يكون الحساب مطابقا لملف مورد معتمد لدى PSFM.')
            ->assertDontSee('سجل مورد');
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
