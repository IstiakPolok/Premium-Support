<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ApplyJob;
use App\Models\Bank;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Logo;
use App\Models\Project;
use App\Models\PsfmAttendanceRecord;
use App\Models\PsfmEmployee;
use App\Models\PsfmPayrollRun;
use App\Models\PsfmVendor;
use App\Models\Review;
use App\Models\Service;
use App\Models\Team;
use App\Models\User;
use App\Models\Visitor;
use App\Support\AdminBrandAssets;
use App\Support\AdminModuleRegistry;
use Illuminate\Support\Facades\Hash;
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
            ->assertSee('PSFM QA Hub')
            ->assertSee('Policy Pages')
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

    public function test_automation_center_readiness_tiles_keep_badges_scan_ready(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Business Tool Readiness')
            ->assertSee('admin-readiness-summary-badges')
            ->assertSee('admin-integration-heading')
            ->assertSee('admin-integration-title')
            ->assertSee('admin-safe-badge')
            ->assertSee('Not connected');

        $styles = (string) file_get_contents(resource_path('views/backend/layouts/css.blade.php'));

        $this->assertStringContainsString('grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));', $styles);
        $this->assertStringContainsString('.admin-readiness-summary-badges .badge', $styles);
        $this->assertStringContainsString('white-space: nowrap;', $styles);
        $this->assertStringContainsString('.admin-integration-heading', $styles);
        $this->assertStringContainsString('.admin-integration-title', $styles);
    }

    public function test_backend_top_bar_uses_real_controls_for_shared_toggles(): void
    {
        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Home_Index'))
            ->assertOk()
            ->assertSee('<button id="nav-toggle"', false)
            ->assertSee('id="dropdownUser"', false)
            ->assertSee('form-check form-switch theme-switch', false)
            ->assertSee('Toggle admin navigation')
            ->assertSee('Toggle admin theme')
            ->assertSee('Sign Out');

        $content = (string) file_get_contents(resource_path('views/backend/layouts/top-bar.blade.php'));

        $this->assertStringNotContainsString('href="#"', $content);
        $this->assertStringContainsString('<button id="nav-toggle"', $content);
        $this->assertStringContainsString('type="button" id="dropdownUser"', $content);
        $this->assertStringContainsString('role="group"', $content);
        $this->assertStringContainsString("route('admin_Logout')", $content);
    }

    public function test_backend_blank_target_links_use_safe_rel_attributes(): void
    {
        $viewRoot = resource_path('views/backend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $unsafe = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $content = str_replace('->', '__object_operator__', (string) file_get_contents($file->getPathname()));

            preg_match_all('/<a\b(?=[^>]*target="_blank")[^>]*>/is', $content, $matches);

            foreach ($matches[0] ?? [] as $anchor) {
                if (!preg_match('/\brel="([^"]*)"/i', $anchor, $relMatch)) {
                    $unsafe[] = $relativePath . ' => ' . $anchor;
                    continue;
                }

                $tokens = preg_split('/\s+/', strtolower(trim($relMatch[1])));

                if (!in_array('noopener', $tokens, true) || !in_array('noreferrer', $tokens, true)) {
                    $unsafe[] = $relativePath . ' => ' . $anchor;
                }
            }
        }

        $this->assertSame([], $unsafe, 'Backend links opening a new tab must include noopener noreferrer.');
    }

    public function test_admin_shell_width_uses_remaining_viewport_beside_sidebar(): void
    {
        $content = (string) file_get_contents(resource_path('views/backend/layouts/css.blade.php'));

        $this->assertStringContainsString('.psfm-admin-shell #page-content', $content);
        $this->assertStringContainsString('width: calc(100vw - 15.625rem) !important;', $content);
        $this->assertStringContainsString('min-width: 0 !important;', $content);
    }

    public function test_shared_auth_and_admin_layouts_use_psfm_author_metadata(): void
    {
        $layoutFiles = [
            resource_path('views/auth/layouts/master.blade.php'),
            resource_path('views/backend/auth/layouts/master.blade.php'),
            resource_path('views/backend/layouts/master.blade.php'),
        ];

        foreach ($layoutFiles as $layoutFile) {
            $content = (string) file_get_contents($layoutFile);

            $this->assertStringContainsString(
                '<meta name="author" content="Premium Support Facility Management Company Ltd">',
                $content,
                $layoutFile
            );
            $this->assertStringNotContainsString('Codescandy', $content, $layoutFile);
        }
    }

    public function test_admin_register_template_keeps_disabled_registration_with_live_policy_links(): void
    {
        $this->get('/admin/register')->assertNotFound();

        $content = (string) file_get_contents(resource_path('views/backend/auth/register.blade.php'));

        $this->assertStringContainsString('Admin self-registration is disabled for PSFM security.', $content);
        $this->assertStringContainsString("route('frontend_Terms_Conditions_Index')", $content);
        $this->assertStringContainsString("route('frontend_PrivacyPolicy_Index')", $content);
        $this->assertStringContainsString('Social sign-up is not enabled for PSFM admin access.', $content);
        $this->assertStringContainsString('aria-label="Admin self-registration disabled"', $content);
        $this->assertStringNotContainsString('action="#"', $content);
        $this->assertStringNotContainsString('href="#"', $content);
        $this->assertStringNotContainsString('btn-social', $content);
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

    public function test_job_application_admin_index_uses_real_status_controls(): void
    {
        ApplyJob::where('email', 'qa-job-application-ux@premium-sa.test')->delete();

        try {
            $application = ApplyJob::create([
                'name' => 'QA TEST - DO NOT PUBLISH Job Application UX',
                'email' => 'qa-job-application-ux@premium-sa.test',
                'number' => '+966 55 111 2222',
                'phone' => '+966 55 111 2222',
                'address' => 'Riyadh, Saudi Arabia',
                'city' => 'Riyadh',
                'country' => 'Saudi Arabia',
                'gender' => 'Not specified',
                'categories' => 'Facility Management',
                'job_id' => 'QA-HR-UX',
                'status' => '0',
                'spam_status' => 'clean',
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Job_Apply_Drafts'));

            $response
                ->assertOk()
                ->assertSee($application->name)
                ->assertSee('jobApplyStatusDropdown' . $application->id, false)
                ->assertSee('jobApplyRow' . $application->id, false)
                ->assertSee('Search by name, phone, email, location or role')
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/job-apply/booking.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
            $this->assertStringContainsString('No career applications match the current view.', $content);
        } finally {
            ApplyJob::where('email', 'qa-job-application-ux@premium-sa.test')->delete();
        }
    }

    public function test_visitor_admin_log_filters_records_and_shows_read_only_controls(): void
    {
        $ipAddress = '203.0.113.240';

        Visitor::where('ip_address', $ipAddress)->delete();

        try {
            Visitor::create([
                'ip_address' => $ipAddress,
                'device' => 'Desktop QA Device',
                'browser' => 'Chrome QA',
                'country' => 'Saudi Arabia',
                'status' => 1,
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Website_Visitor', ['search' => 'Desktop QA Device']))
                ->assertOk()
                ->assertSee($ipAddress)
                ->assertSee('Filtered')
                ->assertSee('Export not enabled')
                ->assertSee('Import not enabled')
                ->assertSee('Read-only log');
        } finally {
            Visitor::where('ip_address', $ipAddress)->delete();
        }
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

    public function test_contact_update_route_updates_triage_status_without_missing_method_error(): void
    {
        Contact::where('email', 'qa-contact-update-route@premium-sa.test')->delete();

        try {
            $contact = Contact::create([
                'name' => 'QA TEST - DO NOT PUBLISH Contact Update',
                'email' => 'qa-contact-update-route@premium-sa.test',
                'phone' => '+966 55 333 4444',
                'address' => 'Jeddah, Saudi Arabia',
                'reason' => 'Facility Management',
                'messages' => 'QA contact update route verification.',
                'status' => \App\Support\LeadStatus::CONTACT_PENDING,
                'spam_status' => 'clean',
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->from(route('backend_Contact_Index'))
                ->post(route('backend_Contact_Update'), [
                    'contact_id' => $contact->id,
                    'status' => \App\Support\LeadStatus::CONTACT_QUOTED,
                ])
                ->assertRedirect(route('backend_Contact_Index'))
                ->assertSessionHas('success_message');

            $contact->refresh();
            $this->assertSame(\App\Support\LeadStatus::CONTACT_QUOTED, $contact->status);
            $this->assertSame('clean', $contact->spam_status);

            $this
                ->actingAs($this->admin(), 'admin')
                ->from(route('backend_Contact_Index'))
                ->post(route('backend_Contact_Update'), [
                    'contact_id' => $contact->id,
                    'status' => \App\Support\LeadStatus::CONTACT_SPAM,
                ])
                ->assertRedirect(route('backend_Contact_Index'));

            $contact->refresh();
            $this->assertSame(\App\Support\LeadStatus::CONTACT_SPAM, $contact->status);
            $this->assertSame('spam', $contact->spam_status);
        } finally {
            Contact::where('email', 'qa-contact-update-route@premium-sa.test')->delete();
        }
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

    public function test_registered_controller_route_actions_resolve_to_existing_methods(): void
    {
        $missingActions = [];

        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();

            if (!str_contains($action, '@')) {
                continue;
            }

            [$class, $method] = explode('@', $action, 2);

            if (!class_exists($class) || !method_exists($class, $method)) {
                $missingActions[] = sprintf(
                    '%s %s -> %s',
                    implode('|', $route->methods()),
                    $route->uri(),
                    $action
                );
            }
        }

        $this->assertSame([], $missingActions, 'Registered controller route actions must point to existing controller methods.');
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

    public function test_backend_image_previews_do_not_use_placeholder_numeric_alt_text(): void
    {
        $viewRoot = resource_path('views/backend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $placeholderAlts = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            if (str_contains($content, 'alt="1"')) {
                $placeholderAlts[] = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            }
        }

        $this->assertSame([], $placeholderAlts, 'Backend image previews must use meaningful alt text, not numeric placeholders.');
    }

    public function test_visitor_admin_view_has_no_placeholder_or_team_management_actions(): void
    {
        $content = (string) file_get_contents(resource_path('views/backend/visitor/index.blade.php'));

        $this->assertStringNotContainsString('href="#"', $content);
        $this->assertStringNotContainsString('backend_Teams_Status', $content);
        $this->assertStringNotContainsString('backend_Teams_Destory', $content);
        $this->assertStringContainsString('Read-only log', $content);
    }

    public function test_bank_admin_index_uses_real_actions_and_unique_dropdown_controls(): void
    {
        Bank::where('name', 'QA TEST - DO NOT PUBLISH Bank UX')->delete();

        try {
            $bank = Bank::create([
                'account_logo' => 'default.png',
                'name' => 'QA TEST - DO NOT PUBLISH Bank UX',
                'account_name' => 'QA Treasury Account',
                'account_number' => 'QA-100200300',
                'status' => 1,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Bank_Index'));

            $response
                ->assertOk()
                ->assertSee($bank->name)
                ->assertSee('bankStatusDropdown' . $bank->id, false)
                ->assertSee('bankActionDropdown' . $bank->id, false)
                ->assertSee('Search bank name, account name, or account number')
                ->assertDontSee('id="productDropdown1"', false)
                ->assertDontSee('>Invite<', false);

            $content = (string) file_get_contents(resource_path('views/backend/bank/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('>Invite<', $content);
        } finally {
            Bank::where('name', 'QA TEST - DO NOT PUBLISH Bank UX')->delete();
        }
    }

    public function test_country_admin_index_uses_real_actions_and_unique_dropdown_controls(): void
    {
        Country::where('country_name', 'QA TEST - DO NOT PUBLISH Country UX')->delete();

        try {
            $country = Country::create([
                'country_name' => 'QA TEST - DO NOT PUBLISH Country UX',
                'slug' => 'qa-test-country-ux',
                'short_name' => 'QTX',
                'phonecode' => '+999',
                'status' => 1,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Country_Search', ['search' => $country->country_name]));

            $response
                ->assertOk()
                ->assertSee('Countries')
                ->assertSee($country->country_name)
                ->assertSee('countryStatusDropdown' . $country->id, false)
                ->assertSee('countryActionDropdown' . $country->id, false)
                ->assertSee('Search country name, code, or phone code')
                ->assertDontSee('id="productDropdown1"', false)
                ->assertDontSee('>Invite<', false);

            $content = (string) file_get_contents(resource_path('views/backend/country/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('>Invite<', $content);
        } finally {
            Country::where('country_name', 'QA TEST - DO NOT PUBLISH Country UX')->delete();
        }
    }

    public function test_admin_accounts_index_uses_real_actions_and_unique_dropdown_controls(): void
    {
        Admin::where('username', 'qa-admin-ux')->delete();

        try {
            $admin = Admin::create([
                'avatar' => 'avatar.png',
                'name' => 'QA TEST - DO NOT PUBLISH Admin UX',
                'username' => 'qa-admin-ux',
                'type' => 'admin',
                'role_preset' => 'full_admin',
                'permissions' => ['*'],
                'mobile' => 966500000000,
                'email' => 'qa-admin-ux@premium-sa.test',
                'password' => Hash::make('qa-admin-ux-password'),
                'password_confirmation' => null,
                'status' => 1,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Admins_Search', ['search' => $admin->username]));

            $response
                ->assertOk()
                ->assertSee($admin->name)
                ->assertSee('adminStatusDropdown' . $admin->id, false)
                ->assertSee('adminActionDropdown' . $admin->id, false)
                ->assertSee('Search admin name, username, mobile, or email')
                ->assertDontSee('id="productDropdown1"', false)
                ->assertDontSee('>Invite<', false);

            $content = (string) file_get_contents(resource_path('views/backend/admins/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('>Invite<', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
        } finally {
            Admin::where('username', 'qa-admin-ux')->delete();
        }
    }

    public function test_user_admin_index_uses_real_controls_and_safe_avatar_fallback(): void
    {
        User::withTrashed()->where('username', 'qa-user-ux')->forceDelete();

        try {
            $user = User::create([
                'name' => 'QA TEST - DO NOT PUBLISH User UX',
                'username' => 'qa-user-ux',
                'avatar' => 'qa-missing-user-avatar-for-ux.webp',
                'email' => 'qa-user-ux@premium-sa.test',
                'number' => '+966 55 000 0000',
                'password' => Hash::make('qa-user-ux-password'),
                'password_confirmation' => null,
                'portal_type' => 'employee',
                'company_name' => 'Premium Support Facility Management Company Ltd.',
                'country' => 'Saudi Arabia',
                'city' => 'Riyadh',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Users_Drafts'));

            $response
                ->assertOk()
                ->assertSee($user->name)
                ->assertSee('userStatusDropdown' . $user->id, false)
                ->assertSee('userRow' . $user->id, false)
                ->assertSee('Search user name, username, phone, or record ID')
                ->assertSee('/media/profile/default.png', false)
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/users/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
        } finally {
            User::withTrashed()->where('username', 'qa-user-ux')->forceDelete();
        }
    }

    public function test_client_admin_index_uses_valid_bulk_form_and_unique_dropdown_controls(): void
    {
        Client::where('image', 'qa-client-ux-logo.png')->delete();

        try {
            $client = Client::create([
                'image' => 'qa-client-ux-logo.png',
                'url' => 'https://www.premium-sa.com/contact',
                'status' => 1,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Client_Search', ['search' => $client->image]));

            $response
                ->assertOk()
                ->assertSee('Client Trust Intelligence')
                ->assertSee('clientStatusDropdown' . $client->id, false)
                ->assertSee('clientRow' . $client->id, false)
                ->assertSee('form="bulk-delete-form"', false)
                ->assertSee('rel="noopener noreferrer"', false)
                ->assertSee('Search client logo file or record ID')
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/clients/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('$item->title', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
        } finally {
            Client::where('image', 'qa-client-ux-logo.png')->delete();
        }
    }

    public function test_team_admin_index_uses_real_controls_and_draft_route_matches_draft_status(): void
    {
        Team::where('name', 'QA TEST - DO NOT PUBLISH Team UX')->delete();

        try {
            $team = Team::create([
                'image' => 'default.png',
                'name' => 'QA TEST - DO NOT PUBLISH Team UX',
                'slug' => 'qa-test-team-ux',
                'type' => 'Operations',
                'description' => 'QA TEST - DO NOT PUBLISH team profile validation.',
                'sort_description' => 'QA admin UI validation profile.',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Teams_Drafts'));

            $response
                ->assertOk()
                ->assertSee($team->name)
                ->assertSee('teamStatusDropdown' . $team->id, false)
                ->assertSee('teamRow' . $team->id, false)
                ->assertSee('Search team name or profile ID')
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/teams/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('$item->title', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
        } finally {
            Team::where('name', 'QA TEST - DO NOT PUBLISH Team UX')->delete();
        }
    }

    public function test_service_admin_index_uses_real_controls_and_safe_image_fallback(): void
    {
        Service::where('title', 'QA TEST - DO NOT PUBLISH Service UX')->delete();

        try {
            $service = Service::create([
                'image' => 'qa-missing-service-image-for-ux.webp',
                'title' => 'QA TEST - DO NOT PUBLISH Service UX',
                'slug' => 'qa-test-service-ux',
                'sort_description' => 'QA service catalog validation summary for PSFM admin controls.',
                'description' => 'QA TEST - DO NOT PUBLISH service catalog validation record.',
                'categories' => 'Facility Management',
                'meta_title' => 'QA PSFM Service UX Validation',
                'meta_description' => 'QA PSFM service catalog validation record for admin UI safeguards.',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Services_Drafts'));

            $response
                ->assertOk()
                ->assertSee($service->title)
                ->assertSee('serviceStatusDropdown' . $service->id, false)
                ->assertSee('serviceRow' . $service->id, false)
                ->assertSee('Search service title, category, or record ID')
                ->assertSee('frontend/assets/img/gallery/01.jpg', false)
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/services/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('>Products<', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
        } finally {
            Service::where('title', 'QA TEST - DO NOT PUBLISH Service UX')->delete();
        }
    }

    public function test_banner_admin_index_uses_real_controls_and_draft_route_matches_draft_status(): void
    {
        Banner::where('title', 'QA TEST - DO NOT PUBLISH Banner UX')->delete();

        try {
            $banner = Banner::create([
                'image' => 'qa-missing-banner-image-for-ux.webp',
                'title' => 'QA TEST - DO NOT PUBLISH Banner UX',
                'slug' => 'qa-test-banner-ux',
                'sort_description' => 'QA banner visual validation for PSFM admin controls.',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Banners_Drafts'));

            $response
                ->assertOk()
                ->assertSee($banner->title)
                ->assertSee('bannerStatusDropdown' . $banner->id, false)
                ->assertSee('bannerRow' . $banner->id, false)
                ->assertSee('Search banner title or record ID')
                ->assertSee('frontend/assets/img/gallery/01.jpg', false)
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/banners/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
            $this->assertStringNotContainsString('>Products<', $content);
        } finally {
            Banner::where('title', 'QA TEST - DO NOT PUBLISH Banner UX')->delete();
        }
    }

    public function test_review_admin_index_uses_real_controls_and_safe_image_fallback(): void
    {
        Review::where('title', 'QA TEST - DO NOT PUBLISH Review UX')->delete();

        try {
            $review = Review::create([
                'image' => 'qa-missing-review-image-for-ux.webp',
                'title' => 'QA TEST - DO NOT PUBLISH Review UX',
                'slug' => 'qa-test-review-ux',
                'description' => 'QA TEST - DO NOT PUBLISH review validation record.',
                'sort_description' => 'QA review trust validation for PSFM admin controls.',
                'categories' => 'Client Trust',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Review_Drafts'));

            $response
                ->assertOk()
                ->assertSee($review->title)
                ->assertSee('reviewStatusDropdown' . $review->id, false)
                ->assertSee('reviewRow' . $review->id, false)
                ->assertSee('Search review title, label, or record ID')
                ->assertSee('frontend/assets/img/gallery/01.jpg', false)
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/reviews/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('>Products<', $content);
        } finally {
            Review::where('title', 'QA TEST - DO NOT PUBLISH Review UX')->delete();
        }
    }

    public function test_project_admin_index_uses_real_controls_and_draft_route_matches_draft_status(): void
    {
        Project::where('title', 'QA TEST - DO NOT PUBLISH Project UX')->delete();

        try {
            $project = Project::create([
                'image' => 'qa-missing-project-image-for-ux.webp',
                'title' => 'QA TEST - DO NOT PUBLISH Project UX',
                'slug' => 'qa-test-project-ux',
                'description' => 'QA TEST - DO NOT PUBLISH project validation record.',
                'sort_description' => 'QA project proof validation for PSFM admin controls.',
                'categories' => 'Facility Management',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Project_Drafts'));

            $response
                ->assertOk()
                ->assertSee($project->title)
                ->assertSee('projectStatusDropdown' . $project->id, false)
                ->assertSee('projectRow' . $project->id, false)
                ->assertSee('Search project title, category, or record ID')
                ->assertSee('frontend/assets/img/gallery/01.jpg', false)
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/project/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('alt="1"', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
            $this->assertStringNotContainsString('>Products<', $content);
        } finally {
            Project::where('title', 'QA TEST - DO NOT PUBLISH Project UX')->delete();
        }
    }

    public function test_faq_admin_index_uses_real_controls_and_draft_route_matches_draft_status(): void
    {
        Faq::where('title', 'QA TEST - DO NOT PUBLISH FAQ UX')->delete();

        try {
            $faq = Faq::create([
                'title' => 'QA TEST - DO NOT PUBLISH FAQ UX',
                'slug' => 'qa-test-faq-ux',
                'title_ar' => 'سؤال اختبار داخلي لا تنشر',
                'description' => 'QA TEST - DO NOT PUBLISH FAQ validation record.',
                'description_ar' => 'سجل اختبار داخلي للتحقق من واجهة الأسئلة الشائعة.',
                'status' => 0,
            ]);

            $response = $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Faq_Drafts'));

            $response
                ->assertOk()
                ->assertSee($faq->title)
                ->assertSee('faqStatusDropdown' . $faq->id, false)
                ->assertSee('faqRow' . $faq->id, false)
                ->assertSee('Search FAQ question, Arabic title, or record ID')
                ->assertDontSee('id="productDropdown1"', false);

            $content = (string) file_get_contents(resource_path('views/backend/faqs/index.blade.php'));

            $this->assertStringNotContainsString('href="#"', $content);
            $this->assertStringNotContainsString('id="productDropdown1"', $content);
            $this->assertStringNotContainsString('productOne', $content);
            $this->assertStringNotContainsString('onclick="event.preventDefault', $content);
            $this->assertStringNotContainsString('>Products<', $content);
        } finally {
            Faq::where('title', 'QA TEST - DO NOT PUBLISH FAQ UX')->delete();
        }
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
        $this->assertStringEndsWith('/media/logo/frontlogo-optimized.png', AdminBrandAssets::backLogoUrl($logo));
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

    public function test_erp_project_contract_visibility_is_read_only(): void
    {
        Project::where('title', 'QA TEST - DO NOT PUBLISH ERP Project Visibility')->delete();

        try {
            Project::create([
                'title' => 'QA TEST - DO NOT PUBLISH ERP Project Visibility',
                'slug' => 'qa-test-do-not-publish-erp-project-visibility',
                'categories' => 'Contract Operations',
                'sort_description' => 'QA TEST - DO NOT PUBLISH project and contract visibility record.',
                'status' => 1,
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->get(route('backend_Erp_Projects_Index', ['search' => 'QA TEST - DO NOT PUBLISH ERP Project Visibility']))
                ->assertOk()
                ->assertSee('Project & Contract Visibility')
                ->assertSee('Read-only ERP visibility')
                ->assertSee('QA TEST - DO NOT PUBLISH ERP Project Visibility')
                ->assertSee('Open Projects Admin')
                ->assertDontSee('Save Record');

            $this
                ->actingAs($this->admin(), 'admin')
                ->post(route('backend_Erp_Projects_Store'), [
                    'title' => 'QA TEST - DO NOT PUBLISH Should Not Create',
                    'categories' => 'Blocked',
                    'status' => '1',
                ])
                ->assertStatus(403);

            $this->assertDatabaseMissing('projects', [
                'title' => 'QA TEST - DO NOT PUBLISH Should Not Create',
            ]);
        } finally {
            Project::where('title', 'QA TEST - DO NOT PUBLISH ERP Project Visibility')->delete();
            Project::where('title', 'QA TEST - DO NOT PUBLISH Should Not Create')->delete();
        }
    }

    public function test_erp_attendance_and_payroll_auto_fill_from_employee_id(): void
    {
        PsfmAttendanceRecord::where('employee_code', 'QA-EMP-AUTO-1')->delete();
        PsfmPayrollRun::where('payroll_reference', 'QA-PAY-AUTO-1')->delete();
        PsfmEmployee::where('employee_id', 'QA-EMP-AUTO-1')->delete();

        try {
            $employee = PsfmEmployee::create([
                'employee_id' => 'QA-EMP-AUTO-1',
                'full_name' => 'QA TEST - DO NOT PUBLISH Employee Auto Fill',
                'designation' => 'Supervisor',
                'department' => 'Operations',
                'salary' => 4200,
                'attendance_status' => 'present',
                'location' => 'Jeddah',
                'status' => 'active',
            ]);

            $this
                ->actingAs($this->admin(), 'admin')
                ->post(route('backend_Erp_Attendance_Store'), [
                    'employee_code' => 'QA-EMP-AUTO-1',
                    'work_date' => '2026-06-30',
                    'attendance_status' => 'present',
                    'overtime_hours' => 1.5,
                ])
                ->assertRedirect(route('backend_Erp_Attendance_Index'));

            $attendance = PsfmAttendanceRecord::where('employee_code', 'QA-EMP-AUTO-1')->firstOrFail();
            $this->assertSame($employee->id, $attendance->employee_id);
            $this->assertSame('QA TEST - DO NOT PUBLISH Employee Auto Fill', $attendance->employee_name);
            $this->assertSame('Jeddah', $attendance->location);

            $this
                ->actingAs($this->admin(), 'admin')
                ->post(route('backend_Erp_Payroll_Store'), [
                    'payroll_reference' => 'QA-PAY-AUTO-1',
                    'employee_code' => 'QA-EMP-AUTO-1',
                    'period_month' => '2026-06-01',
                    'allowances' => 300,
                    'deductions' => 50,
                    'payment_status' => 'pending',
                ])
                ->assertRedirect(route('backend_Erp_Payroll_Index'));

            $payroll = PsfmPayrollRun::where('payroll_reference', 'QA-PAY-AUTO-1')->firstOrFail();
            $this->assertSame($employee->id, $payroll->employee_id);
            $this->assertSame('QA TEST - DO NOT PUBLISH Employee Auto Fill', $payroll->employee_name);
            $this->assertSame('Operations', $payroll->department);
            $this->assertSame('4450.00', (string) $payroll->net_salary);
        } finally {
            PsfmAttendanceRecord::where('employee_code', 'QA-EMP-AUTO-1')->delete();
            PsfmPayrollRun::where('payroll_reference', 'QA-PAY-AUTO-1')->delete();
            PsfmEmployee::where('employee_id', 'QA-EMP-AUTO-1')->delete();
        }
    }
}
