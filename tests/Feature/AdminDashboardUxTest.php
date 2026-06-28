<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Logo;
use App\Models\PsfmVendor;
use App\Support\AdminBrandAssets;
use App\Support\AdminModuleRegistry;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminDashboardUxTest extends TestCase
{
    private function admin(): Admin
    {
        return new Admin([
            'id' => 2002,
            'type' => 'admin',
            'permissions' => ['*'],
        ]);
    }

    public function test_dashboard_renders_premium_command_center_for_admin(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Home_Index'))
            ->assertOk()
            ->assertSee('PSFM Admin Command Center')
            ->assertSee('Premium operations dashboard')
            ->assertSee('AI Automation Center')
            ->assertSee('Multi-Site Control')
            ->assertSee('PSFM Operations')
            ->assertSee('PSFM AI Assistant')
            ->assertSee('dropdownAiAssistantMobile')
            ->assertSee('Review-first command menu')
            ->assertSee('Review-first automation')
            ->assertSee('Management AI Operations KPI Dashboard')
            ->assertSee('AI Readiness')
            ->assertSee('Action Queue')
            ->assertSee('Connector Readiness')
            ->assertSee('QA Health')
            ->assertSee('Button Route Scan')
            ->assertSee('SEO Duplicate Check')
            ->assertSee('CRM Workflow Status')
            ->assertSee('KPI guidance is review-only')
            ->assertSee('Executive Reporting Center')
            ->assertSee('Multi-Site Executive Snapshot')
            ->assertSee('Smart Connector Roadmap');
    }

    public function test_representative_admin_sections_render_with_shared_shell(): void
    {
        $routes = [
            'backend_Home_Index',
            'backend_Automation_Center_Index',
            'backend_Website_Health_Agent_Index',
            'backend_Leads_Index',
            'backend_Contact_Index',
            'backend_Seo_Automation_Index',
            'backend_Multi_Site_Index',
            'backend_Service_Booking_Index',
            'backend_Job_Apply_Index',
            'backend_Vendor_Registrations_Index',
            'backend_Email_Failures_Index',
        ];

        foreach ($routes as $route) {
            $this
                ->actingAs($this->admin(), 'admin')
                ->get(route($route))
                ->assertOk()
                ->assertSee('psfm-admin-shell')
                ->assertSee('PSFM Operations')
                ->assertSee('PSFM AI Assistant')
                ->assertSee('Open the right review screen for sales, SEO, operations, HR, and site health');
        }
    }

    public function test_email_failures_screen_shows_crm_lead_sales_only_mail_test(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Email_Failures_Index'))
            ->assertOk()
            ->assertSee('Mail Delivery Intelligence')
            ->assertSee('Smart Mail Operations')
            ->assertSee('Test CRM Lead')
            ->assertSee('sales@premium-sa.com');
    }

    public function test_remaining_operations_sections_show_smart_guidance(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Service_Booking_Index'))
            ->assertOk()
            ->assertSee('Operations Intelligence')
            ->assertSee('Smart Booking Actions');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Vendor_Registrations_Index'))
            ->assertOk()
            ->assertSee('Supplier Review Intelligence')
            ->assertSee('Smart Supplier Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Job_Apply_Index'))
            ->assertOk()
            ->assertSee('HR Screening Intelligence')
            ->assertSee('Smart HR Options');
    }

    public function test_contact_screen_shows_smart_triage_guidance(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Contact_Index'))
            ->assertOk()
            ->assertSee('Contact Triage Intelligence')
            ->assertSee('Smart Contact Actions');
    }

    public function test_content_sections_show_smart_governance_guidance(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Blogs_Index'))
            ->assertOk()
            ->assertSee('Blog Content Intelligence')
            ->assertSee('Smart Blog Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Services_Index'))
            ->assertOk()
            ->assertSee('Service Catalog Intelligence')
            ->assertSee('Smart Service Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Faq_Index'))
            ->assertOk()
            ->assertSee('FAQ Content Intelligence')
            ->assertSee('Smart FAQ Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Career_Index'))
            ->assertOk()
            ->assertSee('Career Opening Intelligence')
            ->assertSee('Smart Career Options');
    }

    public function test_trust_sections_show_smart_proof_guidance(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Client_Index'))
            ->assertOk()
            ->assertSee('Client Trust Intelligence')
            ->assertSee('Smart Client Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Project_Index'))
            ->assertOk()
            ->assertSee('Project Proof Intelligence')
            ->assertSee('Smart Project Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Teams_Index'))
            ->assertOk()
            ->assertSee('Team Trust Intelligence')
            ->assertSee('Smart Team Options');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Review_Index'))
            ->assertOk()
            ->assertSee('Review Trust Intelligence')
            ->assertSee('Smart Review Options');
    }

    public function test_cms_visual_sections_show_smart_governance_guidance(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Page_Sections_Index'))
            ->assertOk()
            ->assertSee('CMS Section Intelligence')
            ->assertSee('Smart CMS Options')
            ->assertSee('Editable Coverage Matrix')
            ->assertSee('Service Detail')
            ->assertSee('Needs admin coverage')
            ->assertSee('Dedicated CRUD modules remain the source of truth');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Banners_Index'))
            ->assertOk()
            ->assertSee('Banner Asset Intelligence')
            ->assertSee('Smart Banner Options');
    }

    public function test_backend_blade_route_references_resolve_to_registered_routes(): void
    {
        $viewRoot = resource_path('views/backend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $missing = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            preg_match_all("/(?<!->)route\\('([^']+)'/", $content, $matches);

            foreach ($matches[1] ?? [] as $routeName) {
                if (!Route::has($routeName)) {
                    $missing[] = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname()) . ' => ' . $routeName;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)), 'Backend Blade files reference missing route names.');
    }

    public function test_admin_menu_registry_routes_resolve_to_registered_routes(): void
    {
        $missing = [];

        foreach (AdminModuleRegistry::menuGroups() as $groupName => $items) {
            foreach ($items as $item) {
                if (!Route::has($item['route'])) {
                    $missing[] = "{$groupName} => {$item['label']} => {$item['route']}";
                }
            }
        }

        $this->assertSame([], $missing, 'Admin menu registry references missing route names.');
    }

    public function test_backend_form_cancel_buttons_do_not_point_to_hash_links(): void
    {
        $viewRoot = resource_path('views/backend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $brokenCancelButtons = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            if (preg_match_all('/<a\\s+href=["\\\']#["\\\'][^>]*>\\s*Cancel\\s*<\\/a>/i', $content, $matches)) {
                foreach ($matches[0] as $match) {
                    $brokenCancelButtons[] = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname()) . ' => ' . $match;
                }
            }
        }

        $this->assertSame([], $brokenCancelButtons, 'Backend form Cancel buttons must link back to a real admin route.');
    }

    public function test_admin_brand_assets_fall_back_when_media_records_or_files_are_missing(): void
    {
        $logo = new Logo([
            'favicon' => 'missing-favicon.ico',
            'frontlogo' => 'missing-front-logo.png',
            'backlogo' => 'missing-back-logo.png',
        ]);

        $admin = new Admin(['avatar' => 'missing-avatar.png']);

        $this->assertStringEndsWith('/media/logo/favicone.png', AdminBrandAssets::faviconUrl($logo));
        $this->assertStringEndsWith('/media/logo/frontlogo-optimized.png', AdminBrandAssets::frontLogoUrl($logo));
        $this->assertStringEndsWith('/media/logo/backlogo.png', AdminBrandAssets::backLogoUrl($logo));
        $this->assertStringContainsString('/media/admin/admin-premium-sa.com.jpg', AdminBrandAssets::adminAvatarUrl($admin));
    }

    public function test_admin_brand_assets_skip_legacy_animated_front_logo_for_active_display(): void
    {
        $logo = new Logo([
            'frontlogo' => '20250921215505-frontlogo-premium-sa.com.gif',
        ]);

        $this->assertStringEndsWith('/media/logo/frontlogo-optimized.png', AdminBrandAssets::frontLogoUrl($logo));
    }

    public function test_page_section_create_form_includes_service_detail_coverage_key(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Page_Sections_Create'))
            ->assertOk()
            ->assertSee('Service Detail Pages')
            ->assertSee('Global / Shared CTA')
            ->assertSee('Structured Section Items');
    }

    public function test_erp_fixed_option_filters_render_as_dropdowns(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Erp_Employees_Index', ['contract_status' => 'active']))
            ->assertOk()
            ->assertSee('name="contract_status"', false)
            ->assertSee('<option value="">All Contract Status</option>', false)
            ->assertSee('<option value="active" selected>Active</option>', false)
            ->assertSee('admin-erp-quick-filter-chip active', false)
            ->assertSee('contract_status=renewal_due', false)
            ->assertSee('Search ERP records')
            ->assertSee('Reset ERP filters')
            ->assertSee('Contract Status: Active');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Erp_Documents_Index', ['owner_type' => 'vendor']))
            ->assertOk()
            ->assertSee('name="owner_type"', false)
            ->assertSee('<option value="">All Owner Type</option>', false)
            ->assertSee('<option value="vendor" selected>Vendor</option>', false)
            ->assertSee('owner_type=employee', false)
            ->assertSee('Owner Type: Vendor');
    }

    public function test_erp_module_export_uses_current_filters_without_changing_records(): void
    {
        PsfmVendor::where('company_name', 'like', 'QA TEST - DO NOT PUBLISH ERP Export%')->delete();

        try {
            $included = PsfmVendor::create([
                'vendor_code' => 'PV-QA-EXPORT-1',
                'company_name' => 'QA TEST - DO NOT PUBLISH ERP Export Included',
                'category' => 'Cleaning',
                'verification_status' => 'approved',
                'status' => 'active',
            ]);
            PsfmVendor::create([
                'vendor_code' => 'PV-QA-EXPORT-2',
                'company_name' => 'QA TEST - DO NOT PUBLISH ERP Export Excluded',
                'category' => 'Manpower',
                'verification_status' => 'pending',
                'status' => 'active',
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Erp_Vendors_Index', ['verification_status' => 'approved']))
                ->assertOk()
                ->assertSee('Export CSV')
                ->assertSee('verification_status=approved', false);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Erp_Vendors_Export', ['search' => 'QA TEST - DO NOT PUBLISH ERP Export', 'verification_status' => 'approved']))
                ->assertOk()
                ->assertHeader('content-type', 'text/csv; charset=UTF-8');

            $csv = $response->streamedContent();

            $this->assertStringContainsString('Vendor Code', $csv);
            $this->assertStringContainsString($included->company_name, $csv);
            $this->assertStringNotContainsString('QA TEST - DO NOT PUBLISH ERP Export Excluded', $csv);
            $this->assertSame(2, PsfmVendor::where('company_name', 'like', 'QA TEST - DO NOT PUBLISH ERP Export%')->count());
        } finally {
            PsfmVendor::where('company_name', 'like', 'QA TEST - DO NOT PUBLISH ERP Export%')->delete();
        }
    }
}
