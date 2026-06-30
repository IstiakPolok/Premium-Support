<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Support\AdminPermissions;
use Tests\TestCase;

class CopyrightMonitorActivationTest extends TestCase
{
    private function admin(array $permissions = ['*']): Admin
    {
        return new Admin([
            'id' => 2201,
            'type' => 'custom',
            'permissions' => $permissions,
        ]);
    }

    public function test_admin_page_shows_backend_configuration_status_without_exposing_keys(): void
    {
        config([
            'psfm_ai.api_key' => 'sk-test-secret-openai',
            'copyright_monitor.search_provider' => 'google',
            'copyright_monitor.search_api_key' => null,
            'copyright_monitor.search_keys.google' => 'google-secret-key',
            'copyright_monitor.google_cse_id' => 'google-cse-secret',
            'copyright_monitor.source_url' => 'https://www.premium-sa.com',
            'copyright_monitor.source_urls' => ['https://www.premium-sa.com', 'https://premium-sa.com'],
            'copyright_monitor.admin_email' => 'alerts@premium-sa.com',
        ]);

        $this
            ->actingAs($this->admin(['copyright_monitor.view']), 'admin')
            ->get(route('backend_Copyright_Monitor_Index'))
            ->assertOk()
            ->assertSee('Configuration Readiness')
            ->assertSee('Server-side only')
            ->assertSee('OpenAI analysis')
            ->assertSee('Configured')
            ->assertSee('Search provider')
            ->assertSee('Google')
            ->assertSee('Provider key configured server-side')
            ->assertSee('2 configured')
            ->assertSee('https://www.premium-sa.com')
            ->assertSee('Admin alert email')
            ->assertSee('alerts@premium-sa.com')
            ->assertSee('operational similarity signals only, not formal determinations')
            ->assertDontSee('sk-test-secret-openai')
            ->assertDontSee('google-secret-key')
            ->assertDontSee('google-cse-secret');
    }

    public function test_admin_page_reports_missing_backend_configuration_safely(): void
    {
        config([
            'psfm_ai.api_key' => null,
            'copyright_monitor.search_provider' => 'google',
            'copyright_monitor.search_api_key' => null,
            'copyright_monitor.search_keys.google' => null,
            'copyright_monitor.google_cse_id' => null,
            'copyright_monitor.source_url' => 'https://www.premium-sa.com',
            'copyright_monitor.source_urls' => ['https://www.premium-sa.com'],
            'copyright_monitor.admin_email' => null,
        ]);

        $this
            ->actingAs($this->admin(['copyright_monitor.view']), 'admin')
            ->get(route('backend_Copyright_Monitor_Index'))
            ->assertOk()
            ->assertSee('Rules-based fallback')
            ->assertSee('Provider configuration needs attention')
            ->assertSee('Add COPYRIGHT_MONITOR_ADMIN_EMAIL.')
            ->assertDontSee('OPENAI_API_KEY=')
            ->assertDontSee('COPYRIGHT_MONITOR_GOOGLE_CSE_API_KEY=');
    }

    public function test_copyright_monitor_routes_keep_expected_permissions(): void
    {
        $this->assertSame('copyright_monitor.view', AdminPermissions::routePermission('backend_Copyright_Monitor_Index'));
        $this->assertSame('copyright_monitor.view', AdminPermissions::routePermission('backend_Copyright_Monitor_List'));
        $this->assertSame('copyright_monitor.manage', AdminPermissions::routePermission('backend_Copyright_Monitor_Run'));
        $this->assertSame('copyright_monitor.manage', AdminPermissions::routePermission('backend_Copyright_Monitor_Store'));
        $this->assertSame('copyright_monitor.manage', AdminPermissions::routePermission('backend_Copyright_Monitor_Status'));
    }
}
