<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PsfmMediaAsset;
use App\Models\PsfmMediaAuditIssue;
use App\Models\PsfmMediaAuditRun;
use App\Models\Service;
use App\Support\AdminImageUpload;
use App\Support\AdminPermissions;
use App\Support\MediaSpeedHealthScanner;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class MediaSpeedHealthTest extends TestCase
{
    use DatabaseTransactions;

    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $file) {
            if (File::exists($file)) {
                File::delete($file);
            }
        }

        Service::where('slug', 'qa-media-speed-health')->delete();
        Service::where('slug', 'qa-media-speed-health-missing')->delete();

        parent::tearDown();
    }

    public function test_media_speed_health_dashboard_renders_for_authorized_admin(): void
    {
        $this->duplicateIssue();
        PsfmMediaAsset::create([
            'file_path' => 'media/service/qa-media-library-asset.jpg',
            'file_name' => 'qa-media-library-asset.jpg',
            'extension' => 'jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 128000,
            'width' => 1200,
            'height' => 800,
            'asset_type' => 'image',
            'service_category' => 'Facility Management',
            'upload_source' => 'QA TEST - DO NOT PUBLISH',
            'optimization_status' => 'not_reviewed',
            'duplicate_status' => 'unique',
            'last_seen_at' => now(),
        ]);

        $this
            ->actingAs($this->admin(['media_speed.view']), 'admin')
            ->get(route('backend_Media_Speed_Health_Index'))
            ->assertOk()
            ->assertSee('Media &amp; Speed Health', false)
            ->assertSee('Media Library Inventory')
            ->assertSee('qa-media-library-asset.jpg')
            ->assertSee('Facility Management')
            ->assertDontSee('Run Speed Scan')
            ->assertDontSee('Export Media Report')
            ->assertDontSee('Save')
            ->assertDontSee('Approve Cleanup')
            ->assertDontSee('Reject Cleanup')
            ->assertSee('Manage permission required')
            ->assertSee('Cleanup approval permission required');

        $this
            ->actingAs($this->admin(['media_speed.view', 'media_speed.scan']), 'admin')
            ->get(route('backend_Media_Speed_Health_Index'))
            ->assertOk()
            ->assertSee('Run Speed Scan')
            ->assertSee('Scan Missing Images')
            ->assertSee('Find Duplicate Files')
            ->assertDontSee('Export Media Report');

        $this
            ->actingAs($this->admin(['media_speed.view', 'media_speed.manage']), 'admin')
            ->get(route('backend_Media_Speed_Health_Index'))
            ->assertOk()
            ->assertSee('Save')
            ->assertDontSee('Approve Cleanup')
            ->assertSee('Cleanup approval permission required');

        $this
            ->actingAs($this->admin(['media_speed.view', 'media_speed.cleanup']), 'admin')
            ->get(route('backend_Media_Speed_Health_Index'))
            ->assertOk()
            ->assertDontSee('Save')
            ->assertSee('Approve Cleanup')
            ->assertSee('Reject Cleanup');

        $this
            ->actingAs($this->admin(['media_speed.view', 'media_speed.export']), 'admin')
            ->get(route('backend_Media_Speed_Health_Index'))
            ->assertOk()
            ->assertSee('Export Media Report');

        $this->assertSame('media_speed.view', AdminPermissions::routePermission('backend_Media_Speed_Health_Index'));
        $this->assertSame('media_speed.scan', AdminPermissions::routePermission('backend_Media_Speed_Health_Speed_Scan'));
        $this->assertSame('media_speed.optimize', AdminPermissions::routePermission('backend_Media_Speed_Health_Optimize'));
    }

    public function test_scanner_records_missing_large_and_duplicate_media_issues(): void
    {
        $directory = base_path('media/service');
        File::ensureDirectoryExists($directory);

        $duplicateA = $directory . DIRECTORY_SEPARATOR . 'qa-media-speed-health-a.jpg';
        $duplicateB = $directory . DIRECTORY_SEPARATOR . 'qa-media-speed-health-b.jpg';
        $payload = str_repeat('psfm-image-health-test', 30000);
        File::put($duplicateA, $payload);
        File::put($duplicateB, $payload);
        $this->createdFiles = [$duplicateA, $duplicateB];

        Service::create([
            'title' => 'QA Media Speed Health',
            'slug' => 'qa-media-speed-health',
            'image' => basename($duplicateA),
            'status' => 1,
        ]);

        Service::create([
            'title' => 'QA Missing Media Speed Health',
            'slug' => 'qa-media-speed-health-missing',
            'image' => 'qa-media-speed-health-missing.jpg',
            'status' => 1,
        ]);

        $run = app(MediaSpeedHealthScanner::class)->run('test');

        $this->assertGreaterThan(0, $run->assets_checked);
        $this->assertDatabaseHas('psfm_media_audit_issues', [
            'psfm_media_audit_run_id' => $run->id,
            'issue_type' => 'Duplicate File',
            'duplicate_risk' => 'High',
            'approval_required' => true,
        ]);
        $this->assertDatabaseHas('psfm_media_audit_issues', [
            'psfm_media_audit_run_id' => $run->id,
            'issue_type' => 'Missing Image',
            'new_asset_needed' => true,
            'approval_required' => true,
        ]);

        $this->assertTrue(
            PsfmMediaAuditIssue::where('psfm_media_audit_run_id', $run->id)
                ->whereIn('issue_type', ['Speed', 'Large Asset'])
                ->exists()
        );
    }

    public function test_scanner_flags_unused_orphan_and_hidden_useful_media_without_deleting_files(): void
    {
        $hiddenDirectory = base_path('media/service');
        $orphanDirectory = base_path('media/orphan');
        $unusedDirectory = base_path('media/misc');
        File::ensureDirectoryExists($hiddenDirectory);
        File::ensureDirectoryExists($orphanDirectory);
        File::ensureDirectoryExists($unusedDirectory);

        $hiddenUseful = $hiddenDirectory . DIRECTORY_SEPARATOR . 'qa-hidden-useful-media-health.jpg';
        $orphan = $orphanDirectory . DIRECTORY_SEPARATOR . 'qa-orphan-media-health.jpg';
        $unused = $unusedDirectory . DIRECTORY_SEPARATOR . 'qa-review-media-health.jpg';

        File::put($hiddenUseful, 'psfm-hidden-useful-media-health');
        File::put($orphan, 'psfm-orphan-media-health');
        File::put($unused, 'psfm-unused-media-health');
        $this->createdFiles = [$hiddenUseful, $orphan, $unused];

        $run = app(MediaSpeedHealthScanner::class)->run('test-unused-media');

        foreach ([
            'Hidden Useful Asset' => 'media/service/qa-hidden-useful-media-health.jpg',
            'Orphan Asset' => 'media/orphan/qa-orphan-media-health.jpg',
            'Unused Asset' => 'media/misc/qa-review-media-health.jpg',
        ] as $issueType => $assetPath) {
            $issue = PsfmMediaAuditIssue::query()
                ->where('psfm_media_audit_run_id', $run->id)
                ->where('issue_type', $issueType)
                ->where('existing_asset_to_reuse', $assetPath)
                ->first();

            $this->assertNotNull($issue, "{$issueType} issue was not recorded for {$assetPath}.");
            $this->assertTrue($issue->approval_required);
            $this->assertSame('Needs Approval', $issue->status);
            $this->assertStringContainsString('automatic', strtolower((string) $issue->recommended_fix));
        }

        $this->assertFileExists($hiddenUseful);
        $this->assertFileExists($orphan);
        $this->assertFileExists($unused);
    }

    public function test_admin_upload_reuses_exact_same_directory_asset_after_inventory(): void
    {
        $directory = base_path('media/service');
        File::ensureDirectoryExists($directory);

        $existing = $directory . DIRECTORY_SEPARATOR . 'qa-media-speed-health-existing.jpg';
        File::put($existing, str_repeat('psfm-duplicate-upload-test', 12000));
        $this->createdFiles = [$existing];

        app(MediaSpeedHealthScanner::class)->run('test-upload-reuse');

        $tmp = tempnam(sys_get_temp_dir(), 'psfm-media-upload');
        File::put($tmp, File::get($existing));
        $this->createdFiles[] = $tmp;

        $upload = new UploadedFile($tmp, 'fresh-upload.jpg', 'image/jpeg', null, true);
        $stored = AdminImageUpload::store($upload, 'media/service', 'fresh-upload');

        $this->assertSame('qa-media-speed-health-existing.jpg', $stored);
    }

    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => 2401,
            'type' => 'limited',
            'permissions' => $permissions,
            'name' => 'QA Media Admin',
            'email' => 'qa-media-admin-' . Str::random(8) . '@psfm.test',
        ]);
    }

    private function duplicateIssue(): PsfmMediaAuditIssue
    {
        $run = PsfmMediaAuditRun::create([
            'scan_type' => 'qa-permission-test',
            'status' => 'completed',
            'issues_found' => 1,
            'duplicates_found' => 1,
            'summary' => [
                'duplicate_files_found' => 1,
                'duplicate_files_pending_approval' => 1,
            ],
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        return PsfmMediaAuditIssue::create([
            'psfm_media_audit_run_id' => $run->id,
            'issue_type' => 'Duplicate File',
            'affected_section' => 'QA TEST - DO NOT PUBLISH Media Health',
            'current_problem' => 'Duplicate media issue for permission rendering test.',
            'business_impact' => 'Keeps admin review controls permission-scoped.',
            'seo_impact' => 'No public SEO change.',
            'recommended_fix' => 'Review duplicate cleanup with approval.',
            'duplicate_risk' => 'High',
            'approval_required' => true,
            'priority' => 'High',
            'recheck_status' => 'Needs Approval',
            'status' => 'New',
        ]);
    }
}
