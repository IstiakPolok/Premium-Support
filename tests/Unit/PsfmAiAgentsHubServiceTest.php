<?php

namespace Tests\Unit;

use App\Services\PsfmAiAgentsHubService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PsfmAiAgentsHubServiceTest extends TestCase
{
    public function test_connected_published_agents_are_callable_for_admin_drafts(): void
    {
        config([
            'psfm_ai.workspace_agents.agents' => [
                'quotation_tender' => [
                    'name' => 'PSFM Quotation, Proposal & Tender Agent',
                    'api_endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger',
                    'published' => true,
                    'admin_enabled' => true,
                ],
                'operations_site_visit' => [
                    'name' => 'PSFM Operations & Site Visit Agent',
                    'api_endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_ops/trigger',
                    'published' => true,
                    'admin_enabled' => true,
                ],
                'recruitment_manpower' => [
                    'name' => 'PSFM Recruitment & Manpower Agent',
                    'api_endpoint' => null,
                    'published' => true,
                    'admin_enabled' => true,
                ],
            ],
        ]);

        $service = app(PsfmAiAgentsHubService::class);

        $this->assertSame(['quotation_tender', 'operations_site_visit'], $service->callableAgentKeys());
    }

    public function test_specialist_agent_draft_call_stays_server_side_and_draft_only(): void
    {
        config([
            'psfm_ai.workspace_agents.access_token' => 'test-workspace-token',
            'psfm_ai.workspace_agents.connect_timeout' => 1,
            'psfm_ai.workspace_agents.timeout' => 2,
            'psfm_ai.workspace_agents.agents' => [
                'quotation_tender' => [
                    'name' => 'PSFM Quotation, Proposal & Tender Agent',
                    'api_endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger',
                    'published' => true,
                    'admin_enabled' => true,
                ],
            ],
        ]);

        Http::fake([
            'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger' => Http::response([], 202),
        ]);

        $result = app(PsfmAiAgentsHubService::class)->draft(
            'quotation_tender',
            'Prepare a proposal draft for a Jeddah facilities maintenance tender.',
            101
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['queued']);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger'
                && $request->hasHeader('Authorization', 'Bearer test-workspace-token')
                && $request['conversation_key'] === 'psfm_admin_quotation_tender'
                && str_contains((string) $request['input'], 'Create a PSFM admin-panel draft only.')
                && str_contains((string) $request['input'], 'Do not send, submit, publish, update CRM, or claim external action.');
        });
    }

    public function test_disconnected_agent_is_not_callable(): void
    {
        config([
            'psfm_ai.workspace_agents.access_token' => 'test-workspace-token',
            'psfm_ai.workspace_agents.agents' => [
                'recruitment_manpower' => [
                    'name' => 'PSFM Recruitment & Manpower Agent',
                    'api_endpoint' => null,
                    'published' => true,
                    'admin_enabled' => true,
                ],
            ],
        ]);

        $result = app(PsfmAiAgentsHubService::class)->draft('recruitment_manpower', 'Draft a job description.', 101);

        $this->assertFalse($result['ok']);
        $this->assertSame('This agent is not connected for admin-panel draft calls yet.', $result['message']);
    }

    public function test_draft_calls_stop_when_workspace_agents_are_disabled(): void
    {
        config([
            'psfm_ai.workspace_agents.enabled' => false,
            'psfm_ai.workspace_agents.access_token' => 'test-workspace-token',
            'psfm_ai.workspace_agents.agents' => [
                'quotation_tender' => [
                    'name' => 'PSFM Quotation, Proposal & Tender Agent',
                    'api_endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger',
                    'published' => true,
                    'admin_enabled' => true,
                ],
            ],
        ]);

        Http::fake();

        $result = app(PsfmAiAgentsHubService::class)->draft('quotation_tender', 'Draft a proposal.', 101);

        $this->assertFalse($result['ok']);
        $this->assertSame('PSFM Workspace Agents are disabled in the server environment.', $result['message']);

        Http::assertNothingSent();
    }
}
