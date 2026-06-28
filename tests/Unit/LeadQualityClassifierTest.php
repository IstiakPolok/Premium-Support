<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Support\LeadQualityClassifier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LeadQualityClassifierTest extends TestCase
{
    use DatabaseTransactions;

    public function test_genuine_saudi_client_lead_stays_in_main_bucket(): void
    {
        $data = app(LeadQualityClassifier::class)->enrich([
            'lead_type' => 'Contact enquiry',
            'form_type' => 'contact_form',
            'service_requested' => 'Facility management',
            'company_name' => 'Jeddah Retail Co',
            'mobile_whatsapp' => '+966 51 050 2530',
            'email' => 'ops@example.com',
            'message' => 'Need quotation for cleaning and maintenance support.',
            'security_status' => 'clean',
        ]);

        $this->assertSame(Lead::BUCKET_CLIENT, $data['review_bucket']);
        $this->assertSame(Lead::STATUS_NEW, $data['status']);
        $this->assertSame(Lead::PRIORITY_HIGH, $data['priority']);
        $this->assertTrue($data['phone_valid']);
        $this->assertTrue($data['email_valid']);
        $this->assertGreaterThanOrEqual(0, $data['quality_score']);
        $this->assertLessThanOrEqual(100, $data['quality_score']);
    }

    public function test_career_and_vendor_enquiries_are_separated_from_client_pipeline(): void
    {
        $classifier = app(LeadQualityClassifier::class);

        $career = $classifier->enrich([
            'lead_type' => 'Career/application enquiry',
            'form_type' => 'career_application',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'candidate@example.com',
        ]);

        $vendor = $classifier->enrich([
            'lead_type' => 'Vendor registration',
            'form_type' => 'vendor_registration',
            'mobile_whatsapp' => '+966126969308',
            'email' => 'supplier@example.com',
        ]);

        $this->assertSame(Lead::BUCKET_JOB, $career['review_bucket']);
        $this->assertSame(Lead::BUCKET_VENDOR, $vendor['review_bucket']);
    }

    public function test_duplicate_phone_or_email_moves_to_duplicate_bucket(): void
    {
        $existing = Lead::create([
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client@example.com',
            'normalized_phone' => '+966510502530',
            'normalized_email' => 'client@example.com',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
        ]);

        $data = app(LeadQualityClassifier::class)->enrich([
            'lead_type' => 'Contact enquiry',
            'mobile_whatsapp' => '0510502530',
            'email' => 'other@example.com',
            'security_status' => 'clean',
        ]);

        $this->assertSame(Lead::BUCKET_DUPLICATE, $data['review_bucket']);
        $this->assertSame(Lead::STATUS_DUPLICATE, $data['status']);
        $this->assertSame($existing->id, $data['duplicate_of_lead_id']);
    }

    public function test_invalid_contact_details_move_to_review_not_delete(): void
    {
        $data = app(LeadQualityClassifier::class)->enrich([
            'lead_type' => 'Contact enquiry',
            'mobile_whatsapp' => '12345',
            'email' => 'not-an-email',
            'security_status' => 'clean',
        ]);

        $this->assertSame(Lead::BUCKET_REVIEW, $data['review_bucket']);
        $this->assertSame(Lead::STATUS_NEW, $data['status']);
        $this->assertFalse($data['phone_valid']);
        $this->assertFalse($data['email_valid']);
    }

    public function test_disposable_email_moves_to_spam_risk_review_not_delete(): void
    {
        $data = app(LeadQualityClassifier::class)->enrich([
            'lead_type' => 'Contact enquiry',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'temporary@mailinator.com',
            'security_status' => 'clean',
        ]);

        $this->assertSame(Lead::BUCKET_REVIEW, $data['review_bucket']);
        $this->assertSame(Lead::STATUS_SPAM_RISK, $data['status']);
        $this->assertFalse($data['email_valid']);
    }
}
