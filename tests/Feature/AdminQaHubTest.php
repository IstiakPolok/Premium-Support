<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AiApprovalItem;
use App\Models\PsfmQaCycle;
use App\Models\PsfmQaExportLog;
use App\Models\PsfmQaExternalSync;
use App\Support\AdminPermissions;
use App\Support\PsfmQaHubService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminQaHubTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        if (Schema::hasTable('psfm_qa_cycles')) {
            PsfmQaCycle::where('cycle_uid', 'like', 'qa-hub-test-%')->delete();
        }

        if (Schema::hasTable('ai_approval_items')) {
            AiApprovalItem::where('key', 'like', 'qa-hub-%qa-hub-test-%')->delete();
        }

        parent::tearDown();
    }

    public function test_qa_hub_renders_for_authorized_admin_and_blocks_unauthorized_admin(): void
    {
        $this->assertSame('qa_hub.view', AdminPermissions::routePermission('backend_Qa_Hub_Index'));
        $this->assertSame('qa_hub.manage', AdminPermissions::routePermission('backend_Qa_Hub_Cycle_Store'));
        $this->assertSame('qa_hub.export', AdminPermissions::routePermission('backend_Qa_Hub_Export'));
        $this->assertSame('qa_hub.sync', AdminPermissions::routePermission('backend_Qa_Hub_Notion_Sync'));

        $this
            ->actingAs($this->admin(['leads.view']), 'admin')
            ->get(route('backend_Qa_Hub_Index'))
            ->assertRedirect(route('backend_Home_Index'));

        $this
            ->actingAs($this->admin(['qa_hub.view']), 'admin')
            ->get(route('backend_Qa_Hub_Index'))
            ->assertOk()
            ->assertSee('PSFM Admin QA Hub')
            ->assertSee('QA Cycle Register')
            ->assertDontSee('Create QA Cycle');

        $this
            ->actingAs($this->admin(['qa_hub.view', 'qa_hub.manage']), 'admin')
            ->get(route('backend_Qa_Hub_Index'))
            ->assertOk()
            ->assertSee('Create QA Cycle');
    }

    public function test_manager_can_create_cycle_record_double_checks_and_generate_approval_item(): void
    {
        $admin = $this->admin(['qa_hub.view', 'qa_hub.manage']);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Qa_Hub_Cycle_Store'), [
                'task_title' => 'QA Hub Test CRM export verification',
                'subsystem' => 'Exports',
                'completed_fixes' => 'QA TEST - DO NOT PUBLISH export cycle opened.',
                'next_safe_step' => 'Run first verification check.',
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $cycle = PsfmQaCycle::where('task_title', 'QA Hub Test CRM export verification')->latest('id')->firstOrFail();
        $cycle->update(['cycle_uid' => 'qa-hub-test-' . $cycle->id]);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Qa_Hub_Check_Store', $cycle), [
                'check_stage' => 'first_check',
                'result' => 'Pass',
                'summary' => 'First check passed. Existing export buttons still render.',
                'duplicates_detected' => 'No duplicate buttons or export routes detected.',
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Qa_Hub_Check_Store', $cycle), [
                'check_stage' => 'second_check',
                'result' => 'Needs Review',
                'summary' => 'Second check found a risky sensitive data export action needing approval.',
                'risky_actions' => 'Sensitive export requires admin approval before use.',
                'approval_required' => '1',
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $cycle->refresh();

        $this->assertSame('Pass', $cycle->first_check_result);
        $this->assertSame('Needs Review', $cycle->second_check_result);
        $this->assertSame('Needs Approval', $cycle->status);
        $this->assertSame(2, $cycle->checks()->count());
        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'qa-hub-approval-' . $cycle->cycle_uid,
            'permission' => 'qa_hub.manage',
        ]);
    }

    public function test_export_formats_are_permission_gated_and_logged(): void
    {
        $cycle = PsfmQaCycle::create([
            'cycle_uid' => 'qa-hub-test-export',
            'task_title' => 'QA Hub Test Export',
            'subsystem' => 'Exports',
            'status' => 'Verified',
        ]);

        $this
            ->actingAs($this->admin(['qa_hub.view']), 'admin')
            ->get(route('backend_Qa_Hub_Export', [$cycle, 'csv']))
            ->assertRedirect(route('backend_Home_Index'));

        foreach (['csv', 'xlsx', 'docx', 'pdf'] as $format) {
            $response = $this
                ->actingAs($this->admin(['qa_hub.view', 'qa_hub.export']), 'admin')
                ->get(route('backend_Qa_Hub_Export', [$cycle, $format]));

            $response->assertOk();
        }

        $this->assertSame(4, PsfmQaExportLog::where('psfm_qa_cycle_id', $cycle->id)->count());
        $this->assertDatabaseHas('psfm_qa_export_logs', [
            'psfm_qa_cycle_id' => $cycle->id,
            'format' => 'xlsx',
            'permission_key' => 'qa_hub.export',
        ]);
    }

    public function test_notion_sync_blocks_without_exact_approval_or_configuration(): void
    {
        $cycle = PsfmQaCycle::create([
            'cycle_uid' => 'qa-hub-test-notion-blocked',
            'task_title' => 'QA Hub Test Notion Blocked',
            'subsystem' => 'Connector Readiness',
            'status' => 'In Review',
        ]);
        $admin = $this->admin(['qa_hub.view', 'qa_hub.sync']);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Qa_Hub_Notion_Sync', $cycle), [
                'approval_phrase' => 'sync now',
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $this->assertDatabaseHas('psfm_qa_external_syncs', [
            'psfm_qa_cycle_id' => $cycle->id,
            'connector' => 'notion',
            'status' => 'pending_approval',
            'external_key' => 'psfm_qa_cycle:' . $cycle->cycle_uid,
        ]);

        config([
            'psfm_integrations.tools.notion.required_values.NOTION_API_KEY' => null,
            'psfm_integrations.tools.notion.database_id' => null,
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->post(route('backend_Qa_Hub_Notion_Sync', $cycle), [
                'approval_phrase' => PsfmQaHubService::NOTION_APPROVAL_PHRASE,
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $this->assertDatabaseHas('psfm_qa_external_syncs', [
            'psfm_qa_cycle_id' => $cycle->id,
            'connector' => 'notion',
            'status' => 'blocked',
        ]);
    }

    public function test_notion_sync_searches_before_updating_existing_record(): void
    {
        $cycle = PsfmQaCycle::create([
            'cycle_uid' => 'qa-hub-test-notion-dedupe',
            'task_title' => 'QA Hub Test Notion Dedupe',
            'subsystem' => 'Connector Readiness',
            'status' => 'Verified',
        ]);

        config([
            'psfm_integrations.tools.notion.required_values.NOTION_API_KEY' => 'test-notion-key',
            'psfm_integrations.tools.notion.database_id' => 'test-database-id',
        ]);

        Http::fake([
            'https://api.notion.com/v1/databases/test-database-id/query' => Http::response([
                'results' => [
                    ['id' => 'existing-page-id'],
                ],
            ], 200),
            'https://api.notion.com/v1/pages/existing-page-id' => Http::response([
                'id' => 'existing-page-id',
            ], 200),
        ]);

        $this
            ->actingAs($this->admin(['qa_hub.view', 'qa_hub.sync']), 'admin')
            ->post(route('backend_Qa_Hub_Notion_Sync', $cycle), [
                'approval_phrase' => PsfmQaHubService::NOTION_APPROVAL_PHRASE,
            ])
            ->assertRedirect(route('backend_Qa_Hub_Index'));

        $this->assertDatabaseHas('psfm_qa_external_syncs', [
            'psfm_qa_cycle_id' => $cycle->id,
            'connector' => 'notion',
            'status' => 'synced',
            'dedupe_checked' => true,
            'duplicate_found' => true,
            'external_id' => 'existing-page-id',
        ]);

        Http::assertSentCount(2);
    }

    public function test_daily_operations_assistant_creates_one_internal_report_per_day(): void
    {
        if (Schema::hasTable('contacts')) {
            DB::table('contacts')->insert([
                'name' => 'QA TEST - DO NOT PUBLISH',
                'email' => 'qa@example.com',
                'phone' => '+966500000000',
                'messages' => 'Internal daily assistant QA sample.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->artisan('psfm:daily-operations-assistant')
            ->assertExitCode(0);

        $cycleUid = 'psfm-daily-ops-' . now('Asia/Riyadh')->format('Ymd');
        $this->assertDatabaseHas('psfm_qa_cycles', [
            'cycle_uid' => $cycleUid,
            'subsystem' => 'Daily Operations Assistant',
        ]);

        $this->artisan('psfm:daily-operations-assistant')
            ->assertExitCode(0);

        $this->assertSame(1, PsfmQaCycle::where('cycle_uid', $cycleUid)->count());
        $cycle = PsfmQaCycle::where('cycle_uid', $cycleUid)->firstOrFail();

        $this->assertStringContainsString('No external replies', (string) $cycle->completed_fixes);
        $this->assertStringContainsString('Inquiries:', (string) $cycle->daily_assistant_summary);
    }

    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => random_int(3000, 9000),
            'type' => 'limited',
            'permissions' => $permissions,
            'name' => 'QA Hub Admin',
            'email' => 'qa-hub-' . Str::random(8) . '@psfm.test',
        ]);
    }
}
