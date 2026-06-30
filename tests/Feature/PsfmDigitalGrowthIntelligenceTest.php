<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PsfmDigitalGrowthAuditRun;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PsfmDigitalGrowthIntelligenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_locally_without_exposing_server_tokens(): void
    {
        config([
            'psfm_ai.digital_growth.access_token' => 'secret-digital-growth-token',
            'psfm_ai.digital_growth.endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_test_growth/trigger',
            'psfm_ai.digital_growth.trigger_id' => 'agtch_test_growth',
            'psfm_ai.data_imports.live_import_enabled' => false,
        ]);

        $this->assertSame('digital_growth_intelligence.view', AdminPermissions::routePermission('backend_Digital_Growth_Intelligence_Index'));
        $this->assertSame('digital_growth_intelligence.run', AdminPermissions::routePermission('backend_Digital_Growth_Intelligence_Run'));

        $this
            ->actingAs($this->admin(['digital_growth_intelligence.view']), 'admin')
            ->get('/admin/dashboard/digital-growth-intelligence')
            ->assertOk()
            ->assertSee('Digital Growth Intelligence')
            ->assertSee('Run Read-Only Audit')
            ->assertSee('agtch_test_growth')
            ->assertSee('Readiness only')
            ->assertDontSee('secret-digital-growth-token');
    }

    public function test_run_action_calls_published_workspace_agent_server_side_only(): void
    {
        config([
            'psfm_ai.digital_growth.access_token' => 'test-digital-growth-token',
            'psfm_ai.digital_growth.endpoint' => 'https://api.chatgpt.com/v1/workspace_agents/agtch_test_growth/trigger',
            'psfm_ai.digital_growth.trigger_id' => 'agtch_test_growth',
            'psfm_ai.digital_growth.connect_timeout' => 1,
            'psfm_ai.digital_growth.timeout' => 2,
            'psfm_ai.data_imports.live_import_enabled' => false,
        ]);

        Http::fake([
            'https://api.chatgpt.com/v1/workspace_agents/agtch_test_growth/trigger' => Http::response([], 202),
        ]);

        $admin = $this->admin([
            'digital_growth_intelligence.view',
            'digital_growth_intelligence.run',
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Digital_Growth_Intelligence_Run'))
            ->assertRedirect(route('backend_Digital_Growth_Intelligence_Index'))
            ->assertSessionHas('warning_message', 'Digital Growth Intelligence request was queued through the Workspace Agent API trigger.');

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.chatgpt.com/v1/workspace_agents/agtch_test_growth/trigger'
                && $request->hasHeader('Authorization', 'Bearer test-digital-growth-token')
                && $request['conversation_key'] === 'psfm_digital_growth_intelligence'
                && str_contains((string) $request['input'], 'read_only_site_audit')
                && str_contains((string) $request['input'], 'No live SEO, CMS, DNS, redirect, sitemap, robots, tracking, deployment, database, email, or outreach change without approval.');
        });

        $run = PsfmDigitalGrowthAuditRun::latest('id')->firstOrFail();

        $this->assertSame('queued', $run->status);
        $this->assertSame('agtch_test_growth', $run->request_payload['dreamhost_integration']['agent_trigger_id']);
        $this->assertStringNotContainsString('test-digital-growth-token', json_encode($run->request_payload));
        $this->assertStringContainsString('Workspace Agent API trigger accepted', (string) $run->executive_summary);
    }

    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => 4100,
            'type' => 'limited',
            'permissions' => $permissions,
        ]);
    }
}
