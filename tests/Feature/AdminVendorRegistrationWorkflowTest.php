<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PsfmVendor;
use App\Models\VendorRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AdminVendorRegistrationWorkflowTest extends TestCase
{
    private string $qaEmail = 'qa-vendor-admin@premium-sa.test';

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanupQaRecords();
    }

    protected function tearDown(): void
    {
        $this->cleanupQaRecords();

        parent::tearDown();
    }

    public function test_admin_can_review_vendor_registration_list_and_detail(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration([
            'supplier_score' => 78,
            'validation_score' => 82,
            'validation_flags' => ['Review VAT certificate before approval.'],
            'review_checklist' => ['category_fit' => true],
            'activity_history' => [
                [
                    'title' => 'QA workflow check',
                    'description' => 'QA TEST - DO NOT PUBLISH activity history.',
                    'created_at' => now()->toDateTimeString(),
                ],
            ],
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Vendor_Registrations_Index'))
            ->assertOk()
            ->assertSee('QA TEST - DO NOT PUBLISH')
            ->assertSee('Supplier 78/100')
            ->assertSee('Vendor Registrations');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Vendor_Registrations_View', $vendorRegistration))
            ->assertOk()
            ->assertSee('Vendor Registration Review')
            ->assertSee('Supplier Review Workflow')
            ->assertSee('Save Supplier Review')
            ->assertSee('Quality Review')
            ->assertSee('Activity History');
    }

    public function test_admin_can_update_status_workflow_and_bulk_action_for_qa_vendor(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration();
        $followUpDate = Carbon::now()->addDays(2)->format('Y-m-d H:i:s');

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Status', $vendorRegistration), [
                'status' => VendorRegistration::STATUS_UNDER_REVIEW,
            ])
            ->assertRedirect();

        $this->assertSame(VendorRegistration::STATUS_UNDER_REVIEW, $vendorRegistration->refresh()->status);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Workflow', $vendorRegistration), [
                'follow_up_date' => $followUpDate,
                'supplier_score' => 86,
                'review_checklist' => [
                    'category_fit' => '1',
                    'service_scope_quality' => '1',
                ],
                'internal_notes' => 'QA TEST - DO NOT PUBLISH supplier review workflow check.',
            ])
            ->assertRedirect();

        $vendorRegistration->refresh();

        $this->assertSame(86, $vendorRegistration->supplier_score);
        $this->assertSame('QA TEST - DO NOT PUBLISH supplier review workflow check.', $vendorRegistration->internal_notes);
        $this->assertTrue((bool) data_get($vendorRegistration->review_checklist, 'category_fit'));
        $this->assertNotEmpty($vendorRegistration->activity_history);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Bulk_Action'), [
                'registration_ids' => [$vendorRegistration->id],
                'bulk_action' => 'mark_spam',
            ])
            ->assertRedirect();

        $this->assertSame(VendorRegistration::STATUS_SPAM, $vendorRegistration->refresh()->status);
    }

    public function test_approving_new_vendor_registration_creates_one_erp_vendor(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration([
            'cr_number' => 'QA-CR-ERP-001',
            'vat_number' => 'QA-VAT-ERP-001',
            'company_profile_file' => 'qa-company-profile.pdf',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Status', $vendorRegistration), [
                'status' => VendorRegistration::STATUS_APPROVED,
            ])
            ->assertRedirect()
            ->assertSessionHas('success_message', 'Vendor approved and added to ERP Vendor Management.');

        $vendorRegistration->refresh();
        $this->assertSame(VendorRegistration::STATUS_APPROVED, $vendorRegistration->status);
        $this->assertNotNull($vendorRegistration->psfm_vendor_id);
        $this->assertSame(1, PsfmVendor::where('email', $this->qaEmail)->count());

        $vendor = PsfmVendor::findOrFail($vendorRegistration->psfm_vendor_id);
        $this->assertSame('approved', $vendor->verification_status);
        $this->assertSame('active', $vendor->status);
        $this->assertSame('QA-CR-ERP-001', $vendor->cr_number);
        $this->assertArrayHasKey('company_profile_file', $vendor->documents);
    }

    public function test_approving_same_vendor_twice_does_not_duplicate_erp_vendor(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration([
            'cr_number' => 'QA-CR-ERP-002',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration))
            ->assertRedirect()
            ->assertSessionHas('success_message', 'Vendor approved and added to ERP Vendor Management.');

        $linkedVendorId = $vendorRegistration->refresh()->psfm_vendor_id;

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration))
            ->assertRedirect()
            ->assertSessionHas('success_message', 'Vendor registration is already linked to ERP Vendor Management.');

        $this->assertSame($linkedVendorId, $vendorRegistration->refresh()->psfm_vendor_id);
        $this->assertSame(1, PsfmVendor::where('email', $this->qaEmail)->count());
    }

    public function test_existing_erp_vendor_gets_linked_not_recreated(): void
    {
        $existingVendor = PsfmVendor::create([
            'vendor_code' => 'PV-QA-EXISTING',
            'company_name' => 'Existing QA ERP Supplier',
            'cr_number' => 'QA-CR-ERP-003',
            'verification_status' => 'pending',
            'status' => 'active',
        ]);

        $vendorRegistration = $this->createQaVendorRegistration([
            'company_name' => 'QA TEST - DO NOT PUBLISH Linked Existing Supplier',
            'cr_number' => 'QA-CR-ERP-003',
            'vat_number' => 'QA-VAT-LINKED',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration))
            ->assertRedirect()
            ->assertSessionHas('success_message', 'Vendor approved and linked to the existing ERP vendor record.');

        $this->assertSame($existingVendor->id, $vendorRegistration->refresh()->psfm_vendor_id);
        $this->assertSame(1, PsfmVendor::where('cr_number', 'QA-CR-ERP-003')->count());
        $this->assertSame('approved', $existingVendor->refresh()->verification_status);
        $this->assertSame('QA-VAT-LINKED', $existingVendor->vat_number);
    }

    public function test_rejected_and_spam_vendor_registrations_cannot_sync_to_erp(): void
    {
        foreach ([VendorRegistration::STATUS_REJECTED, VendorRegistration::STATUS_SPAM] as $status) {
            $vendorRegistration = $this->createQaVendorRegistration([
                'email' => $status . '-' . $this->qaEmail,
                'status' => $status,
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->post(route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration))
                ->assertRedirect()
                ->assertSessionHas('error_message', 'Rejected or spam supplier registrations cannot be added to ERP Vendor Management.');

            $this->assertNull($vendorRegistration->refresh()->psfm_vendor_id);
        }

        $this->assertSame(0, PsfmVendor::where('email', 'like', '%' . $this->qaEmail)->count());
    }

    public function test_erp_vendor_management_and_registration_pages_show_linked_supplier(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration([
            'company_name' => 'QA TEST - DO NOT PUBLISH ERP Visible Supplier',
            'cr_number' => 'QA-CR-ERP-004',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration))
            ->assertRedirect();

        $vendorRegistration->refresh();

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Erp_Vendors_Index', ['search' => 'QA TEST - DO NOT PUBLISH ERP Visible Supplier']))
            ->assertOk()
            ->assertSee('QA TEST - DO NOT PUBLISH ERP Visible Supplier')
            ->assertSee('Approved');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Vendor_Registrations_Index', ['search' => 'QA TEST - DO NOT PUBLISH ERP Visible Supplier']))
            ->assertOk()
            ->assertSee('Open ERP Vendor')
            ->assertSee(route('backend_Erp_Vendors_Edit', $vendorRegistration->psfm_vendor_id), false);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Vendor_Registrations_View', $vendorRegistration))
            ->assertOk()
            ->assertSee('Open ERP Vendor')
            ->assertSee(route('backend_Erp_Vendors_Edit', $vendorRegistration->psfm_vendor_id), false);
    }

    public function test_vendor_detail_view_handles_unavailable_workflow_fields(): void
    {
        $vendorRegistration = $this->createQaVendorRegistration();
        View::share('errors', new ViewErrorBag());

        $this
            ->actingAs($this->admin(), 'admin')
            ->view('backend.vendor-registrations.view', [
                'vendorRegistration' => $vendorRegistration,
                'statusLabels' => VendorRegistration::statusLabels(),
                'admins' => collect(),
                'reviewChecklistLabels' => VendorRegistration::reviewChecklistLabels(),
                'vendorWorkflowCapabilities' => [
                    'assigned_reviewer' => false,
                    'follow_up_date' => false,
                    'internal_notes' => false,
                    'supplier_score' => false,
                    'review_checklist' => false,
                    'validation_score' => false,
                    'validation_flags' => false,
                    'activity_history' => false,
                    'reviewed_at' => false,
                    'workflow_form' => false,
                    'quality_review' => false,
                    'erp_vendor_link' => false,
                ],
            ])
            ->assertSee('workflow controls are temporarily unavailable')
            ->assertSee('Quality review fields are not available yet')
            ->assertSee('Activity history is not available yet');
    }

    private function admin(): Admin
    {
        return new Admin([
            'id' => 2002,
            'type' => 'admin',
            'permissions' => ['*'],
        ]);
    }

    private function createQaVendorRegistration(array $overrides = []): VendorRegistration
    {
        return VendorRegistration::create(array_merge([
            'company_name' => 'QA TEST - DO NOT PUBLISH Vendor Admin Review',
            'contact_person' => 'QA Supplier Manager',
            'email' => $this->qaEmail,
            'phone' => '+966500000001',
            'city' => 'Jeddah',
            'supplier_category' => 'Cleaning / Housekeeping Supplier',
            'service_scope' => 'QA TEST - DO NOT PUBLISH admin vendor registration workflow validation.',
            'message' => 'QA TEST - DO NOT PUBLISH. This record validates vendor admin list, detail, status, workflow, and bulk action behavior.',
            'status' => VendorRegistration::STATUS_NEW,
            'source_page' => 'automated-admin-qa',
            'submitted_context' => ['qa' => true],
        ], $overrides));
    }

    private function cleanupQaRecords(): void
    {
        VendorRegistration::where('email', $this->qaEmail)
            ->orWhere('email', 'like', '%-' . $this->qaEmail)
            ->orWhere('company_name', 'QA TEST - DO NOT PUBLISH Vendor Admin Review')
            ->orWhere('company_name', 'like', 'QA TEST - DO NOT PUBLISH%')
            ->delete();

        PsfmVendor::where('email', $this->qaEmail)
            ->orWhere('email', 'like', '%-' . $this->qaEmail)
            ->orWhere('company_name', 'like', 'QA TEST - DO NOT PUBLISH%')
            ->orWhere('vendor_code', 'PV-QA-EXISTING')
            ->orWhere('cr_number', 'like', 'QA-CR-ERP-%')
            ->delete();
    }
}
