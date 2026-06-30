<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\SeoGenerationLog;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CampaignStudioTest extends TestCase
{
    private function admin(array $permissions = ['*']): Admin
    {
        return new Admin([
            'id' => 1001,
            'type' => 'custom',
            'permissions' => $permissions,
        ]);
    }

    private function validPayload(): array
    {
        return [
            'brief' => 'Launch a monthly HVAC maintenance campaign for commercial facilities in Jeddah.',
            'target_audience' => 'Facility managers and procurement heads',
            'product_details' => 'Monthly preventive maintenance, emergency support, and professional reporting.',
            'tone' => 'premium',
            'channels' => ['Google Business Profile', 'LinkedIn', 'Website', 'WhatsApp'],
        ];
    }

    public function test_campaign_studio_generation_requires_permission(): void
    {
        $this
            ->actingAs($this->admin(['leads.view']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertForbidden();
    }

    public function test_campaign_studio_validates_required_fields(): void
    {
        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), [
                'brief' => 'short',
                'channels' => [],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['brief', 'target_audience', 'product_details', 'tone', 'channels']);
    }

    public function test_campaign_studio_reports_missing_api_key_safely(): void
    {
        config(['campaign_studio.api_key' => null]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertStatus(503)
            ->assertJson([
                'message' => 'OPENAI_API_KEY is not configured.',
            ]);
    }

    public function test_campaign_studio_classifies_openai_authentication_failures(): void
    {
        config([
            'campaign_studio.api_key' => 'bad-key',
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'error' => [
                    'code' => 'invalid_api_key',
                    'message' => 'Incorrect API key provided.',
                ],
            ], 401),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertStatus(503)
            ->assertJson([
                'message' => 'OpenAI request is not authenticated. Check the server OPENAI_API_KEY value and project scope.',
            ]);
    }

    public function test_campaign_studio_classifies_openai_quota_failures(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'error' => [
                    'code' => 'insufficient_quota',
                    'message' => 'You exceeded your current quota.',
                ],
            ], 429),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertStatus(503)
            ->assertJson([
                'message' => 'OpenAI API quota, credits, or spend limit appears exhausted. Review API billing and organization limits before generating again.',
            ]);
    }

    public function test_campaign_studio_index_shows_safe_configuration_health(): void
    {
        config([
            'campaign_studio.api_key' => null,
            'campaign_studio.enabled' => true,
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage', 'automation_center.manage']), 'admin')
            ->get(route('backend_Campaign_Studio_Index'))
            ->assertOk()
            ->assertSee('API key')
            ->assertSee('Missing')
            ->assertSee('OpenAI Connection Readiness')
            ->assertSee('Configuration Review')
            ->assertSee('Server-side readiness check')
            ->assertSee('Connection Readiness Score')
            ->assertSee('Campaign Studio prepares review-first assets only')
            ->assertSee('This panel does not call OpenAI')
            ->assertSee('Test OpenAI Connection')
            ->assertSee('Live connection proof')
            ->assertSee('Connection Evidence')
            ->assertSee('Campaign Studio Connection Proof Pack')
            ->assertSee('Server configuration')
            ->assertSee('Live API proof')
            ->assertSee('Generation boundary')
            ->assertSee('External publishing')
            ->assertSee('Connection proof pack is read-only')
            ->assertSee('Full campaign copy and image generation happen only from Generate Campaign')
            ->assertSee('Add OPENAI_API_KEY')
            ->assertSee('Approval guardrail')
            ->assertSee('Google Business and Social Post Drafts')
            ->assertSee('Google Business Profile')
            ->assertSee('Google Business Profile, social, website, and WhatsApp drafts are generated for manual approval only')
            ->assertSee('Drafts are for manual approval only')
            ->assertSee('Post Approval Workflow')
            ->assertSee('Prepare Post Approval Packet')
            ->assertSee('does not publish Google Business posts')
            ->assertSee('Campaign Approval Handoff')
            ->assertSee('Prepare approval packet')
            ->assertSee('Management review before launch')
            ->assertSee('Chrome / Google manual publish')
            ->assertSee('Record evidence after publishing')
            ->assertSee('Automation Center Approval Note')
            ->assertSee('Copy Approval Note')
            ->assertSee('Campaign Studio Approval Evidence')
            ->assertSee('Campaign Approval Command Panel')
            ->assertSee('Management handoff for reviewed campaign packs')
            ->assertSee('Generate reviewed pack')
            ->assertSee('Manual publishing evidence')
            ->assertSee('does not publish Google Business posts, send WhatsApp or email messages')
            ->assertDontSee('test-key');
    }

    public function test_campaign_studio_index_shows_connected_state_without_exposing_api_key(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.enabled' => true,
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
            'campaign_studio.text_model' => 'gpt-5.5',
            'campaign_studio.image_model' => 'gpt-image-2',
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->get(route('backend_Campaign_Studio_Index'))
            ->assertOk()
            ->assertSee('Ready to generate')
            ->assertSee('OpenAI Connection Readiness')
            ->assertSee('Connected')
            ->assertSee('Test OpenAI Connection')
            ->assertSee('Connection Readiness Score')
            ->assertSee('Campaign Studio prepares review-first assets only')
            ->assertSee('Connection Evidence')
            ->assertSee('Server environment contains an API key')
            ->assertSee('Campaign Studio Connection Proof Pack')
            ->assertSee('Server configuration')
            ->assertSee('Live API proof')
            ->assertSee('Generation boundary')
            ->assertSee('External publishing')
            ->assertSee('Prepare approval packet')
            ->assertSee('Record manual publishing evidence')
            ->assertSee('Connection proof pack is read-only')
            ->assertSee('https://api.openai.com/v1/responses')
            ->assertSee('Text: gpt-5.5; image: gpt-image-2')
            ->assertSee('Generated outputs stay internal')
            ->assertSee('Campaign Approval Command Panel')
            ->assertSee('Ready for reviewed generation')
            ->assertSee('Generate Campaign')
            ->assertSee('Manual publishing evidence')
            ->assertDontSee('test-key');
    }

    public function test_campaign_studio_connection_test_reports_missing_api_key_safely(): void
    {
        config([
            'campaign_studio.api_key' => null,
            'campaign_studio.enabled' => true,
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->post(route('backend_Campaign_Studio_Test_Connection'))
            ->assertRedirect(route('backend_Campaign_Studio_Index'))
            ->assertSessionHas('error_message', 'OPENAI_API_KEY is not configured.');

        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'campaign_studio_connection_test',
            'status' => 'failed',
        ]);
    }

    public function test_campaign_studio_connection_test_uses_minimal_openai_request_without_images(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.enabled' => true,
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
            'campaign_studio.text_model' => 'gpt-5.5',
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'output_text' => json_encode([
                    'status' => 'ok',
                    'message' => 'Campaign Studio OpenAI connection verified for PSFM admin.',
                ]),
            ], 200),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->post(route('backend_Campaign_Studio_Test_Connection'))
            ->assertRedirect(route('backend_Campaign_Studio_Index'))
            ->assertSessionHas('success_message');

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            $payload = $request->data();

            return $request->url() === 'https://api.openai.com/v1/responses'
                && ($payload['model'] ?? null) === 'gpt-5.5'
                && !isset($payload['tools'])
                && str_contains((string) ($payload['input'] ?? ''), '"status":"ok"');
        });

        $log = SeoGenerationLog::where('action', 'campaign_studio_connection_test')->latest('id')->first();

        $this->assertNotNull($log);
        $this->assertSame('passed', $log->status);
        $this->assertStringNotContainsString('test-key', json_encode($log->toArray()));
    }

    public function test_campaign_studio_returns_structured_text_and_generated_images(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
            'campaign_studio.image_count' => 1,
            'campaign_studio.max_retries' => 1,
            'psfm_ai.retry.delay_ms' => 0,
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::sequence()
                ->push([
                    'output_text' => json_encode([
                        'concept' => 'Position PSFM as the dependable monthly HVAC partner for commercial facilities that cannot afford downtime.',
                        'readiness_score' => 88,
                        'strategic_angle' => 'Lead with operational continuity and planned maintenance discipline for Jeddah commercial buildings.',
                        'primary_cta' => 'Request a maintenance review',
                        'next_best_action' => 'Confirm the landing page offer and WhatsApp routing before launch.',
                        'audience_pain_points' => [
                            'Unexpected AC downtime affects tenants and staff.',
                            'Procurement teams need clear service scope before quotation.',
                        ],
                        'copy_variants' => [
                            ['headline' => 'Keep Your Facility Running', 'body' => 'Monthly HVAC care for commercial teams that need predictable comfort and fewer disruptions.'],
                            ['headline' => 'Maintenance Without Delay', 'body' => 'A professional PSFM plan for planned checks, urgent support, and clear reporting.'],
                            ['headline' => 'Protect Every Operating Hour', 'body' => 'Give your facility a maintenance rhythm built for Saudi commercial operations.'],
                        ],
                        'channel_plan' => [
                            ['channel' => 'LinkedIn', 'objective' => 'Reach facility managers', 'recommended_message' => 'Promote planned HVAC maintenance for commercial uptime.', 'tracking_event' => 'Lead'],
                            ['channel' => 'Website', 'objective' => 'Convert service visitors', 'recommended_message' => 'Add a maintenance review CTA near service proof points.', 'tracking_event' => 'Contact'],
                            ['channel' => 'WhatsApp', 'objective' => 'Capture urgent enquiries', 'recommended_message' => 'Use a short review request message for faster qualification.', 'tracking_event' => 'Lead'],
                        ],
                        'post_drafts' => [
                            ['platform' => 'Google Business Profile', 'title' => 'Professional HVAC Maintenance in Jeddah', 'body' => 'PSFM supports commercial facilities in Jeddah with planned HVAC maintenance coordination, service review, and professional follow-up for business sites.', 'cta' => 'Call now', 'approval_note' => 'Confirm service availability before publishing.'],
                            ['platform' => 'LinkedIn', 'title' => 'Keep Commercial Facilities Running', 'body' => 'Monthly HVAC maintenance helps facility managers reduce disruption and improve operating confidence. PSFM can review the site scope and prepare quotation support.', 'cta' => 'Request a maintenance review', 'approval_note' => 'Use only after management approves the offer scope.'],
                        ],
                        'measurement_plan' => [
                            'Track Lead events from WhatsApp and request forms.',
                            'Review qualified enquiries by service and city.',
                        ],
                        'risk_guardrails' => [
                            'Do not promise guaranteed emergency response unless operations confirms availability.',
                            'Avoid naming clients or certifications without approval.',
                        ],
                        'missing_inputs' => [
                            'Final monthly maintenance package scope.',
                        ],
                        'launch_checklist' => [
                            'Approve offer and CTA',
                            'Prepare landing page',
                            'Launch LinkedIn creative',
                        ],
                        'image_prompts' => [
                            'Premium commercial facility maintenance scene with HVAC technicians and clean branded service atmosphere.',
                        ],
                    ]),
                ], 200)
                ->push([
                    'output' => [
                        [
                            'type' => 'image_generation_call',
                            'result' => base64_encode('fake-png-data'),
                        ],
                    ],
                ], 200),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertOk()
            ->assertJsonPath('readiness_score', 88)
            ->assertJsonPath('strategic_angle', 'Lead with operational continuity and planned maintenance discipline for Jeddah commercial buildings.')
            ->assertJsonPath('primary_cta', 'Request a maintenance review')
            ->assertJsonPath('channel_plan.0.tracking_event', 'Lead')
            ->assertJsonPath('post_drafts.0.platform', 'Google Business Profile')
            ->assertJsonPath('post_drafts.0.cta', 'Call now')
            ->assertJsonPath('copy_variants.0.headline', 'Keep Your Facility Running')
            ->assertJsonPath('images.0.data_url', 'data:image/png;base64,' . base64_encode('fake-png-data'));

        Http::assertSentCount(2);
    }

    public function test_campaign_studio_returns_copy_when_image_generation_fails(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
            'campaign_studio.image_count' => 1,
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::sequence()
                ->push([
                    'output_text' => json_encode([
                        'concept' => 'Position PSFM as a reliable service partner for Saudi commercial facilities.',
                        'readiness_score' => 76,
                        'strategic_angle' => 'Use dependable coordination and multi-service support as the central value proposition.',
                        'primary_cta' => 'Contact PSFM for service review',
                        'next_best_action' => 'Confirm the campaign landing page and inquiry owner.',
                        'audience_pain_points' => [
                            'Facilities need a single accountable service path.',
                            'Procurement teams need clear communication before approval.',
                        ],
                        'copy_variants' => [
                            ['headline' => 'Reliable Facility Support', 'body' => 'Practical service support for Saudi commercial operations.'],
                            ['headline' => 'Built for Daily Operations', 'body' => 'A structured PSFM campaign for facility managers and procurement teams.'],
                            ['headline' => 'Service Support Without Delay', 'body' => 'Clear coordination for maintenance, manpower, and cleaning requirements.'],
                        ],
                        'channel_plan' => [
                            ['channel' => 'LinkedIn', 'objective' => 'Build corporate authority', 'recommended_message' => 'Promote PSFM as a structured facility support partner.', 'tracking_event' => 'Lead'],
                        ],
                        'post_drafts' => [
                            ['platform' => 'Google Business Profile', 'title' => 'Facility Services in Saudi Arabia', 'body' => 'PSFM reviews facility management, maintenance, manpower, and cleaning requirements for Saudi commercial sites with professional coordination.', 'cta' => 'Contact PSFM', 'approval_note' => 'Publish manually only after profile owner approval.'],
                        ],
                        'measurement_plan' => [
                            'Track Contact and Lead events from campaign CTAs.',
                        ],
                        'risk_guardrails' => [
                            'Keep availability wording subject to scope review.',
                        ],
                        'missing_inputs' => [],
                        'launch_checklist' => [
                            'Review offer scope',
                            'Prepare landing content',
                            'Launch campaign channels',
                        ],
                        'image_prompts' => [
                            'Premium Saudi facility management service scene.',
                        ],
                    ]),
                ], 200)
                ->push(['error' => ['message' => 'image model unavailable']], 500)
                ->push(['error' => ['message' => 'image model unavailable']], 500),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertOk()
            ->assertJsonPath('concept', 'Position PSFM as a reliable service partner for Saudi commercial facilities.')
            ->assertJsonPath('images', [])
            ->assertJsonCount(1, 'warnings');

        Http::assertSentCount(3);
    }

    public function test_campaign_studio_extracts_nested_base64_image_payloads(): void
    {
        config([
            'campaign_studio.api_key' => 'test-key',
            'campaign_studio.endpoint' => 'https://api.openai.com/v1/responses',
            'campaign_studio.image_count' => 1,
            'psfm_ai.retry.delay_ms' => 0,
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::sequence()
                ->push([
                    'output_text' => json_encode([
                        'concept' => 'Position PSFM as a reliable service partner for Saudi commercial facilities.',
                        'readiness_score' => 76,
                        'strategic_angle' => 'Use dependable coordination and multi-service support as the central value proposition.',
                        'primary_cta' => 'Contact PSFM for service review',
                        'next_best_action' => 'Confirm the campaign landing page and inquiry owner.',
                        'audience_pain_points' => [
                            'Facilities need a single accountable service path.',
                            'Procurement teams need clear communication before approval.',
                        ],
                        'copy_variants' => [
                            ['headline' => 'Reliable Facility Support', 'body' => 'Practical service support for Saudi commercial operations.'],
                            ['headline' => 'Built for Daily Operations', 'body' => 'A structured PSFM campaign for facility managers and procurement teams.'],
                            ['headline' => 'Service Support Without Delay', 'body' => 'Clear coordination for maintenance, manpower, and cleaning requirements.'],
                        ],
                        'channel_plan' => [
                            ['channel' => 'LinkedIn', 'objective' => 'Build corporate authority', 'recommended_message' => 'Promote PSFM as a structured facility support partner.', 'tracking_event' => 'Lead'],
                        ],
                        'post_drafts' => [
                            ['platform' => 'Google Business Profile', 'title' => 'Facility Services in Saudi Arabia', 'body' => 'PSFM reviews facility management, maintenance, manpower, and cleaning requirements for Saudi commercial sites with professional coordination.', 'cta' => 'Contact PSFM', 'approval_note' => 'Publish manually only after profile owner approval.'],
                        ],
                        'measurement_plan' => [
                            'Track Contact and Lead events from campaign CTAs.',
                        ],
                        'risk_guardrails' => [
                            'Keep availability wording subject to scope review.',
                        ],
                        'missing_inputs' => [],
                        'launch_checklist' => [
                            'Review offer scope',
                            'Prepare landing content',
                            'Launch campaign channels',
                        ],
                        'image_prompts' => [
                            'Premium Saudi facility management service scene.',
                        ],
                    ]),
                ], 200)
                ->push([
                    'output' => [
                        [
                            'type' => 'message',
                            'content' => [
                                [
                                    'type' => 'output_image',
                                    'b64_json' => base64_encode('nested-fake-png-data'),
                                ],
                            ],
                        ],
                    ],
                ], 200),
        ]);

        $this
            ->actingAs($this->admin(['campaign_studio.manage']), 'admin')
            ->postJson(route('backend_Campaign_Studio_Generate'), $this->validPayload())
            ->assertOk()
            ->assertJsonPath('images.0.data_url', 'data:image/png;base64,' . base64_encode('nested-fake-png-data'));

        Http::assertSentCount(2);
    }
}
