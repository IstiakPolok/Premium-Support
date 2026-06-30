<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PortalRequest;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalPhaseTwoAWorkflowTest extends TestCase
{
    protected function tearDown(): void
    {
        Storage::disk('local')->deleteDirectory('portal-requests');
        PortalRequest::where('subject', 'like', 'QA TEST Phase 2A%')->delete();
        User::where('email', 'like', 'qa-phase2a-%@example.test')->forceDelete();

        parent::tearDown();
    }

    public function test_department_queues_filter_portal_requests_by_approval_role(): void
    {
        $employee = $this->portalUser('employee', 'queues');

        PortalRequest::create([
            'user_id' => $employee->id,
            'portal_type' => 'employee',
            'request_type' => 'employee_leave',
            'subject' => 'QA TEST Phase 2A HR Queue',
            'status' => 'submitted',
            'approval_stage' => 'submitted',
            'approval_role' => 'hr',
        ]);
        PortalRequest::create([
            'user_id' => $employee->id,
            'portal_type' => 'employee',
            'request_type' => 'food_allowance',
            'subject' => 'QA TEST Phase 2A Operations Queue',
            'status' => 'submitted',
            'approval_stage' => 'submitted',
            'approval_role' => 'operations',
        ]);

        $this
            ->actingAs($this->admin(['portal_requests.view']), 'admin')
            ->get(route('backend_Portal_Requests_Queue', 'hr'))
            ->assertRedirect(route('backend_Portal_Requests_Index', ['approval_role' => 'hr']));

        $this
            ->actingAs($this->admin(['portal_requests.view']), 'admin')
            ->get(route('backend_Portal_Requests_Index', ['approval_role' => 'hr']))
            ->assertOk()
            ->assertSee('Department Approval Queues')
            ->assertSee('QA TEST Phase 2A HR Queue')
            ->assertDontSee('QA TEST Phase 2A Operations Queue');
    }

    public function test_protected_document_download_is_owner_only_for_portal_users(): void
    {
        Storage::fake('local');
        $owner = $this->portalUser('employee', 'owner');
        $other = $this->portalUser('employee', 'other');
        $portalRequest = $this->requestWithPrivateFile($owner, 'QA TEST Phase 2A Owner Document');

        $this
            ->actingAs($owner)
            ->get(route('portal_Request_Document_Download', $portalRequest))
            ->assertOk()
            ->assertHeader('x-robots-tag', 'noindex, nofollow, noarchive');

        $this
            ->actingAs($other)
            ->get(route('portal_Request_Document_Download', $portalRequest))
            ->assertForbidden();

        $this
            ->get('/storage/' . $portalRequest->file_path)
            ->assertNotFound();
    }

    public function test_admin_download_requires_portal_request_view_permission(): void
    {
        Storage::fake('local');
        $employee = $this->portalUser('employee', 'admin-download');
        $portalRequest = $this->requestWithPrivateFile($employee, 'QA TEST Phase 2A Admin Download');

        $this
            ->actingAs($this->admin(['portal_requests.view']), 'admin')
            ->get(route('backend_Portal_Requests_Download', $portalRequest))
            ->assertOk()
            ->assertHeader('x-robots-tag', 'noindex, nofollow, noarchive');

        $this
            ->actingAs($this->admin(['dashboard.view']), 'admin')
            ->get(route('backend_Portal_Requests_Download', $portalRequest))
            ->assertRedirect(route('backend_Home_Index'));

        $this->assertSame('portal_requests.view', AdminPermissions::routePermission('backend_Portal_Requests_Download'));
        $this->assertSame('portal_requests.view', AdminPermissions::routePermission('backend_Portal_Requests_Queue'));
        $this->assertSame('portal_requests.manage', AdminPermissions::routePermission('backend_Portal_Requests_Update'));
    }

    public function test_unsafe_or_missing_portal_request_file_paths_are_not_served(): void
    {
        $employee = $this->portalUser('employee', 'unsafe-path');
        $portalRequest = PortalRequest::create([
            'user_id' => $employee->id,
            'portal_type' => 'employee',
            'request_type' => 'employee_document',
            'subject' => 'QA TEST Phase 2A Unsafe Path',
            'status' => 'submitted',
            'approval_stage' => 'submitted',
            'approval_role' => 'hr',
            'file_path' => '../.env',
        ]);

        $this
            ->actingAs($employee)
            ->get(route('portal_Request_Document_Download', $portalRequest))
            ->assertNotFound();
    }

    private function requestWithPrivateFile(User $user, string $subject): PortalRequest
    {
        $path = UploadedFile::fake()
            ->create('qa-phase2a-private.pdf', 20, 'application/pdf')
            ->store('portal-requests', 'local');

        return PortalRequest::create([
            'user_id' => $user->id,
            'portal_type' => $user->portal_type,
            'request_type' => $user->portal_type === 'vendor' ? 'supplier_document' : 'employee_document',
            'subject' => $subject,
            'status' => 'submitted',
            'approval_stage' => 'submitted',
            'approval_role' => 'hr',
            'file_path' => $path,
        ]);
    }

    private function portalUser(string $portalType, string $suffix): User
    {
        return User::create([
            'name' => 'QA TEST Phase 2A ' . ucfirst($suffix),
            'username' => 'qa-phase2a-' . $suffix . '-' . uniqid(),
            'email' => 'qa-phase2a-' . $suffix . '-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'password_confirmation' => null,
            'status' => 1,
            'portal_type' => $portalType,
            'force_password_reset' => false,
            'password_changed_at' => now(),
        ]);
    }

    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => random_int(10000, 99999),
            'type' => 'limited',
            'permissions' => $permissions,
        ]);
    }
}
