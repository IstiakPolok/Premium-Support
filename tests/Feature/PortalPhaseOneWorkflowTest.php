<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PortalRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalPhaseOneWorkflowTest extends TestCase
{
    protected function tearDown(): void
    {
        Storage::disk('local')->deleteDirectory('portal-requests');
        PortalRequest::where('subject', 'like', 'QA TEST Phase 1%')->delete();
        User::where('email', 'like', 'qa-phase1-%@example.test')->forceDelete();

        parent::tearDown();
    }

    public function test_employee_and_supplier_requests_are_scoped_to_own_portal_dashboard(): void
    {
        $employee = $this->portalUser('employee', 'employee');
        $supplier = $this->portalUser('vendor', 'supplier');

        $this
            ->actingAs($employee)
            ->post(route('portal_Request_Store'), [
                'request_type' => 'employee_leave',
                'subject' => 'QA TEST Phase 1 Leave Request',
                'message' => 'QA TEST - DO NOT PUBLISH employee leave workflow.',
                'date_from' => '2026-07-01',
                'date_to' => '2026-07-02',
                'priority' => 'high',
            ])
            ->assertRedirect();

        $this
            ->actingAs($supplier)
            ->post(route('portal_Request_Store'), [
                'request_type' => 'supplier_quotation',
                'subject' => 'QA TEST Phase 1 Supplier Quotation',
                'message' => 'QA TEST - DO NOT PUBLISH supplier quotation workflow.',
                'request_amount' => '2500.00',
                'currency' => 'SAR',
                'priority' => 'normal',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('portal_requests', [
            'user_id' => $employee->id,
            'portal_type' => 'employee',
            'request_type' => 'employee_leave',
            'approval_role' => 'hr',
            'status' => 'submitted',
        ]);
        $this->assertDatabaseHas('portal_requests', [
            'user_id' => $supplier->id,
            'portal_type' => 'vendor',
            'request_type' => 'supplier_quotation',
            'approval_role' => 'procurement',
            'status' => 'submitted',
        ]);

        $this
            ->actingAs($employee)
            ->get(route('employee_Portal'))
            ->assertOk()
            ->assertSee('QA TEST Phase 1 Leave Request')
            ->assertDontSee('QA TEST Phase 1 Supplier Quotation');

        $this
            ->actingAs($supplier)
            ->get(route('supplier_Portal'))
            ->assertOk()
            ->assertSee('QA TEST Phase 1 Supplier Quotation')
            ->assertDontSee('QA TEST Phase 1 Leave Request');

        $this->assertNotEmpty(PortalRequest::where('subject', 'QA TEST Phase 1 Leave Request')->first()?->approval_history);
    }

    public function test_all_phase_one_request_types_create_correct_approval_metadata(): void
    {
        $employee = $this->portalUser('employee', 'employee-types');
        $supplier = $this->portalUser('vendor', 'supplier-types');

        $expected = [
            [$employee, 'employee_leave', 'hr'],
            [$employee, 'food_allowance', 'operations'],
            [$employee, 'salary_advance', 'finance'],
            [$employee, 'expense_claim', 'finance'],
            [$employee, 'employee_document', 'hr'],
            [$supplier, 'supplier_document', 'operations'],
            [$supplier, 'supplier_quotation', 'procurement'],
        ];

        foreach ($expected as [$user, $requestType, $approvalRole]) {
            $this
                ->actingAs($user)
                ->post(route('portal_Request_Store'), [
                    'request_type' => $requestType,
                    'subject' => 'QA TEST Phase 1 ' . $requestType,
                    'message' => 'QA TEST - DO NOT PUBLISH ' . $requestType,
                    'request_amount' => in_array($requestType, ['salary_advance', 'expense_claim', 'supplier_quotation'], true) ? '150.00' : null,
                    'currency' => 'SAR',
                ])
                ->assertRedirect();

            $this->assertDatabaseHas('portal_requests', [
                'user_id' => $user->id,
                'request_type' => $requestType,
                'approval_role' => $approvalRole,
                'status' => 'submitted',
            ]);
        }
    }

    public function test_portal_uploads_are_stored_privately_and_not_rendered_as_public_links(): void
    {
        Storage::fake('local');
        $employee = $this->portalUser('employee', 'employee-upload');

        $this
            ->actingAs($employee)
            ->post(route('portal_Request_Store'), [
                'request_type' => 'employee_document',
                'subject' => 'QA TEST Phase 1 Private Upload',
                'document_type' => 'Owner ID',
                'document' => UploadedFile::fake()->create('qa-private-owner-id.pdf', 32, 'application/pdf'),
            ])
            ->assertRedirect();

        $portalRequest = PortalRequest::where('subject', 'QA TEST Phase 1 Private Upload')->firstOrFail();

        $this->assertStringStartsWith('portal-requests/', $portalRequest->file_path);
        Storage::disk('local')->assertExists($portalRequest->file_path);

        $this
            ->actingAs($employee)
            ->get(route('employee_Portal'))
            ->assertOk()
            ->assertSee('QA TEST Phase 1 Private Upload')
            ->assertDontSee('/storage/' . $portalRequest->file_path, false)
            ->assertDontSee($portalRequest->file_path);
    }

    public function test_portal_type_limits_request_types_and_portal_routes(): void
    {
        $employee = $this->portalUser('employee', 'employee-limit');
        $supplier = $this->portalUser('vendor', 'supplier-limit');
        $otherEmployee = $this->portalUser('employee', 'employee-other');

        $this
            ->actingAs($supplier)
            ->post(route('portal_Request_Store'), [
                'request_type' => 'salary_advance',
                'subject' => 'QA TEST Phase 1 Invalid Supplier Request',
            ])
            ->assertSessionHasErrors('request_type');

        $this
            ->actingAs($supplier)
            ->get(route('employee_Portal'))
            ->assertRedirect(route('dashboard'));

        $this
            ->actingAs($employee)
            ->get(route('supplier_Portal'))
            ->assertRedirect(route('dashboard'));

        $this
            ->actingAs($employee)
            ->get(route('user_My_Invoice', $otherEmployee->id))
            ->assertForbidden();
    }

    public function test_portal_routes_require_authenticated_users(): void
    {
        $this->get(route('employee_Portal'))->assertRedirect();
        $this->get(route('supplier_Portal'))->assertRedirect();
        $this->post(route('portal_Request_Store'), [])->assertRedirect();
    }

    public function test_admin_portal_approval_panel_requires_manage_permission_for_updates(): void
    {
        $employee = $this->portalUser('employee', 'employee-admin');
        $portalRequest = PortalRequest::create([
            'user_id' => $employee->id,
            'portal_type' => 'employee',
            'request_type' => 'food_allowance',
            'subject' => 'QA TEST Phase 1 Food Allowance',
            'message' => 'QA TEST - DO NOT PUBLISH admin approval workflow.',
            'status' => 'submitted',
            'approval_stage' => 'submitted',
            'approval_role' => 'operations',
            'priority' => 'normal',
            'request_amount' => 120,
            'currency' => 'SAR',
        ]);

        $viewer = $this->admin(['portal_requests.view'], 9101);
        $manager = $this->admin(['portal_requests.view', 'portal_requests.manage'], 9102);

        $this
            ->actingAs($viewer, 'admin')
            ->get(route('backend_Portal_Requests_Index'))
            ->assertOk()
            ->assertSee('Portal Approvals')
            ->assertSee('QA TEST Phase 1 Food Allowance')
            ->assertSee('View-only access')
            ->assertDontSee('Update Review');

        $this
            ->actingAs($viewer, 'admin')
            ->post(route('backend_Portal_Requests_Update', $portalRequest), [
                'status' => 'approved',
                'approval_role' => 'finance',
            ])
            ->assertRedirect(route('backend_Home_Index'));

        $portalRequest->refresh();
        $this->assertSame('submitted', $portalRequest->status);

        $this
            ->actingAs($manager, 'admin')
            ->post(route('backend_Portal_Requests_Update', $portalRequest), [
                'status' => 'approved',
                'approval_role' => 'finance',
                'priority' => 'high',
                'admin_note' => 'QA TEST reviewed locally only.',
            ])
            ->assertRedirect(route('backend_Portal_Requests_Index'));

        $portalRequest->refresh();
        $this->assertSame('approved', $portalRequest->status);
        $this->assertSame('finance', $portalRequest->approval_role);
        $this->assertSame('high', $portalRequest->priority);
        $this->assertSame(9102, $portalRequest->reviewed_by_admin_id);
        $this->assertNotEmpty($portalRequest->approval_history);
        $this->assertSame('approved', collect($portalRequest->approval_history)->last()['status'] ?? null);
        $this->assertSame('QA TEST reviewed locally only.', collect($portalRequest->approval_history)->last()['note'] ?? null);
    }

    private function portalUser(string $portalType, string $suffix): User
    {
        return User::create([
            'name' => 'QA TEST Phase 1 ' . ucfirst($suffix),
            'username' => 'qa-phase1-' . $suffix . '-' . uniqid(),
            'email' => 'qa-phase1-' . $suffix . '-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'password_confirmation' => null,
            'status' => 1,
            'portal_type' => $portalType,
            'company_name' => $portalType === 'vendor' ? 'QA TEST Phase 1 Supplier Co' : null,
            'force_password_reset' => false,
            'password_changed_at' => now(),
        ]);
    }

    private function admin(array $permissions, int $id): Admin
    {
        return new Admin([
            'id' => $id,
            'type' => 'limited',
            'permissions' => $permissions,
        ]);
    }
}
