<?php

namespace Tests\Unit;

use App\Support\AdminPermissions;
use App\Support\AdminModuleRegistry;
use PHPUnit\Framework\TestCase;

class AdminRolePresetTest extends TestCase
{
    public function test_business_role_presets_are_available(): void
    {
        $presets = AdminPermissions::presets();

        $this->assertArrayHasKey('super_admin', $presets);
        $this->assertArrayHasKey('sales', $presets);
        $this->assertArrayHasKey('operations', $presets);
        $this->assertArrayHasKey('hr', $presets);
    }

    public function test_sales_role_can_manage_crm_leads_and_view_sales_surfaces(): void
    {
        $permissions = AdminPermissions::presetPermissions('sales');

        $this->assertContains('leads.manage', $permissions);
        $this->assertContains('contacts.view', $permissions);
        $this->assertContains('campaign_studio.manage', $permissions);
        $this->assertContains('service_bookings.view', $permissions);
        $this->assertContains('vendor_registrations.view', $permissions);
        $this->assertContains('reports.view', $permissions);
    }

    public function test_operations_and_hr_roles_stay_in_their_operational_boundaries(): void
    {
        $operations = AdminPermissions::presetPermissions('operations');
        $hr = AdminPermissions::presetPermissions('hr');

        $this->assertContains('leads.manage', $operations);
        $this->assertContains('service_bookings.manage', $operations);
        $this->assertNotContains('admins.manage', $operations);

        $this->assertContains('job_applications.manage', $hr);
        $this->assertContains('career_openings.manage', $hr);
        $this->assertNotContains('leads.manage', $hr);
    }

    public function test_legacy_content_permission_expands_to_page_level_permissions(): void
    {
        $permissions = AdminPermissions::expandLegacyPermissions(['content.manage']);

        $this->assertContains('services.manage', $permissions);
        $this->assertContains('blogs.manage', $permissions);
        $this->assertContains('blogs.publish', $permissions);
        $this->assertContains('clients.manage', $permissions);
    }

    public function test_route_permission_uses_granular_page_permissions(): void
    {
        $this->assertSame('services.view', AdminPermissions::routePermission('backend_Services_Index'));
        $this->assertSame('services.manage', AdminPermissions::routePermission('backend_Services_Update'));
        $this->assertSame('blogs.publish', AdminPermissions::routePermission('backend_Blogs_Status'));
        $this->assertSame('seo_automation.generate', AdminPermissions::routePermission('backend_Seo_Automation_Generate_Now'));
        $this->assertSame('seo_automation.generate', AdminPermissions::routePermission('backend_Seo_Automation_Generate_Faqs'));
        $this->assertSame('website_health_agent.view', AdminPermissions::routePermission('backend_Website_Health_Agent_Index'));
        $this->assertSame('website_health_agent.manage', AdminPermissions::routePermission('backend_Website_Health_Agent_Run'));
        $this->assertSame('digital_growth_intelligence.view', AdminPermissions::routePermission('backend_Digital_Growth_Intelligence_Index'));
        $this->assertSame('digital_growth_intelligence.run', AdminPermissions::routePermission('backend_Digital_Growth_Intelligence_Run'));
        $this->assertSame('automation_center.view', AdminPermissions::routePermission('backend_Automation_Center_Index'));
        $this->assertSame('erp_vendors.view', AdminPermissions::routePermission('backend_Erp_Vendors_Export'));
        $this->assertSame('erp_employees.view', AdminPermissions::routePermission('backend_Erp_Employees_Export'));
        $this->assertSame('erp_projects.view', AdminPermissions::routePermission('backend_Erp_Projects_Index'));
        $this->assertSame('portal_requests.view', AdminPermissions::routePermission('backend_Portal_Requests_Index'));
        $this->assertSame('portal_requests.manage', AdminPermissions::routePermission('backend_Portal_Requests_Update'));
        $this->assertSame('multi_site.view', AdminPermissions::routePermission('backend_Multi_Site_Index'));
        $this->assertSame('multi_site.view', AdminPermissions::routePermission('backend_Multi_Site_Show'));
        $this->assertSame('multi_site.health_check', AdminPermissions::routePermission('backend_Multi_Site_Check'));
        $this->assertSame('multi_site.manage', AdminPermissions::routePermission('backend_Multi_Site_Update'));
        $this->assertSame('appearance.view', AdminPermissions::routePermission('backend_Settings_Logo'));
        $this->assertSame('sitemap.view', AdminPermissions::routePermission('admin_Settings_Sitemap'));
        $this->assertSame('cache.view', AdminPermissions::routePermission('admin_Settings_Cache'));
        $this->assertSame('visitors.view', AdminPermissions::routePermission('backend_Website_Visitor'));
        $this->assertSame('cache.manage', AdminPermissions::routePermission('admin_Settings_ConfigClear'));
    }

    public function test_menu_registry_contains_automation_center_and_page_level_permissions(): void
    {
        $menuGroups = AdminModuleRegistry::menuGroups();
        $permissions = AdminModuleRegistry::permissionGroups();

        $adminPanelLabels = array_column($menuGroups['Admin panel'], 'label');

        $this->assertContains('Automation Center', $adminPanelLabels);
        $this->assertContains('Website Health Agent', $adminPanelLabels);
        $this->assertContains('Multi-Site Control', $adminPanelLabels);
        $this->assertContains('Portal Approvals', $adminPanelLabels);
        $this->assertArrayHasKey('multi_site.view', $permissions['Core Dashboard']);
        $this->assertArrayHasKey('portal_requests.manage', $permissions['Sales & Inquiries']);
        $this->assertArrayHasKey('erp_projects.view', $permissions['ERP Client & Vendor Operations']);
        $this->assertArrayHasKey('services.manage', $permissions['Website Content']);
        $this->assertArrayHasKey('seo_automation.generate', $permissions['SEO & Automation']);
        $this->assertArrayHasKey('website_health_agent.manage', $permissions['SEO & Automation']);
        $this->assertArrayHasKey('digital_growth_intelligence.run', $permissions['SEO & Automation']);
        $this->assertArrayHasKey('email_failures.manage', $permissions['Administration & System']);
    }
}
