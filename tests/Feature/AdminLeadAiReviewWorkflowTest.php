<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Lead;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLeadAiReviewWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(array $permissions = ['leads.view', 'leads.manage']): Admin
    {
        return Admin::create([
            'name' => 'CRM AI Test Admin',
            'username' => 'crm-ai-test-admin-' . uniqid(),
            'email' => 'crm-ai-test-admin-' . uniqid() . '@example.test',
            'type' => 'limited',
            'role_preset' => 'custom',
            'permissions' => $permissions,
            'password' => Hash::make('password'),
            'password_confirmation' => 'password',
            'status' => 1,
        ]);
    }

    public function test_admin_can_generate_ai_review_and_approve_reply_without_auto_sending(): void
    {
        config(['psfm_ai.api_key' => null]);

        $lead = $this->lead([
            'uuid' => 'admin-ai-review-001',
            'message' => 'Please send quotation for office cleaning and maintenance in Jeddah.',
        ]);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), ['action' => 'generate_ai_review'])
            ->assertRedirect();

        $lead->refresh();
        $this->assertNotEmpty($lead->ai_reply_draft);
        $this->assertDatabaseMissing('lead_delivery_attempts', [
            'lead_id' => $lead->id,
            'channel' => 'email',
        ]);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), ['action' => 'approve_send'])
            ->assertRedirect();

        $lead->refresh();
        $this->assertSame(Lead::STATUS_CONTACTED, $lead->status);
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'type' => 'ai_reply_approved',
        ]);
        $this->assertDatabaseMissing('lead_delivery_attempts', [
            'lead_id' => $lead->id,
            'channel' => 'email',
        ]);
    }

    public function test_admin_can_quarantine_restore_and_merge_duplicate(): void
    {
        $target = $this->lead(['uuid' => 'merge-target-001']);
        $lead = $this->lead(['uuid' => 'merge-source-001', 'email' => 'duplicate@example.com']);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), [
                'action' => 'quarantine',
                'quarantine_reason' => 'Suspicious repeated request.',
            ])
            ->assertRedirect();

        $lead->refresh();
        $this->assertSame(Lead::STATUS_QUARANTINED, $lead->status);
        $this->assertSame(Lead::BUCKET_SPAM, $lead->review_bucket);
        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'deleted_at' => null]);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), ['action' => 'restore'])
            ->assertRedirect();

        $lead->refresh();
        $this->assertSame(Lead::STATUS_REVIEW, $lead->status);
        $this->assertSame(Lead::BUCKET_REVIEW, $lead->review_bucket);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('backend_Leads_Action', $lead->id), [
                'action' => 'merge_duplicate',
                'target_lead_id' => $target->id,
            ])
            ->assertRedirect();

        $lead->refresh();
        $this->assertSame(Lead::STATUS_DUPLICATE, $lead->status);
        $this->assertSame($target->id, $lead->merged_into_lead_id);
        $this->assertSame($target->id, $lead->duplicate_of_lead_id);
    }

    public function test_admin_lead_view_shows_sales_only_notification_route(): void
    {
        $lead = $this->lead(['uuid' => 'admin-sales-only-route-001']);

        $this->actingAs($this->admin(), 'admin')
            ->get(route('backend_Leads_View', $lead))
            ->assertOk()
            ->assertSee('Lead notification email:')
            ->assertSee('sales@premium-sa.com only')
            ->assertSee('CRM and on-demand lead notifications are not copied or forwarded by the Laravel application');
    }

    private function lead(array $overrides = []): Lead
    {
        return Lead::create(array_merge([
            'uuid' => 'lead-' . uniqid(),
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'service_requested' => 'Facility management',
            'city' => 'Jeddah',
            'contact_person' => 'QA TEST - DO NOT PUBLISH',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client-' . uniqid() . '@example.com',
            'message' => 'Please review this service enquiry.',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'priority' => Lead::PRIORITY_MEDIUM,
            'quality_score' => 70,
            'security_status' => 'clean',
        ], $overrides));
    }
}
