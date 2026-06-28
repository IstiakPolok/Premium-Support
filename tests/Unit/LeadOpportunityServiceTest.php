<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Support\LeadOpportunityService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LeadOpportunityServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'psfm_ai.api_key' => 'test-openai-key',
            'psfm_ai.endpoint' => 'https://api.openai.com/v1/responses',
            'psfm_ai.model' => 'gpt-5.5',
            'psfm_ai.max_output_tokens' => 420,
            'psfm_ai.sales_crm.enabled' => true,
            'psfm_ai.sales_crm.mode' => 'rules_optional_ai',
            'psfm_ai.sales_crm.reasoning_effort' => 'medium',
            'psfm_ai.sales_crm.auto_send' => false,
        ]);
    }

    public function test_rule_only_scoring_still_works_without_openai_key(): void
    {
        config(['psfm_ai.api_key' => null]);

        $score = app(LeadOpportunityService::class)->score([
            'source_event' => 'service_enquiry_submit',
            'lead_type' => 'quote',
            'domain_source' => 'premium-sa.com',
            'service_requested' => 'HVAC maintenance contract',
            'city' => 'Riyadh',
            'urgency' => 'urgent',
            'company_name' => 'Example Trading Co',
            'manpower_quantity' => 12,
            'message' => str_repeat('Detailed scope. ', 10),
            'security_status' => 'clean',
            'lead_score' => 0,
        ]);

        $this->assertSame('Hot', $score['grade']);
        $this->assertContains('Urgent response signal', $score['reasons']);
    }

    public function test_ai_quotation_draft_uses_structured_responses_payload(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'output_text' => json_encode($this->structuredDraftPayload()),
            ], 200),
        ]);

        $draft = app(LeadOpportunityService::class)->quotationDraft($this->lead(), [
            'score' => 78,
            'grade' => 'Hot',
            'reasons' => ['High-value PSFM service category'],
        ]);

        $this->assertStringContainsString('Internal PSFM Quotation Draft - AI Assisted', $draft);
        $this->assertStringContainsString('Retail office in Riyadh needs planned HVAC maintenance.', $draft);
        $this->assertStringContainsString('pest control', $draft);
        $this->assertStringContainsString('remote-site logistics', $draft);
        $this->assertStringContainsString('Manual review required: Yes', $draft);

        Http::assertSent(function ($request) {
            $data = $request->data();

            $input = json_decode($data['input'][0]['content'], true);

            return $data['model'] === 'gpt-5.5'
                && $data['reasoning']['effort'] === 'medium'
                && $data['text']['format']['type'] === 'json_schema'
                && $data['text']['format']['name'] === 'psfm_internal_quotation_draft'
                && $data['text']['format']['schema']['additionalProperties'] === false
                && in_array('pest_control_scope_frequency_and_materials', $input['mandatory_turnkey_ifm_review'] ?? [], true)
                && in_array('remote_site_logistics_transport_accommodation_meals_permits_access_and_demobilization', $input['mandatory_turnkey_ifm_review'] ?? [], true);
        });
    }

    public function test_provider_failure_keeps_deterministic_quotation_draft(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['error' => ['message' => 'failed']], 500),
        ]);

        $draft = app(LeadOpportunityService::class)->quotationDraft($this->lead(), [
            'score' => 78,
            'grade' => 'Hot',
            'reasons' => ['High-value PSFM service category'],
        ]);

        $this->assertStringContainsString('Internal PSFM Quotation Draft - Review Required', $draft);
        $this->assertStringContainsString('Site Visit Recommendation', $draft);
        $this->assertStringContainsString('Turnkey IFM Scope Guardrail', $draft);
        $this->assertStringContainsString('actual monthly HVAC preventive maintenance', $draft);
        $this->assertStringNotContainsString('AI Assisted', $draft);
    }

    public function test_malformed_structured_output_keeps_deterministic_quotation_draft(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'not json'], 200),
        ]);

        $draft = app(LeadOpportunityService::class)->quotationDraft($this->lead(), [
            'score' => 50,
            'grade' => 'Warm',
            'reasons' => ['Basic scope message provided'],
        ]);

        $this->assertStringContainsString('Internal PSFM Quotation Draft - Review Required', $draft);
    }

    private function lead(): Lead
    {
        return new Lead([
            'uuid' => 'lead-test-001',
            'company_name' => 'Riyadh Retail Group',
            'contact_person' => 'Operations Manager',
            'mobile_whatsapp' => '+966500000000',
            'email' => 'ops@example.com',
            'domain_source' => 'premium-sa.com',
            'service_requested' => 'HVAC maintenance',
            'city' => 'Riyadh',
            'district_site_location' => 'Olaya',
            'facility_property_type' => 'Retail office',
            'urgency' => 'urgent',
            'contract_duration' => 'Monthly',
            'manpower_quantity' => 4,
            'message' => 'Client needs planned HVAC maintenance and fast inspection for a retail office.',
            'status' => Lead::STATUS_QUOTATION_REQUIRED,
            'pipeline_stage' => Lead::STAGE_QUALIFIED,
            'security_status' => 'clean',
            'lead_score' => 0,
        ]);
    }

    private function structuredDraftPayload(): array
    {
        return [
            'client_summary' => [
                'Retail office in Riyadh needs planned HVAC maintenance.',
            ],
            'service_scope' => [
                'Review HVAC maintenance scope and site access requirements.',
            ],
            'required_clarifications' => [
                'Confirm exact location, operating hours, and asset count.',
            ],
            'assumptions' => [
                'Pricing remains subject to PSFM management review.',
            ],
            'manpower_material_notes' => [
                'Confirm technician quantity, tools, and spare parts responsibility.',
            ],
            'site_visit_recommendation' => 'Site visit is recommended before final quotation.',
            'pricing_checklist' => [
                'Labor',
                'Transport',
                'Materials',
            ],
            'manual_review_required' => true,
        ];
    }
}
