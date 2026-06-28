<?php

namespace Tests\Feature;

use App\Http\Controllers\Mcp\PsfmMcpController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PsfmMcpServerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'psfm_mcp.enabled' => true,
            'psfm_mcp.bearer_token' => 'test-token',
            'psfm_mcp.public_origin' => 'https://mcp.premium-sa.com',
            'psfm_mcp.rate_limit_per_minute' => 100,
        ]);

        Cache::flush();

        $this->registerMcpRoutesForTest();
    }

    public function test_mcp_rejects_unauthenticated_requests(): void
    {
        $this->get('/sse')->assertStatus(401);
    }

    public function test_mcp_lists_only_approved_tools(): void
    {
        $sessionId = 'test-session';
        Cache::put('psfm_mcp_session:' . $sessionId, true, now()->addMinutes(5));
        Cache::put('psfm_mcp_queue:' . $sessionId, [], now()->addMinutes(5));

        $this
            ->withHeader('Authorization', 'Bearer test-token')
            ->postJson('/sse/message?sessionId=' . $sessionId, [
                'jsonrpc' => '2.0',
                'id' => 1,
                'method' => 'tools/list',
            ])
            ->assertAccepted();

        $queued = Cache::get('psfm_mcp_queue:' . $sessionId);
        $tools = $queued[0]['result']['tools'];

        $this->assertCount(7, $tools);
        $this->assertSame([
            'website_seo_page_analysis',
            'lead_inquiry_reading',
            'quotation_draft_generation',
            'hr_candidate_filtering',
            'operations_schedule_reading',
            'seo_task_planning',
            'backlink_outreach_planning',
        ], array_column($tools, 'name'));

        foreach ($tools as $tool) {
            $this->assertFalse($tool['inputSchema']['additionalProperties']);
            $this->assertTrue($tool['annotations']['readOnlyHint']);
            $this->assertFalse($tool['annotations']['destructiveHint']);
            $this->assertTrue($tool['annotations']['idempotentHint']);
            $this->assertFalse($tool['annotations']['openWorldHint']);
        }
    }

    public function test_mcp_rejects_unapproved_tools(): void
    {
        $sessionId = 'test-session';
        Cache::put('psfm_mcp_session:' . $sessionId, true, now()->addMinutes(5));
        Cache::put('psfm_mcp_queue:' . $sessionId, [], now()->addMinutes(5));

        $this
            ->withHeader('Authorization', 'Bearer test-token')
            ->postJson('/sse/message?sessionId=' . $sessionId, [
                'jsonrpc' => '2.0',
                'id' => 2,
                'method' => 'tools/call',
                'params' => [
                    'name' => 'server_file_read',
                    'arguments' => [],
                ],
            ])
            ->assertAccepted();

        $queued = Cache::get('psfm_mcp_queue:' . $sessionId);

        $this->assertSame(-32602, $queued[0]['error']['code']);
        $this->assertStringContainsString('not approved', $queued[0]['error']['message']);
    }

    public function test_mcp_quotation_draft_includes_turnkey_ifm_clarifications(): void
    {
        $sessionId = 'test-session';
        Cache::put('psfm_mcp_session:' . $sessionId, true, now()->addMinutes(5));
        Cache::put('psfm_mcp_queue:' . $sessionId, [], now()->addMinutes(5));

        $this
            ->withHeader('Authorization', 'Bearer test-token')
            ->postJson('/sse/message?sessionId=' . $sessionId, [
                'jsonrpc' => '2.0',
                'id' => 3,
                'method' => 'tools/call',
                'params' => [
                    'name' => 'quotation_draft_generation',
                    'arguments' => [
                        'client_name' => 'Sindalah Operations Co',
                        'service_scope' => 'Turnkey IFM for remote hospitality site',
                        'ifm_scope_details' => 'Include pest control, monthly HVAC PPM, contingency callouts, equipment, consumables, accommodation, transport, permits, and demobilization.',
                        'location' => 'NEOM / Tabuk Region',
                        'contract_duration' => '12 months',
                        'manpower_count' => 35,
                        'language' => 'en',
                    ],
                ],
            ])
            ->assertAccepted();

        $queued = Cache::get('psfm_mcp_queue:' . $sessionId);
        $data = $queued[0]['result']['structuredContent']['data'];

        $this->assertStringContainsString('Turnkey IFM', implode(' ', $data['scope']));
        $this->assertStringContainsString('monthly HVAC preventive maintenance', implode(' ', $data['turnkey_ifm_clarifications']));
        $this->assertStringContainsString('pest control', $data['client_scope_note']);
        $this->assertStringContainsString('equipment, technical PPM, contingency coverage', implode(' ', $data['commercial_terms']));
    }

    public function test_streamable_http_lists_tools_when_public_no_auth_is_enabled(): void
    {
        config(['psfm_mcp.allow_public_no_auth' => true]);

        $this
            ->postJson('/sse', [
                'jsonrpc' => '2.0',
                'id' => 1,
                'method' => 'tools/list',
            ])
            ->assertOk()
            ->assertJsonPath('jsonrpc', '2.0')
            ->assertJsonPath('id', 1)
            ->assertJsonCount(7, 'result.tools');
    }

    private function registerMcpRoutesForTest(): void
    {
        if (Route::has('psfm_mcp_sse')) {
            return;
        }

        Route::get('/sse', [PsfmMcpController::class, 'sse'])->name('psfm_mcp_sse');
        Route::post('/sse', [PsfmMcpController::class, 'sse']);
        Route::post('/sse/message', [PsfmMcpController::class, 'message'])->name('psfm_mcp_message');
    }
}
