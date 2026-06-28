<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ManagedSite;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ManagedSiteControlCenterTest extends TestCase
{
    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => 2101,
            'type' => 'limited',
            'permissions' => $permissions,
        ]);
    }

    public function test_multi_site_control_center_renders_for_authorized_admin(): void
    {
        $this
            ->actingAs($this->admin(['multi_site.view']), 'admin')
            ->get(route('backend_Multi_Site_Index'))
            ->assertOk()
            ->assertSee('Multi-Site Control Center')
            ->assertSee('Monitoring Summary')
            ->assertSee('Measurement Governance')
            ->assertSee('Recommended Next Actions')
            ->assertSee('PSFM Saudi Corporate')
            ->assertSee('PSFM Saudi On-Demand')
            ->assertSee('PSFM Bangladesh');
    }

    public function test_multi_site_control_center_blocks_admin_without_permission(): void
    {
        $this
            ->actingAs($this->admin(['leads.view']), 'admin')
            ->get(route('backend_Multi_Site_Index'))
            ->assertRedirect(route('backend_Home_Index'));
    }

    public function test_health_check_records_homepage_robots_sitemap_and_tracking_detection(): void
    {
        Http::fake([
            'https://www.premium-sa.com/' => Http::response('<html><head><link rel="canonical" href="https://www.premium-sa.com/"><script src="https://www.googletagmanager.com/gtag/js?id=G-RK6LWFZMD1"></script></head></html>', 200),
            'https://www.premium-sa.com/robots.txt' => Http::response("User-agent: *\nSitemap: https://www.premium-sa.com/sitemap.xml", 200),
            'https://www.premium-sa.com/sitemap.xml' => Http::response('<urlset><url><loc>https://www.premium-sa.com/</loc></url></urlset>', 200),
        ]);

        $site = ManagedSite::where('domain', 'premium-sa.com')->firstOrFail();

        $this
            ->actingAs($this->admin(['multi_site.view', 'multi_site.health_check']), 'admin')
            ->post(route('backend_Multi_Site_Check', $site))
            ->assertRedirect(route('backend_Multi_Site_Show', $site));

        $check = $site->checks()->latest('id')->first();

        $this->assertTrue($check->homepage_ok);
        $this->assertTrue($check->robots_ok);
        $this->assertTrue($check->sitemap_ok);
        $this->assertSame('G-RK6LWFZMD1', $check->detected_ga4_id);
        $this->assertSame('https://www.premium-sa.com/', $check->canonical_detected);
    }
}
