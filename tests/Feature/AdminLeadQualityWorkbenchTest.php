<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Lead;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLeadQualityWorkbenchTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(array $permissions = ['leads.view', 'leads.manage']): Admin
    {
        return Admin::create([
            'name' => 'CRM Test Admin',
            'username' => 'crm-test-admin-' . uniqid(),
            'email' => 'crm-test-admin-' . uniqid() . '@example.test',
            'type' => 'limited',
            'role_preset' => 'custom',
            'permissions' => $permissions,
            'password' => Hash::make('password'),
            'password_confirmation' => 'password',
            'status' => 1,
        ]);
    }

    public function test_main_leads_page_shows_clients_and_hides_review_buckets(): void
    {
        Lead::create([
            'uuid' => 'client-lead-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'contact_person' => 'Client Manager',
            'mobile_whatsapp' => '+966510502530',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'priority' => Lead::PRIORITY_HIGH,
        ]);

        Lead::create([
            'uuid' => 'vendor-lead-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Vendor registration',
            'contact_person' => 'Supplier Manager',
            'mobile_whatsapp' => '+966126969308',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_VENDOR,
            'priority' => Lead::PRIORITY_LOW,
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_Index'))
            ->assertOk()
            ->assertSee('Sales Intelligence Workbench')
            ->assertSee('Domain Source Intelligence')
            ->assertSee('Smart CRM Automation Options')
            ->assertSee('client-lead-001')
            ->assertDontSee('vendor-lead-001');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_Index', ['section' => 'vendors']))
            ->assertOk()
            ->assertSee('vendor-lead-001');
    }

    public function test_soft_delete_moves_lead_to_trash_and_restore_recovers_it(): void
    {
        $lead = Lead::create([
            'uuid' => 'client-lead-restore',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'contact_person' => 'Client Manager',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client@example.com',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'priority' => Lead::PRIORITY_MEDIUM,
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), ['action' => 'soft_delete'])
            ->assertRedirect();

        $this->assertSoftDeleted('leads', ['id' => $lead->id]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_Index', ['section' => 'trash']))
            ->assertOk()
            ->assertSee('client-lead-restore');

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), ['action' => 'restore'])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'deleted_at' => null,
        ]);
    }

    public function test_lead_detail_shows_smart_action_plan(): void
    {
        $lead = Lead::create([
            'uuid' => 'client-smart-plan-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'contact_person' => 'Client Manager',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client-smart-plan@example.com',
            'status' => Lead::STATUS_QUALIFIED,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'priority' => Lead::PRIORITY_HIGH,
            'quality_score' => 82,
            'opportunity_score' => 85,
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_View', $lead))
            ->assertOk()
            ->assertSee('Smart Action Plan')
            ->assertSee('Assign Owner')
            ->assertSee('Generate AI Review')
            ->assertSee('Prepare Quotation')
            ->assertSee('admin must approve');
    }

    public function test_leads_page_shows_complete_action_menu_and_button_safety_check(): void
    {
        $lead = Lead::create([
            'uuid' => 'client-button-contract-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'contact_person' => 'Client Button Contract',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'button-contract@example.com',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'priority' => Lead::PRIORITY_HIGH,
            'ai_reviewed_at' => now(),
            'ai_reply_draft' => 'Dear client, thank you for contacting PSFM. Our team will review your request and respond with the next step.',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_Index'))
            ->assertOk()
            ->assertSee('CRM Button Safety Check')
            ->assertSee('Client Pipeline Actions')
            ->assertSee('AI Review Approval')
            ->assertSee('Spam / Duplicate Safety')
            ->assertSee('Permanent Delete Guard')
            ->assertSee('View')
            ->assertSee('Edit')
            ->assertSee('Assign')
            ->assertSee('Change Status')
            ->assertSee('Add Note')
            ->assertSee('Add Follow-up')
            ->assertSee('Regenerate AI Review')
            ->assertSee('Approve/Send')
            ->assertSee('WhatsApp')
            ->assertSee('Email')
            ->assertSee('Create Quotation')
            ->assertSee('Convert to Customer')
            ->assertSee('Mark Valid')
            ->assertSee('Quarantine')
            ->assertSee('Mark Spam')
            ->assertSee('Mark Duplicate')
            ->assertSee('Merge Duplicate')
            ->assertSee('Archive')
            ->assertSee('Soft Delete')
            ->assertSee('Super Admin only');

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'deleted_at' => null,
        ]);
    }
}
