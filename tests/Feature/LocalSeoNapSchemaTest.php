<?php

namespace Tests\Feature;

use App\Models\Logo;
use App\Models\Service;
use App\Models\WebsiteInfo;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LocalSeoNapSchemaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureFrontendDefaults();
        $this->ensureServiceDefaults();
    }

    public function test_homepage_exposes_local_seo_nap_and_schema_roles(): void
    {
        $response = $this->get(route('home_Index'));
        $content = $response->getContent();
        $localBusiness = $this->localBusinessSchemaFrom($content);

        $response
            ->assertOk()
            ->assertSee('Main Phone Number: +966 12 696 9308', false)
            ->assertSee('24/7 Customer Service', false)
            ->assertSee('WhatsApp: +966 51 050 2530', false)
            ->assertSee('info@premium-sa.com', false)
            ->assertSee('info@psfm-sa.com', false)
            ->assertSee('tel:+966126969308', false)
            ->assertSee('https://wa.me/966510502530', false)
            ->assertSee('mailto:info@premium-sa.com', false)
            ->assertSee('mailto:info@psfm-sa.com', false)
            ->assertDontSee('Online Support: 24/7 Support', false)
            ->assertDontSee('tel:+966126168520', false)
            ->assertDontSee('+966 12 616 8520', false)
            ->assertDontSee('sales@premium-sa.com', false);

        $this->assertContains('ProfessionalService', (array) ($localBusiness['@type'] ?? []));
        $this->assertContains('LocalBusiness', (array) ($localBusiness['@type'] ?? []));
        $this->assertSame('Premium Support Facility Management Ltd', $localBusiness['name'] ?? null);
        $this->assertSame('https://www.premium-sa.com', $localBusiness['url'] ?? null);
        $this->assertSame('+966 12 696 9308', $localBusiness['telephone'] ?? null);
        $this->assertSame('info@psfm-sa.com', $localBusiness['email'] ?? null);
        $this->assertSame('Mo-Su 00:00-23:59', $localBusiness['openingHours'] ?? null);
        $this->assertSame('Al Faisaliyyah, Jeddah, Saudi Arabia', $localBusiness['address']['streetAddress'] ?? null);
        $this->assertSame('Jeddah', $localBusiness['address']['addressLocality'] ?? null);
        $this->assertContains('https://www.psfm-sa.com', $localBusiness['sameAs'] ?? []);

        $contactPoints = collect($localBusiness['contactPoint'] ?? []);
        $this->assertTrue($contactPoints->contains(fn ($point) => ($point['telephone'] ?? null) === '+966 12 696 9308'));
        $this->assertFalse($contactPoints->contains(fn ($point) => ($point['telephone'] ?? null) === '+966 12 616 8520'));

        $areaNames = collect($localBusiness['areaServed'] ?? [])->pluck('name')->all();
        foreach (['Jeddah', 'Makkah', 'Riyadh', 'Dammam', 'Khobar', 'Saudi Arabia'] as $area) {
            $this->assertContains($area, $areaNames);
        }

        $knowsAbout = $localBusiness['knowsAbout'] ?? [];
        foreach (['Facility Management', 'Manpower Supply', 'Cleaning', 'Housekeeping', 'Maintenance', 'Civil Works', 'Plumbing', 'Electrical', 'HVAC', 'Contracting'] as $service) {
            $this->assertContains($service, $knowsAbout);
        }
    }

    public function test_contact_service_and_location_pages_use_consistent_clickable_nap(): void
    {
        foreach ([
            route('frontend_Contact_Index'),
            route('frontend_Service_Index'),
            route('frontend_Service_Single', 'facilities-management'),
            route('frontend_Locations_Index'),
            route('frontend_Locations_Single', 'facility-management-company-jeddah'),
            route('frontend_Rfq_Index'),
        ] as $url) {
            $response = $this->get($url);
            $content = $response->getContent();

            $response
                ->assertOk()
                ->assertSee('24/7 Customer Service', false)
                ->assertSee('tel:+966126969308', false)
                ->assertSee('https://wa.me/966510502530', false)
                ->assertSee('mailto:info@premium-sa.com', false)
                ->assertSee('mailto:info@psfm-sa.com', false)
                ->assertDontSee('Online Support: 24/7 Support', false)
                ->assertDontSee('tel:+966126168520', false)
                ->assertDontSee('+966 12 616 8520', false)
                ->assertDontSee('sales@premium-sa.com', false);

            $this->assertSame(1, substr_count(strtolower($content), '<h1'), "Expected one H1 on {$url}.");
            $this->assertMatchesRegularExpression('/<link[^>]+rel=["\']canonical["\'][^>]+href=["\']https?:\/\/[^"\']+["\']/i', $content, "Expected canonical tag on {$url}.");
            $this->assertDoesNotMatchRegularExpression('/<meta[^>]+name=["\']robots["\'][^>]+content=["\'][^"\']*noindex/i', $content, "Unexpected noindex on {$url}.");
        }
    }

    public function test_404_page_is_noindex_without_canonical_hreflang_or_schema(): void
    {
        $response = $this->get('/missing-psfm-page-for-seo-safety-test');
        $content = $response->getContent();

        $response
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex,follow" />', false)
            ->assertSee('Page Not Found | PSFM', false);

        $this->assertDoesNotMatchRegularExpression('/<link[^>]+rel=["\']canonical["\']/i', $content);
        $this->assertDoesNotMatchRegularExpression('/<link[^>]+hreflang=["\'](?:en|ar|x-default)/i', $content);
        $this->assertDoesNotMatchRegularExpression('/<meta[^>]+property=["\']og:url["\']/i', $content);
        $this->assertStringNotContainsString('application/ld+json', $content);
    }

    private function localBusinessSchemaFrom(string $content): array
    {
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/is', $content, $matches);

        foreach ($matches[1] ?? [] as $json) {
            $decoded = json_decode(html_entity_decode($json), true);

            if (!is_array($decoded)) {
                continue;
            }

            foreach (($decoded['@graph'] ?? []) as $node) {
                if (in_array('LocalBusiness', (array) ($node['@type'] ?? []), true)) {
                    return $node;
                }
            }
        }

        $this->fail('LocalBusiness schema was not found in rendered JSON-LD.');
    }

    private function ensureFrontendDefaults(): void
    {
        Logo::firstOrCreate(
            ['id' => 1],
            [
                'favicon' => 'favicone.png',
                'frontlogo' => 'frontlogo.png',
                'backlogo' => 'backlogo.png',
            ]
        );

        WebsiteInfo::firstOrCreate(
            ['id' => 1],
            [
                'website_name' => 'Premium Support Facility Management Ltd',
                'email' => 'info@psfm-sa.com',
                'number' => '+966126969308',
                'wattsup_number' => '+966510502530',
                'address' => 'Al Faisaliyyah, Jeddah, Saudi Arabia',
                'sort_descroption' => 'Premium Support Facility Management Ltd provides facility management, manpower supply, maintenance, and operational support services across Saudi Arabia.',
            ]
        );
    }

    private function ensureServiceDefaults(): void
    {
        foreach ([
            'facilities-management' => 'Facility Management Company in Saudi Arabia',
            'manpower-supply-services' => 'Manpower Supply Services in Saudi Arabia',
            'specialized-cleaning-services' => 'Cleaning Services in Saudi Arabia',
            'soft-services-housekeeping' => 'Soft Services and Housekeeping in Saudi Arabia',
            'maintenance-operation-services' => 'Maintenance Services in Saudi Arabia',
            'civil-construction' => 'Civil Works and Contracting in Saudi Arabia',
        ] as $slug => $title) {
            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'sort_description' => 'PSFM supports Saudi clients with scoped facility services, supervision, and quotation coordination.',
                    'description' => '<p>PSFM supports facility management, manpower, cleaning, maintenance, and site coordination across Saudi Arabia.</p>',
                    'categories' => 'PSFM Services',
                    'image' => 'psfm-facility-management-technical-team.jpg',
                    'meta_title' => $title . ' | PSFM',
                    'meta_description' => 'PSFM service support for Saudi Arabia with Jeddah head office coordination.',
                    'meta_keywords' => 'PSFM, Saudi Arabia, Jeddah, facility management',
                    'status' => 1,
                ]
            );
        }
    }
}
