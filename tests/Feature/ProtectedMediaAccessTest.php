<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Support\AdminPermissions;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProtectedMediaAccessTest extends TestCase
{
    private array $testFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(base_path('media/contact'));
        File::ensureDirectoryExists(base_path('media/career-applications'));
        File::ensureDirectoryExists(base_path('media/job-applie'));

        $this->testFiles = [
            base_path('media/contact/qa-protected-contact.txt') => 'PSFM protected contact attachment',
            base_path('media/career-applications/qa-protected-career-new.txt') => 'PSFM protected new career attachment',
            base_path('media/job-applie/qa-protected-career-legacy.txt') => 'PSFM protected legacy career attachment',
        ];

        foreach ($this->testFiles as $path => $content) {
            File::put($path, $content);
        }
    }

    protected function tearDown(): void
    {
        File::delete(array_keys($this->testFiles));

        parent::tearDown();
    }

    public function test_protected_media_route_requires_admin_login(): void
    {
        $this
            ->get(route('backend_Protected_Media_View', [
                'category' => 'contact',
                'filename' => 'qa-protected-contact.txt',
            ]))
            ->assertRedirect(route('admin_Login'));
    }

    public function test_authorized_admin_can_view_protected_media_without_public_asset_url(): void
    {
        $admin = new Admin([
            'id' => 4401,
            'type' => 'limited',
            'permissions' => ['dashboard.view'],
        ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->get(route('backend_Protected_Media_View', [
                'category' => 'contact',
                'filename' => 'qa-protected-contact.txt',
            ]));

        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $this->assertStringContainsString('private', (string) $response->headers->get('Cache-Control'));
    }

    public function test_authorized_admin_can_view_new_and_legacy_career_application_files(): void
    {
        $admin = new Admin([
            'id' => 4404,
            'type' => 'limited',
            'permissions' => ['dashboard.view'],
        ]);

        foreach ([
            'qa-protected-career-new.txt',
            'qa-protected-career-legacy.txt',
        ] as $filename) {
            $this
                ->actingAs($admin, 'admin')
                ->get(route('backend_Protected_Media_View', [
                    'category' => 'job-application',
                    'filename' => $filename,
                ]))
                ->assertOk()
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }
    }

    public function test_protected_media_route_blocks_unknown_categories_and_traversal(): void
    {
        $admin = new Admin([
            'id' => 4402,
            'type' => 'limited',
            'permissions' => ['dashboard.view'],
        ]);

        $this
            ->actingAs($admin, 'admin')
            ->get('/admin/dashboard/protected-media/public/qa-protected-contact.txt')
            ->assertNotFound();

        $this
            ->actingAs($admin, 'admin')
            ->get('/admin/dashboard/protected-media/contact/..%2F.env')
            ->assertNotFound();
    }

    public function test_private_upload_folders_have_public_deny_rules(): void
    {
        foreach ([
            'media/contact/.htaccess',
            'media/career-applications/.htaccess',
            'media/job-applie/.htaccess',
            'media/vendor-registration/.htaccess',
        ] as $path) {
            $this->assertFileExists(base_path($path));
            $this->assertStringContainsString('Require all denied', (string) file_get_contents(base_path($path)));
        }
    }

    public function test_backend_private_upload_links_use_protected_route(): void
    {
        foreach ([
            'resources/views/backend/contact/view.blade.php',
            'resources/views/backend/contact/index.blade.php',
            'resources/views/backend/job-apply/booking-view.blade.php',
            'resources/views/backend/vendor-registrations/view.blade.php',
        ] as $path) {
            $content = (string) file_get_contents(base_path($path));

            $this->assertStringContainsString('backend_Protected_Media_View', $content, $path);
            $this->assertStringNotContainsString("asset('/media/contact", $content, $path);
            $this->assertStringNotContainsString("asset('media/job-applie", $content, $path);
            $this->assertStringNotContainsString("asset('/media/vendor-registration", $content, $path);
        }
    }

    public function test_protected_media_route_uses_dashboard_view_permission(): void
    {
        $this->assertSame('dashboard.view', AdminPermissions::routePermission('backend_Protected_Media_View'));
    }
}
