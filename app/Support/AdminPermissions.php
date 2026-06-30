<?php

namespace App\Support;

use App\Models\Admin;

class AdminPermissions
{
    public const ALL = '*';

    public static function groups(): array
    {
        return AdminModuleRegistry::permissionGroups();
    }

    public static function allKeys(): array
    {
        return collect(self::groups())
            ->flatMap(fn ($items) => array_keys($items))
            ->merge(array_keys(AdminModuleRegistry::legacyPermissionMap()))
            ->unique()
            ->values()
            ->all();
    }

    public static function menuGroups(): array
    {
        return AdminModuleRegistry::menuGroups();
    }

    public static function expandLegacyPermissions(array $permissions): array
    {
        $expanded = $permissions;

        foreach (AdminModuleRegistry::legacyPermissionMap() as $legacy => $mappedPermissions) {
            if (in_array($legacy, $permissions, true)) {
                $expanded = array_merge($expanded, $mappedPermissions);
            }
        }

        return array_values(array_unique($expanded));
    }

    public static function presets(): array
    {
        return [
            'super_admin' => [
                'label' => 'Super Admin',
                'description' => 'Complete PSFM operations, CRM, content, settings, and user access.',
                'permissions' => [self::ALL],
            ],
            'erp_admin' => [
                'label' => 'Admin',
                'description' => 'Manage ERP operations across workforce, vendors, clients, payroll, attendance, documents, and alerts.',
                'permissions' => [
                    'dashboard.view',
                    'erp_dashboard.view',
                    'erp_dashboard.manage',
                    'erp_employees.manage',
                    'erp_vendors.manage',
                    'erp_clients.manage',
                    'erp_payroll.manage',
                    'erp_attendance.manage',
                    'erp_documents.manage',
                    'erp_notifications.manage',
                    'erp_projects.view',
                    'portal_requests.manage',
                    'reports.view',
                ],
            ],
            'sales' => [
                'label' => 'Sales',
                'description' => 'Manage CRM leads, contacts, service enquiries, vendor enquiries, exports, and sales follow-ups.',
                'permissions' => [
                    'leads.view',
                    'leads.manage',
                    'leads.export',
                    'ai_agents_hub.view',
                    'ai_agents_hub.run',
                    'multi_site.view',
                    'contacts.view',
                    'contacts.manage',
                    'campaign_studio.view',
                    'campaign_studio.manage',
                    'service_bookings.view',
                    'service_bookings.manage',
                    'vendor_registrations.view',
                    'portal_requests.view',
                    'reports.view',
                ],
            ],
            'operations' => [
                'label' => 'Operations',
                'description' => 'Manage operational lead follow-ups, service bookings, assignments, and timeline review.',
                'permissions' => [
                    'leads.view',
                    'leads.manage',
                    'ai_agents_hub.view',
                    'ai_agents_hub.run',
                    'multi_site.view',
                    'contacts.view',
                    'service_bookings.view',
                    'service_bookings.manage',
                    'portal_requests.manage',
                    'reports.view',
                ],
            ],
            'hr' => [
                'label' => 'HR',
                'description' => 'Manage career openings, applications, employee records, attendance, payroll visibility, and document compliance.',
                'permissions' => [
                    'job_applications.view',
                    'job_applications.manage',
                    'career_openings.view',
                    'career_openings.manage',
                    'erp_dashboard.view',
                    'erp_employees.manage',
                    'erp_attendance.manage',
                    'erp_payroll.view',
                    'erp_documents.manage',
                    'erp_notifications.view',
                    'portal_requests.manage',
                ],
            ],
            'employee' => [
                'label' => 'Employee',
                'description' => 'View employee-facing ERP records, attendance, documents, payroll status, and alerts.',
                'permissions' => [
                    'dashboard.view',
                    'erp_dashboard.view',
                    'erp_employees.view',
                    'erp_attendance.view',
                    'erp_payroll.view',
                    'erp_documents.view',
                    'erp_notifications.view',
                ],
            ],
            'vendor' => [
                'label' => 'Vendor',
                'description' => 'View vendor verification, document status, performance signals, and vendor alerts.',
                'permissions' => [
                    'dashboard.view',
                    'erp_dashboard.view',
                    'erp_vendors.view',
                    'erp_documents.view',
                    'erp_notifications.view',
                ],
            ],
            'client' => [
                'label' => 'Client',
                'description' => 'View client contract status, open service requests, work orders, and client alerts.',
                'permissions' => [
                    'dashboard.view',
                    'erp_dashboard.view',
                    'erp_clients.view',
                    'erp_projects.view',
                    'erp_notifications.view',
                ],
            ],
            'full_admin' => [
                'label' => 'Full Admin',
                'description' => 'Complete dashboard access.',
                'permissions' => [self::ALL],
            ],
            'lead_hr_view_only' => [
                'label' => 'Lead & HR View Only',
                'description' => 'View contacts and career applications only.',
                'permissions' => [
                    'leads.view',
                    'ai_agents_hub.view',
                    'ai_agents_hub.run',
                    'contacts.view',
                    'job_applications.view',
                ],
            ],
            'hr_manager' => [
                'label' => 'HR Manager',
                'description' => 'Manage career openings and applications.',
                'permissions' => [
                    'job_applications.view',
                    'job_applications.manage',
                    'career_openings.view',
                    'career_openings.manage',
                ],
            ],
            'sales_viewer' => [
                'label' => 'Sales Viewer',
                'description' => 'View client inquiries, bookings, and vendors.',
                'permissions' => [
                    'leads.view',
                    'contacts.view',
                    'service_bookings.view',
                    'vendor_registrations.view',
                ],
            ],
            'content_editor' => [
                'label' => 'Content Editor',
                'description' => 'Manage services, blogs, projects, teams, clients, reviews, and pages.',
                'permissions' => [
                    'services.manage',
                    'teams.manage',
                    'clients.manage',
                    'projects.manage',
                    'banners.manage',
                    'page_sections.manage',
                    'blogs.manage',
                    'blogs.publish',
                    'reviews.manage',
                    'faqs.manage',
                    'about.manage',
                    'policies.manage',
                ],
            ],
            'settings_manager' => [
                'label' => 'Settings Manager',
                'description' => 'Manage website settings, SEO, sitemap, cache, and admin users.',
                'permissions' => [
                    'website_info.manage',
                    'appearance.manage',
                    'seo.manage',
                    'automation_center.manage',
                    'ai_agents_hub.view',
                    'ai_agents_hub.run',
                    'ai_agents_hub.connect',
                    'ai_agents_hub.manage',
                    'website_health_agent.manage',
                    'digital_growth_intelligence.manage',
                    'digital_growth_intelligence.run',
                    'digital_growth_intelligence.export',
                    'copyright_monitor.manage',
                    'qa_hub.view',
                    'qa_hub.manage',
                    'qa_hub.export',
                    'qa_hub.sync',
                    'seo_automation.manage',
                    'seo_automation.generate',
                    'multi_site.manage',
                    'multi_site.health_check',
                    'media_speed.export',
                    'media_speed.manage',
                    'media_speed.scan',
                    'media_speed.optimize',
                    'media_speed.cleanup',
                    'cache.manage',
                    'sitemap.manage',
                    'admins.view',
                    'admins.manage',
                    'reports.view',
                ],
            ],
            'custom' => [
                'label' => 'Custom Access',
                'description' => 'Use the selected permissions below.',
                'permissions' => [],
            ],
        ];
    }

    public static function presetPermissions(?string $preset): array
    {
        return self::presets()[$preset]['permissions'] ?? [];
    }

    public static function presetLabel(?string $preset): string
    {
        return self::presets()[$preset]['label'] ?? 'Custom Access';
    }

    public static function normalize(?array $permissions): array
    {
        $permissions = array_values(array_filter($permissions ?? [], 'is_string'));

        if (in_array(self::ALL, $permissions, true)) {
            return [self::ALL];
        }

        return array_values(array_intersect(self::expandLegacyPermissions($permissions), self::allKeys()));
    }

    public static function isFullAdmin(?Admin $admin): bool
    {
        if (!$admin) {
            return false;
        }

        $permissions = $admin->permissions;

        if (empty($permissions) && in_array($admin->type, ['admin', 'editor'], true)) {
            return true;
        }

        return in_array(self::ALL, (array) $permissions, true);
    }

    public static function can(?Admin $admin, ?string $permission): bool
    {
        if (!$admin) {
            return false;
        }

        if ($permission === null || $permission === 'dashboard.view' || self::isFullAdmin($admin)) {
            return true;
        }

        $permissions = self::expandLegacyPermissions((array) $admin->permissions);

        if (in_array($permission, $permissions, true)) {
            return true;
        }

        if (str_ends_with($permission, '.view')) {
            $managePermission = str_replace('.view', '.manage', $permission);
            return in_array($managePermission, $permissions, true);
        }

        foreach (['.export', '.publish', '.generate', '.settings', '.delete'] as $actionSuffix) {
            if (str_ends_with($permission, $actionSuffix)) {
                $managePermission = preg_replace('/\.[^.]+$/', '.manage', $permission);

                return is_string($managePermission) && in_array($managePermission, $permissions, true);
            }
        }

        return false;
    }

    public static function canAny(?Admin $admin, array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (self::can($admin, $permission)) {
                return true;
            }
        }

        return false;
    }

    public static function routePermission(?string $routeName): ?string
    {
        if (!$routeName || $routeName === 'backend_Home_Index' || str_starts_with($routeName, 'backend_Auth_Admins_')) {
            return 'dashboard.view';
        }

        if ($routeName === 'backend_WhatsApp_Agent_Index') {
            return 'leads.view';
        }

        foreach (AdminModuleRegistry::routeMap() as $prefix => $permissionBase) {
            if ($routeName === $prefix || str_starts_with($routeName, $prefix)) {
                if (str_ends_with($routeName, 'Export')) {
                    if (str_starts_with($permissionBase, 'erp_')) {
                        return "{$permissionBase}.view";
                    }

                    return "{$permissionBase}.export";
                }

                if ($permissionBase === 'seo_automation' && self::matchesAnySuffix($routeName, ['Generate_Now', 'Generate_Faqs', 'Programmatic_Drafts', 'English_Check', 'English_Optimize', 'Arabic_Check', 'Auto_Optimize', 'Rebuild_Sitemap', 'Clear_Cache'])) {
                    return 'seo_automation.generate';
                }

                if ($permissionBase === 'seo_automation' && self::matchesAnySuffix($routeName, ['Enable_Daily_Drafts', 'Daily_Draft_Cron_Proof_Check'])) {
                    return 'seo_automation.manage';
                }

                if ($permissionBase === 'blogs' && self::matchesAnySuffix($routeName, ['Status', 'Publish_Now'])) {
                    return 'blogs.publish';
                }

                if ($permissionBase === 'multi_site' && str_ends_with($routeName, 'Check')) {
                    return 'multi_site.health_check';
                }

                if ($permissionBase === 'digital_growth_intelligence' && str_ends_with($routeName, 'Run')) {
                    return 'digital_growth_intelligence.run';
                }

                if ($permissionBase === 'ai_agents_hub' && str_ends_with($routeName, 'Draft')) {
                    return 'ai_agents_hub.run';
                }

                if ($permissionBase === 'ai_agents_hub' && str_contains($routeName, 'Connection')) {
                    return 'ai_agents_hub.connect';
                }

                if ($permissionBase === 'media_speed' && self::matchesAnySuffix($routeName, ['Speed_Scan', 'Missing_Scan', 'Duplicates'])) {
                    return 'media_speed.scan';
                }

                if ($permissionBase === 'media_speed' && str_ends_with($routeName, 'Optimize')) {
                    return 'media_speed.optimize';
                }

                if ($permissionBase === 'media_speed' && self::matchesAnySuffix($routeName, ['Approve_Cleanup', 'Reject_Cleanup'])) {
                    return 'media_speed.cleanup';
                }

                if ($permissionBase === 'qa_hub' && str_ends_with($routeName, 'Notion_Sync')) {
                    return 'qa_hub.sync';
                }

                return self::isReadRoute($routeName) ? "{$permissionBase}.view" : "{$permissionBase}.manage";
            }
        }

        return 'website_settings.manage';
    }

    protected static function matchesAny(string $routeName, array $prefixes): bool
    {
        foreach ($prefixes as $prefix) {
            if (str_starts_with($routeName, $prefix)) {
                return true;
            }
        }

        return false;
    }

    protected static function isReadRoute(string $routeName): bool
    {
        if (in_array($routeName, [
            'backend_Settings_Logo',
            'admin_Settings_Sitemap',
            'admin_Settings_Cache',
            'backend_Website_Visitor',
            'backend_Erp_Dashboard',
            'backend_Copyright_Monitor_List',
        ], true)) {
            return true;
        }

        foreach (['Index', 'Active', 'Pending', 'Drafts', 'Search', 'View', 'Show', 'Queue', 'Download'] as $suffix) {
            if (str_ends_with($routeName, $suffix)) {
                return true;
            }
        }

        return false;
    }

    protected static function matchesAnySuffix(string $routeName, array $suffixes): bool
    {
        foreach ($suffixes as $suffix) {
            if (str_ends_with($routeName, $suffix)) {
                return true;
            }
        }

        return false;
    }
}
