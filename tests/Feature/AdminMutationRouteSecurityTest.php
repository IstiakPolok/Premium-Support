<?php

namespace Tests\Feature;

use App\Support\LeadSecurityService;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminMutationRouteSecurityTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public static function adminMutationRoutes(): array
    {
        return collect([
            'backend_Vendor_Registrations_Status',
            'backend_Vendor_Registrations_Destory',
            'backend_Vendor_Registrations_Destroy',
            'backend_Client_Status',
            'backend_Client_Destory',
            'backend_Job_Apply_Status',
            'backend_Job_Apply_Destory',
            'backend_Career_Status',
            'backend_Career_Destory',
            'backend_Services_Status',
            'backend_Services_Destory',
            'backend_Service_Booking_Status',
            'backend_Service_Booking_Destory',
            'backend_Service_Booking_Destroy',
            'backend_Banners_Status',
            'backend_Banners_Destory',
            'backend_Blogs_Status',
            'backend_Blogs_Destory',
            'backend_Project_Status',
            'backend_Project_Destory',
            'backend_Review_Status',
            'backend_Review_Destory',
            'backend_Faq_Status',
            'backend_Faq_Destory',
            'backend_Bank_Status',
            'backend_Bank_Destory',
            'backend_Country_Status',
            'backend_Country_Destory',
            'backend_Contact_Status',
            'backend_Contact_Destory',
            'backend_Contact_Destroy',
            'backend_Admins_Status',
            'backend_Admins_Destory',
            'backend_Users_Status',
            'backend_Users_Destory',
            'backend_Teams_Status',
            'backend_Teams_Destory',
            'admin_Settings_Sitemap_Generate',
            'admin_Settings_ConfigClear',
            'admin_Settings_CacheClear',
            'admin_Settings_RouteClear',
            'admin_Settings_ViewClear',
            'admin_Settings_EventClear',
            'admin_Settings_OptimizeClear',
            'admin_Settings_ConfigCache',
            'admin_Settings_CacheCache',
            'admin_Settings_RouteCache',
            'admin_Settings_ViewCache',
            'admin_Settings_EventCache',
            'admin_Settings_Optimize',
        ])->mapWithKeys(fn (string $routeName): array => [$routeName => [$routeName]])->all();
    }

    #[DataProvider('adminMutationRoutes')]
    public function test_admin_mutation_routes_are_post_only(string $routeName): void
    {
        $route = Route::getRoutes()->getByName($routeName);

        $this->assertNotNull($route, "Route [{$routeName}] must exist.");
        $this->assertContains('POST', $route->methods(), "Route [{$routeName}] must accept POST.");
        $this->assertNotContains('GET', $route->methods(), "Route [{$routeName}] must not mutate by GET.");
        $this->assertNotContains('HEAD', $route->methods(), "Route [{$routeName}] must not mutate by HEAD.");
    }

    public function test_lead_ingest_requires_configured_token_before_accepting_api_payloads(): void
    {
        config([
            'psfm.crm.ingest_token' => 'test-lead-ingest-token',
            'psfm.crm.require_ingest_token' => true,
        ]);

        $this->mock(LeadSecurityService::class, function ($mock): void {
            $mock->shouldReceive('ensureRequestAllowed')->twice();
        });

        $payload = [
            'name' => 'QA Token Boundary',
            'email' => 'qa@example.com',
            'phone' => '+966500000000',
            'message' => 'Authorization boundary check only.',
        ];

        $this
            ->postJson(route('api_Lead_Ingest'), $payload)
            ->assertForbidden()
            ->assertJson([
                'ok' => false,
                'message' => 'Lead ingest is not authorized.',
            ]);

        $this
            ->withHeader('X-PSFM-Lead-Token', 'wrong-token')
            ->postJson(route('api_Lead_Ingest'), $payload)
            ->assertForbidden()
            ->assertJson([
                'ok' => false,
                'message' => 'Lead ingest is not authorized.',
            ]);
    }
}
