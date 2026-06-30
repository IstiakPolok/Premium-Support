<?php

namespace Tests\Feature;

use App\Models\Logo;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Review;
use App\Models\Service;
use App\Models\WebsiteInfo;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PremiumPolishConversionTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureFrontendDefaults();
        $this->ensureServicePages();
    }

    public function test_premium_phase_one_public_routes_render_with_single_h1(): void
    {
        foreach ([
            route('frontend_Rfq_Index'),
            route('frontend_Tenders_Index'),
            route('frontend_Case_Studies_Index'),
            route('frontend_Industries_Index'),
            route('frontend_Industry_Single', 'corporate-offices'),
            route('frontend_Industry_Single', 'hospitality'),
            route('frontend_Industry_Single', 'retail'),
            route('frontend_Industry_Single', 'industrial'),
            route('frontend_Industry_Single', 'residential-compounds'),
        ] as $url) {
            $response = $this->get($url);

            $response->assertOk();
            $this->assertSame(1, substr_count(strtolower($response->getContent()), '<h1'));
        }
    }

    public function test_header_exposes_mobile_actions_and_procurement_navigation(): void
    {
        $response = $this->get(route('frontend_Rfq_Index'));
        $content = $response->getContent();

        $response
            ->assertOk()
            ->assertSee('psfm-mobile-action-strip', false)
            ->assertSee('mobile_strip_call', false)
            ->assertSee('mobile_strip_rfq', false)
            ->assertSee('mobile_strip_whatsapp', false)
            ->assertSee(route('frontend_Rfq_Index'), false)
            ->assertSee(route('frontend_Tenders_Index'), false)
            ->assertSee(route('frontend_Case_Studies_Index'), false)
            ->assertSee('id="psfm-site-search" name="search"', false)
            ->assertSee('aria-label="Search PSFM services and insights"', false)
            ->assertSee('autocomplete="off" enterkeyhint="search" required', false);

        $this->assertDoesNotMatchRegularExpression(
            '/@media\s*\(max-width:\s*575\.98px\)[\s\S]*?\.psfm-mobile-action-strip[\s\S]*?display:\s*none\s*!important/i',
            $content,
            'The mobile action strip must remain visible on phone-sized screens for call, RFQ, and WhatsApp conversion.'
        );

        $this->assertMatchesRegularExpression(
            '/@media\s*\(max-width:\s*991\.98px\)[\s\S]*?\.psfm-mobile-action-strip\s*\{[\s\S]*?position:\s*fixed\s*!important[\s\S]*?inset:\s*auto\s+0\s+0\s+0\s*!important/i',
            $content,
            'The mobile action strip must be fixed to the bottom so it does not consume first-screen hero space.'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/@media\s*\(max-width:\s*991\.98px\)[\s\S]*?\.psfm-mobile-action-strip\s*\{[\s\S]*?position:\s*sticky/i',
            $content,
            'The mobile action strip must not revert to a top-sticky bar under the fixed header.'
        );
    }

    public function test_homepage_hero_uses_clear_conversion_cta_hierarchy(): void
    {
        $response = $this->get(route('home_Index'));

        $response
            ->assertOk()
            ->assertSee('data-psfm-cta="hero_request_quote"', false)
            ->assertSee('data-psfm-cta="hero_submit_rfq"', false)
            ->assertSee('data-psfm-cta="hero_whatsapp"', false)
            ->assertDontSee('data-psfm-cta="hero_explore_services"', false)
            ->assertDontSee('data-psfm-cta="hero_tender_support"', false);

        $content = strtolower($response->getContent());

        $this->assertSame(1, substr_count($content, '<h1'));
    }

    public function test_service_page_shows_scope_sla_manpower_supervision_and_quotation_inputs(): void
    {
        foreach ([
            'facilities-management',
            'manpower-supply-services',
            'soft-services-housekeeping',
        ] as $serviceSlug) {
            $response = $this->get(route('frontend_Service_Single', $serviceSlug));

            $response
                ->assertOk()
                ->assertSee('Service Operating Model', false)
                ->assertSee('Scope Review', false)
                ->assertSee('SLA &amp; Response Planning', false)
                ->assertSee('Manpower &amp; Mobilization', false)
                ->assertSee('Supervision &amp; Safety Coordination', false)
                ->assertSee('Quotation Inputs', false);

            $this->assertSame(
                1,
                substr_count(strtolower($response->getContent()), '<h1'),
                "Expected one H1 on the {$serviceSlug} service page."
            );
        }
    }

    public function test_service_detail_inquiry_form_uses_accessible_mobile_friendly_inputs(): void
    {
        $response = $this->get(route('frontend_Service_Single', 'facilities-management'));

        $response
            ->assertOk()
            ->assertSee('name="name" placeholder="Enter your full name" autocomplete="name" required', false)
            ->assertSee('name="company_name" placeholder="Enter your company name" autocomplete="organization"', false)
            ->assertSee('name="number" placeholder="Enter your contact number" autocomplete="tel" inputmode="tel" required', false)
            ->assertSee('name="email" placeholder="Enter your business email" autocomplete="email" required', false)
            ->assertSee('id="service_market" name="service_market" autocomplete="off" required', false)
            ->assertSee('name="service_required"', false)
            ->assertSee('autocomplete="off" readonly required', false)
            ->assertSee('name="location" placeholder="City, district, or facility location" autocomplete="address-level2" minlength="8" required', false)
            ->assertSee('name="project_scope" rows="4" minlength="20" placeholder="Describe the service scope, workforce requirement, maintenance issue, or site support need" autocomplete="off" required', false);
    }

    public function test_service_index_links_canonical_local_seo_cards_without_internal_redirects(): void
    {
        $response = $this->get(route('frontend_Service_Index'));

        $response
            ->assertOk()
            ->assertSee(route('frontend_Locations_Single', 'manpower-supply-company-jeddah'), false)
            ->assertSee(route('frontend_Locations_Single', 'manpower-supply-company-riyadh'), false)
            ->assertSee(route('frontend_Locations_Single', 'cleaning-services-riyadh'), false)
            ->assertDontSee(route('frontend_ServiceArea_Single', 'manpower-supply-company-jeddah'), false)
            ->assertDontSee(route('frontend_ServiceArea_Single', 'manpower-supply-company-riyadh'), false)
            ->assertDontSee(route('frontend_ServiceArea_Single', 'cleaning-services-riyadh'), false);
    }

    public function test_sitemap_contains_new_premium_architecture_urls_on_canonical_domain(): void
    {
        $sitemap = file_get_contents(base_path('sitemap.xml'));

        $this->assertIsString($sitemap);
        $this->assertStringNotContainsString('127.0.0.1', $sitemap);
        $this->assertStringNotContainsString('localhost', $sitemap);

        foreach ([
            'https://www.premium-sa.com/rfq',
            'https://www.premium-sa.com/tenders',
            'https://www.premium-sa.com/case-studies',
            'https://www.premium-sa.com/industries',
            'https://www.premium-sa.com/industries/corporate-offices',
            'https://www.premium-sa.com/industries/hospitality',
            'https://www.premium-sa.com/industries/retail',
            'https://www.premium-sa.com/industries/industrial',
            'https://www.premium-sa.com/industries/residential-compounds',
        ] as $url) {
            $this->assertStringContainsString($url, $sitemap);
        }

        $this->assertGreaterThan(
            0,
            preg_match_all('/<loc>https:\/\/www\\.premium-sa\\.com\/blog\/[^<]+<\/loc>/', $sitemap),
            'The deployment sitemap must preserve existing blog SEO URLs.'
        );
        $this->assertStringContainsString(
            'https://www.premium-sa.com/blog/industrial-facility-management-in-saudi-arabia-safety-and-reliability',
            $sitemap
        );
    }

    public function test_runtime_robots_and_sitemap_routes_preserve_crawl_targets(): void
    {
        $this->get(route('frontend_Robots_Txt'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->get(route('frontend_Sitemap_Xml'))->assertOk();
        $this->get(route('frontend_Llms_Txt'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->get('/lims.txt')->assertRedirect('/llms.txt');

        $robots = file_get_contents(base_path('robots.txt'));
        $llms = file_get_contents(public_path('llms.txt'));
        $sitemap = file_get_contents(base_path('sitemap.xml'));

        $this->assertIsString($robots);
        $this->assertStringContainsString('Sitemap: https://www.premium-sa.com/sitemap.xml', $robots);
        $this->assertStringNotContainsString('Llms:', $robots);
        $this->assertStringNotContainsString('LLM reference file:', $robots);

        $this->assertIsString($llms);
        $this->assertStringContainsString('Premium Support Facility Management Ltd', $llms);
        $this->assertStringContainsString('https://www.premium-sa.com/rfq', $llms);
        $this->assertStringContainsString('إدارة المرافق', $llms);

        $this->assertIsString($sitemap);
        $this->assertStringContainsString('https://www.premium-sa.com/rfq', $sitemap);
        $this->assertStringContainsString('https://www.premium-sa.com/tenders', $sitemap);
        $this->assertStringContainsString('https://www.premium-sa.com/case-studies', $sitemap);
        $this->assertStringContainsString('https://www.premium-sa.com/industries/corporate-offices', $sitemap);
        $this->assertStringContainsString('https://www.premium-sa.com/blog/industrial-facility-management-in-saudi-arabia-safety-and-reliability', $sitemap);
    }

    public function test_existing_blog_seo_urls_remain_unchanged(): void
    {
        $this->assertSame(url('/blog'), route('frontend_Blog_Index'));
        $this->assertSame(url('/blog/protected-seo-slug'), route('frontend_Blog_Single', 'protected-seo-slug'));
    }

    public function test_active_seo_origin_blog_keeps_public_feature_image_without_draft_wording(): void
    {
        $image = 'psfm-cleaning-commercial-site.webp';
        $this->assertFileExists(base_path('media/blog/' . $image));

        $blog = Blog::create([
            'title' => 'QA Active Cleaning Media Insight',
            'slug' => 'qa-active-cleaning-media-insight',
            'sort_description' => 'PSFM cleaning media readiness proof for an approved public article.',
            'description' => '<p>PSFM supports Saudi commercial facilities with cleaning, supervision, and service planning.</p>',
            'categories' => 'Cleaning Services',
            'status' => 1,
            'image' => $image,
            'image_alt' => 'PSFM commercial cleaning team supporting a Saudi facility',
            'is_generated_draft' => true,
            'language_mode' => 'en',
            'generated_by' => 'seo:manual-review',
            'meta_title' => 'QA Active Cleaning Media Insight | PSFM',
            'meta_description' => 'PSFM cleaning media readiness proof for an approved public article.',
            'meta_robots' => 'index,follow',
        ]);

        $bufferLevel = ob_get_level();

        try {
            $response = $this->get(route('frontend_Blog_Single', $blog->slug));

            $response
                ->assertOk()
                ->assertSee('blog-detail-image', false)
                ->assertSee($image, false)
                ->assertSee('PSFM commercial cleaning team supporting a Saudi facility', false)
                ->assertDontSee('Draft', false)
                ->assertDontSee('Generated', false)
                ->assertDontSee('seo:manual-review', false);
        } finally {
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }
        }
    }

    public function test_arabic_rfq_page_uses_arabic_metadata_and_labels(): void
    {
        $response = $this->get(route('frontend_Rfq_Index', ['lang' => 'ar']));
        $content = $response->getContent();

        $response
            ->assertOk()
            ->assertSee('طلب عرض سعر لخدمات المرافق والقوى العاملة', false)
            ->assertSee('ما الذي تراجعه PSFM أولاً', false)
            ->assertSee('إرسال طلب عرض سعر', false)
            ->assertDontSee('RFQ &amp; Facility Services Quotation Support | PSFM Saudi Arabia', false)
            ->assertDontSee('Submit a structured RFQ for facility management', false);

        $this->assertSame(1, substr_count(strtolower($content), '<h1'));
    }

    public function test_faq_page_has_bilingual_fallback_metadata_and_structured_data(): void
    {
        $this->get(route('frontend_Faqs_Index'))
            ->assertOk()
            ->assertSee('psfm-faq-polish-page', false)
            ->assertSee('psfm-faq-category-strip', false)
            ->assertSee('psfm-faq-group', false)
            ->assertSee('What facility management services does PSFM provide in Saudi Arabia?', false)
            ->assertSee('PSFM FAQ Saudi Arabia', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get(route('frontend_Faqs_Index', ['lang' => 'ar']))
            ->assertOk()
            ->assertSee('psfm-faq-polish-page', false)
            ->assertSee('psfm-faq-category-strip', false)
            ->assertSee('psfm-faq-group', false)
            ->assertSee('ما خدمات إدارة المرافق التي تقدمها PSFM في السعودية؟', false)
            ->assertSee('أسئلة PSFM الشائعة', false)
            ->assertSee('"@type":"FAQPage"', false);
    }

    public function test_faq_page_normalizes_legacy_housekeeping_service_links(): void
    {
        Faq::create([
            'title' => 'Legacy housekeeping link',
            'slug' => 'legacy-housekeeping-link',
            'description' => '<p><a href="../../../service/housekeeping-hospitality">Professional Service Provider Saudi Arabia</a></p>',
            'status' => 1,
        ]);

        $this->get(route('frontend_Faqs_Index'))
            ->assertOk()
            ->assertSee(route('frontend_Service_Single', 'soft-services-housekeeping'), false)
            ->assertDontSee('/service/housekeeping-hospitality', false);
    }

    public function test_reviews_page_uses_google_profile_links_and_active_reviews_only(): void
    {
        config([
            'psfm.reputation.google_business_profile_url' => 'https://maps.app.goo.gl/psfm-test-profile',
            'psfm.reputation.google_review_request_url' => 'https://g.page/r/psfm-test-review',
        ]);

        Review::create([
            'title' => 'Published Client Feedback',
            'sort_description' => 'Approved operational support feedback.',
            'categories' => 'Google verified source path',
            'status' => 1,
        ]);

        Review::create([
            'title' => 'Draft Client Feedback',
            'sort_description' => 'Draft feedback should not be public.',
            'categories' => 'Draft',
            'status' => 0,
        ]);

        $response = $this->get(route('frontend_reviews_Index'));

        $response
            ->assertOk()
            ->assertSee('Google Business Profile', false)
            ->assertSee('https://maps.app.goo.gl/psfm-test-profile', false)
            ->assertSee('https://g.page/r/psfm-test-review', false)
            ->assertSee('Published Client Feedback', false)
            ->assertDontSee('Draft Client Feedback', false)
            ->assertSee('PSFM does not display invented ratings', false);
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
                'email' => 'info@premium-sa.com',
                'number' => '+966126969308',
                'wattsup_number' => '+966510502530',
                'address' => 'Al Faisaliyah, Jeddah, Saudi Arabia',
                'sort_descroption' => 'Premium Support Facility Management Ltd provides facility management, manpower supply, maintenance, and operational support services across Saudi Arabia.',
            ]
        );
    }

    private function ensureServicePages(): void
    {
        foreach ([
            'facilities-management' => [
                'title' => 'Facility Management Company in Saudi Arabia',
                'sort_description' => 'Structured facility management support for Saudi commercial, residential, hospitality, and industrial facilities.',
                'description' => '<p>PSFM supports facility management scope review, manpower coordination, supervision, safety-aware planning, and quotation support.</p>',
                'categories' => 'Facility Management',
                'image' => 'psfm-facility-management-technical-team.jpg',
                'meta_title' => 'Facility Management Company in Saudi Arabia | PSFM',
                'meta_description' => 'Facility management, manpower, cleaning, MEP, and maintenance support for Saudi Arabia.',
                'meta_keywords' => 'facility management Saudi Arabia, PSFM',
            ],
            'manpower-supply-services' => [
                'title' => 'Manpower Supply Services in Saudi Arabia',
                'sort_description' => 'Operational manpower supply planning for corporate, industrial, hospitality, and project requirements.',
                'description' => '<p>PSFM supports manpower requirement review, supervision planning, mobilization inputs, and quotation coordination.</p>',
                'categories' => 'Manpower Supply',
                'image' => 'psfm-manpower-supply-workers.jpg',
                'meta_title' => 'Manpower Supply Services in Saudi Arabia | PSFM',
                'meta_description' => 'Manpower supply, staffing coordination, supervision, and quotation support for Saudi Arabia.',
                'meta_keywords' => 'manpower supply Saudi Arabia, staffing support KSA, PSFM',
            ],
            'soft-services-housekeeping' => [
                'title' => 'Soft Services and Housekeeping in Saudi Arabia',
                'sort_description' => 'Cleaning, housekeeping, and soft services support for offices, facilities, hospitality, and residential compounds.',
                'description' => '<p>PSFM supports cleaning and housekeeping scope review, staffing plans, supervision, and service quotation inputs.</p>',
                'categories' => 'Soft Services',
                'image' => 'psfm-soft-services-housekeeping.jpg',
                'meta_title' => 'Soft Services and Housekeeping in Saudi Arabia | PSFM',
                'meta_description' => 'Soft services, housekeeping, cleaning manpower, supervision, and quotation support for Saudi facilities.',
                'meta_keywords' => 'soft services Saudi Arabia, housekeeping services KSA, PSFM',
            ],
        ] as $slug => $service) {
            Service::updateOrCreate(
                ['slug' => $slug],
                $service + ['status' => 1]
            );
        }
    }
}
