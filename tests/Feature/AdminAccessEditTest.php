<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminPermissionAuditLog;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessEditTest extends TestCase
{
    private array $createdAdminIds = [];

    protected function tearDown(): void
    {
        if ($this->createdAdminIds !== []) {
            AdminPermissionAuditLog::whereIn('target_admin_id', $this->createdAdminIds)->delete();
            AdminPermissionAuditLog::whereIn('actor_admin_id', $this->createdAdminIds)->delete();
            Admin::whereIn('id', $this->createdAdminIds)->delete();
        }

        parent::tearDown();
    }

    public function test_admin_with_manage_permission_can_open_admin_edit_page(): void
    {
        $actor = $this->createAdmin('actor-edit-open', ['admins.manage']);
        $target = $this->createAdmin('target-edit-open', ['blogs.view']);

        $this
            ->actingAs($actor, 'admin')
            ->get(route('backend_Admins_Edit', $target))
            ->assertOk()
            ->assertSee('Leave blank to keep current password.');
    }

    public function test_admin_access_update_without_password_keeps_existing_password(): void
    {
        $actor = $this->createAdmin('actor-edit-save', ['admins.manage']);
        $target = $this->createAdmin('target-edit-save', ['blogs.view'], 'original-password');
        $originalPasswordHash = $target->password;

        $this
            ->actingAs($actor, 'admin')
            ->from(route('backend_Admins_Edit', $target))
            ->post(route('backend_Admins_Update', $target), [
                'name' => 'Target Edit Save',
                'username' => 'target-edit-save',
                'email' => $target->email,
                'password' => '',
                'status' => 1,
                'role_preset' => 'custom',
                'permissions' => ['blogs.view', 'seo_automation.view'],
            ])
            ->assertRedirect(route('backend_Admins_Edit', $target))
            ->assertSessionHas('success_message');

        $target->refresh();

        $this->assertSame($originalPasswordHash, $target->password);
        $this->assertTrue(Hash::check('original-password', $target->password));
        $this->assertSame('original-password', $target->password_confirmation);
        $this->assertSame('custom', $target->role_preset);
        $this->assertSame(['blogs.view', 'seo_automation.view'], $target->permissions);

        $this->assertDatabaseHas('admin_permission_audit_logs', [
            'actor_admin_id' => $actor->id,
            'target_admin_id' => $target->id,
            'action' => 'updated',
            'new_role_preset' => 'custom',
        ]);
    }

    public function test_admin_access_update_changes_password_only_when_provided(): void
    {
        $actor = $this->createAdmin('actor-password-save', ['admins.manage']);
        $target = $this->createAdmin('target-password-save', ['blogs.view'], 'old-password');

        $this
            ->actingAs($actor, 'admin')
            ->from(route('backend_Admins_Edit', $target))
            ->post(route('backend_Admins_Update', $target), [
                'name' => 'Target Password Save',
                'username' => 'target-password-save',
                'email' => $target->email,
                'password' => 'new-secure-password',
                'status' => 1,
                'role_preset' => 'custom',
                'permissions' => ['admins.view'],
            ])
            ->assertRedirect(route('backend_Admins_Edit', $target))
            ->assertSessionHas('success_message');

        $target->refresh();

        $this->assertTrue(Hash::check('new-secure-password', $target->password));
        $this->assertSame('new-secure-password', $target->password_confirmation);
    }

    public function test_admin_without_manage_permission_is_blocked_from_edit_page(): void
    {
        $actor = $this->createAdmin('actor-edit-blocked', ['admins.view']);
        $target = $this->createAdmin('target-edit-blocked', ['blogs.view']);

        $this
            ->actingAs($actor, 'admin')
            ->get(route('backend_Admins_Edit', $target))
            ->assertRedirect(route('backend_Home_Index'));
    }

    public function test_visitor_admin_is_blocked_from_write_actions(): void
    {
        $actor = $this->createAdmin('actor-visitor-blocked', ['*'], 'visitor-password', 'visitor');
        $target = $this->createAdmin('target-visitor-blocked', ['blogs.view']);

        $this
            ->actingAs($actor, 'admin')
            ->from(route('backend_Home_Index'))
            ->post(route('backend_Admins_Update', $target), [
                'name' => 'Target Visitor Blocked',
                'username' => 'target-visitor-blocked',
                'email' => $target->email,
                'status' => 1,
                'role_preset' => 'custom',
                'permissions' => ['blogs.view'],
            ])
            ->assertRedirect(route('backend_Home_Index'));
    }

    private function createAdmin(
        string $slug,
        array $permissions,
        string $password = 'password',
        string $type = 'limited'
    ): Admin {
        $admin = Admin::create([
            'name' => str_replace('-', ' ', $slug),
            'username' => $slug,
            'email' => "{$slug}@example.test",
            'type' => $type,
            'role_preset' => 'custom',
            'permissions' => $permissions,
            'password' => Hash::make($password),
            'password_confirmation' => $password,
            'status' => 1,
        ]);

        $this->createdAdminIds[] = $admin->id;

        return $admin;
    }
}
