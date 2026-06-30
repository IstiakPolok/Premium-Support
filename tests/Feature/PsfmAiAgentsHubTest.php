<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PsfmAiAgentsHubTest extends TestCase
{
    public function test_ai_agents_hub_renders_connected_workspace_agents(): void
    {
        $admin = new Admin([
            'id' => 3001,
            'type' => 'limited',
            'permissions' => ['ai_agents_hub.view', 'ai_agents_hub.run'],
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->get(route('backend_Ai_Agents_Hub_Index'))
            ->assertOk()
            ->assertSee('AI Agents Hub')
            ->assertSee('PSFM Quotation, Proposal &amp; Tender Agent', false)
            ->assertSee('agtch_6a42889731c48191a0e69c222da118e4')
            ->assertSee('PSFM Operations &amp; Site Visit Agent', false)
            ->assertSee('agtch_6a4286a1d5d88191b6c9b83d3e1382c3')
            ->assertSee('All admin calls produce draft/advisory output only')
            ->assertSee('Email and WhatsApp remain manual-send workflows');
    }

    public function test_ai_agents_hub_does_not_render_server_tokens(): void
    {
        config([
            'psfm_ai.workspace_agents.access_token' => 'secret-workspace-agent-token',
        ]);

        $admin = new Admin([
            'id' => 3002,
            'type' => 'limited',
            'permissions' => ['ai_agents_hub.view', 'ai_agents_hub.run'],
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->get(route('backend_Ai_Agents_Hub_Index'))
            ->assertOk()
            ->assertSee('Configured')
            ->assertDontSee('secret-workspace-agent-token');
    }

    public function test_ai_agents_hub_draft_route_calls_workspace_agent_server_side_only(): void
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

        $admin = new Admin([
            'id' => 3003,
            'type' => 'limited',
            'permissions' => ['ai_agents_hub.view', 'ai_agents_hub.run'],
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Ai_Agents_Hub_Draft'), [
                'agent_key' => 'quotation_tender',
                'input' => 'Prepare a proposal draft for a Jeddah IFM tender.',
            ])
            ->assertRedirect(route('backend_Ai_Agents_Hub_Index'))
            ->assertSessionHas('success_message', 'PSFM Quotation, Proposal & Tender Agent draft request queued. Review the Workspace Agent activity in ChatGPT.');

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.chatgpt.com/v1/workspace_agents/agtch_quote/trigger'
                && $request->hasHeader('Authorization', 'Bearer test-workspace-token')
                && $request['conversation_key'] === 'psfm_admin_quotation_tender'
                && str_contains((string) $request['input'], 'Do not send, submit, publish, update CRM, or claim external action.');
        });
    }
}
