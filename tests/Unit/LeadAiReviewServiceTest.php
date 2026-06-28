<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Support\LeadAiReviewService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LeadAiReviewServiceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_rules_fallback_generates_internal_review_and_reply_draft(): void
    {
        config(['psfm_ai.api_key' => null]);

        $lead = Lead::create([
            'uuid' => 'ai-review-rules-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Corporate quotation request',
            'service_requested' => 'Facility management',
            'city' => 'Jeddah',
            'company_name' => 'QA TEST - DO NOT PUBLISH',
            'contact_person' => 'Operations Manager',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client@example.com',
            'message' => 'Need quotation for facility management, cleaning, and maintenance support for an office building.',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'quality_score' => 80,
            'phone_valid' => true,
            'email_valid' => true,
            'security_status' => 'clean',
        ]);

        $reviewed = app(LeadAiReviewService::class)->review($lead);

        $this->assertSame('rules', $reviewed->ai_mode);
        $this->assertNotEmpty($reviewed->ai_summary);
        $this->assertSame('Quotation request', $reviewed->ai_detected_intent);
        $this->assertSame('Facility Management', $reviewed->ai_service_classification);
        $this->assertNotEmpty($reviewed->ai_reply_draft);
        $this->assertNotNull($reviewed->ai_reviewed_at);
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'type' => 'ai_review_generated',
        ]);
    }

    public function test_high_risk_review_quarantines_without_deleting_lead(): void
    {
        $lead = Lead::create([
            'uuid' => 'ai-review-risk-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'mobile_whatsapp' => '12345',
            'email' => 'bot@mailinator.com',
            'message' => 'casino crypto http://bad.example http://worse.example',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'lead_score' => 90,
            'phone_valid' => false,
            'email_valid' => false,
            'security_status' => 'spam',
        ]);

        $reviewed = app(LeadAiReviewService::class)->review($lead);

        $this->assertSame(Lead::STATUS_QUARANTINED, $reviewed->status);
        $this->assertSame(Lead::BUCKET_SPAM, $reviewed->review_bucket);
        $this->assertNotNull($reviewed->quarantine_reason);
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'deleted_at' => null,
        ]);
    }
}
