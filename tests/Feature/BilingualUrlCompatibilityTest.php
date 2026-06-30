<?php

namespace Tests\Feature;

use App\Models\CareerOpening;
use Illuminate\Support\Str;
use Tests\TestCase;

class BilingualUrlCompatibilityTest extends TestCase
{
    public function test_en_path_redirects_to_existing_query_based_english_structure(): void
    {
        $this->get('/en')
            ->assertStatus(301)
            ->assertRedirect('/?lang=en');
    }

    public function test_ar_path_redirects_to_existing_query_based_arabic_structure(): void
    {
        $this->get('/ar')
            ->assertStatus(301)
            ->assertRedirect('/?lang=ar');
    }

    public function test_singular_terms_condition_redirects_to_canonical_policy_page(): void
    {
        $this->get('/terms-condition')
            ->assertStatus(301)
            ->assertRedirect('/terms-and-conditions');
    }

    public function test_legacy_wordpress_public_paths_redirect_to_current_public_pages(): void
    {
        foreach ([
            '/refund_returns' => '/payment-policy',
            '/refund_returns/' => '/payment-policy',
            '/category/furniture' => '/service',
            '/category/furniture/' => '/service',
            '/my-account' => '/contact',
            '/my-account/' => '/contact',
        ] as $legacyPath => $targetPath) {
            $this->get($legacyPath)
                ->assertStatus(301)
                ->assertRedirect($targetPath);
        }
    }

    public function test_arabic_policy_pages_render_localized_metadata_and_breadcrumbs(): void
    {
        foreach ([
            '/privacy-policy?lang=ar' => [
                'title' => 'سياسة الخصوصية لخدمات PSFM في السعودية',
                'description' => 'راجع سياسة الخصوصية لخدمات PSFM في إدارة المرافق وتوريد القوى العاملة والدعم الفني في المملكة العربية السعودية.',
                'canonical_path' => '/privacy-policy?lang=ar',
            ],
            '/terms-and-conditions?lang=ar' => [
                'title' => 'الشروط والأحكام | PSFM',
                'description' => 'راجع شروط وأحكام PSFM لاستخدام الموقع وطلبات الخدمة وعروض الأسعار والتواصل التجاري داخل المملكة العربية السعودية.',
                'canonical_path' => '/terms-and-conditions?lang=ar',
            ],
            '/payment-policy?lang=ar' => [
                'title' => 'سياسة الدفع لعروض خدمات PSFM في السعودية',
                'description' => 'راجع سياسة الدفع لدى PSFM لعروض الأسعار والتنسيق التجاري والفواتير وشروط التعاقد مع العملاء في المملكة العربية السعودية.',
                'canonical_path' => '/payment-policy?lang=ar',
            ],
        ] as $url => $expected) {
            $response = $this->get($url);

            $response->assertOk();
            $content = $response->getContent();

            $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);
            $this->assertStringContainsString('<title>' . $expected['title'] . '</title>', $content);
            $this->assertStringContainsString('name="description" content="' . $expected['description'] . '"', $content);
            $this->assertMatchesRegularExpression(
                '#rel="canonical" href="https?://[^"]+' . preg_quote($expected['canonical_path'], '#') . '"#',
                $content
            );
            $this->assertMatchesRegularExpression('#href="https?://[^"]+/\?lang=ar"#', $content);
        }
    }

    public function test_arabic_careers_page_keeps_conversion_links_localized(): void
    {
        $opening = CareerOpening::create([
            'title' => 'QA TEST - DO NOT PUBLISH Career Opening',
            'slug' => 'qa-test-career-opening-' . Str::lower(Str::random(8)),
            'department' => 'Operations',
            'location' => 'Jeddah',
            'employment_type' => 'Full Time',
            'experience_level' => 'Experienced',
            'summary' => 'QA-only career opening for localized link validation.',
            'responsibilities' => 'Support facility management operations.',
            'requirements' => 'Relevant facility management experience.',
            'status' => 1,
            'sort_order' => 999,
        ]);

        try {
            $response = $this->get('/careers?lang=ar');

            $response->assertOk();
            $content = $response->getContent();
            $openingSlug = preg_quote($opening->slug, '#');

            $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);
            $this->assertMatchesRegularExpression('#href="https?://[^"]+/\?lang=ar"#', $content);
            $this->assertMatchesRegularExpression('#href="https?://[^"]+/contact\?lang=ar"#', $content);
            $this->assertMatchesRegularExpression(
                '#href="https?://[^"]+/careers\?opening=' . $openingSlug . '(?:&amp;|&)lang=ar\#career-application"#',
                $content
            );
        } finally {
            $opening->delete();
        }
    }

    public function test_arabic_public_pages_keep_primary_navigation_links_localized(): void
    {
        $cases = [
            '/about?lang=ar' => [
                '/contact?lang=ar',
            ],
            '/contact?lang=ar' => [
                '/contact?purpose=quotation-readiness&lang=ar',
            ],
            '/service?lang=ar' => [
                '/contact?lang=ar',
                '/service/facilities-management?lang=ar',
                '/locations/facility-management-company-jeddah?lang=ar',
            ],
            '/service/facilities-management?lang=ar' => [
                '/service?lang=ar',
                '/contact?service=',
                '/service/manpower-supply-services?lang=ar',
                '/locations/facility-management-company-jeddah?lang=ar',
            ],
            '/locations?lang=ar' => [
                '/contact?lang=ar',
                '/locations/jeddah?lang=ar',
                '/service/facilities-management?lang=ar',
            ],
            '/industries?lang=ar' => [
                '/contact?lang=ar',
                '/service/facilities-management?lang=ar',
                '/locations/facility-management-company-jeddah?lang=ar',
                '/service-area/electrical-maintenance-services-saudi-arabia?lang=ar',
            ],
            '/faqs?lang=ar' => [],
            '/vendors-registration?lang=ar' => [
                '/contact?lang=ar',
            ],
        ];

        foreach ($cases as $url => $localizedPaths) {
            $response = $this->get($url);

            $response->assertOk();
            $content = $response->getContent();

            $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content, $url);
            $this->assertMatchesRegularExpression('#href="https?://[^"]+/\?lang=ar"#', $content, $url);

            foreach ($localizedPaths as $path) {
                $this->assertHtmlContainsLocalizedPath($content, $path, $url);
            }
        }
    }

    public function test_arabic_home_page_keeps_internal_links_localized(): void
    {
        $url = '/?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);

        foreach ([
            '/contact?lang=ar',
            '/rfq?lang=ar',
            '/service?lang=ar',
            '/service/facilities-management?lang=ar',
            '/service/manpower-supply-services?lang=ar',
            '/service/specialized-cleaning-services?lang=ar',
            '/service/maintenance-operation-services?lang=ar',
            '/locations/facility-management-company-jeddah?lang=ar',
            '/locations/facility-management-company-riyadh?lang=ar',
            '/service-area/soft-fm-services-saudi-arabia?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|blog|rfq|industries|clients|careers|about|vendors-registration|privacy-policy|terms-and-conditions|payment-policy)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic home page internal links should preserve lang=ar.');

        $bodyCtas = [];
        $crawler->filter('[data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$bodyCtas): void {
            $cta = (string) $node->attr('data-psfm-cta');

            if ($cta !== 'ai_quick_service') {
                $bodyCtas[] = $cta;
            }
        });

        $duplicateBodyCtas = collect($bodyCtas)
            ->countBy()
            ->filter(fn (int $count): bool => $count > 1)
            ->keys()
            ->values()
            ->all();

        $this->assertSame([], $duplicateBodyCtas, 'Arabic home page should not duplicate non-assistant CTA identifiers.');
    }

    public function test_arabic_blog_index_page_keeps_internal_links_localized(): void
    {
        $url = '/blog?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);
        $this->assertSame(1, substr_count(strtolower($content), '<h1'), 'Arabic service-area page should keep one H1.');
        $this->assertStringContainsString('<h1 class="breadcrumb-title">', $content, 'Arabic service-area H1 should be the visible breadcrumb hero title.');

        foreach ([
            '/?lang=ar',
            '/service?lang=ar',
            '/rfq?lang=ar',
            '/contact?lang=ar',
            '/locations/facility-management-company-jeddah?lang=ar',
            '/locations/manpower-supply-company-jeddah?lang=ar',
            '/locations/commercial-cleaning-services-jeddah?lang=ar',
            '/service/facilities-management?lang=ar',
            '/service/maintenance-operation-services?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|blog|rfq)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic blog index internal links should preserve lang=ar.');
    }

    public function test_arabic_locations_index_page_keeps_body_ctas_localized(): void
    {
        $url = '/locations?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);

        foreach ([
            '/?lang=ar',
            '/contact?lang=ar',
            '/locations/jeddah?lang=ar',
            '/locations/facility-management-company-jeddah?lang=ar',
            '/service/facilities-management?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|blog)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic locations index body CTAs should preserve lang=ar on internal links.');

        $bodyCtas = [];
        $crawler->filter('.seo-page [data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$bodyCtas): void {
            $bodyCtas[] = (string) $node->attr('data-psfm-cta');
        });

        $duplicateBodyCtas = collect($bodyCtas)
            ->countBy()
            ->filter(fn (int $count): bool => $count > 1)
            ->keys()
            ->values()
            ->all();

        $this->assertSame([], $duplicateBodyCtas, 'Arabic locations index body CTAs should use unique analytics identifiers.');
    }

    public function test_arabic_service_detail_page_keeps_body_ctas_localized(): void
    {
        $url = '/service/facilities-management?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);

        foreach ([
            '/?lang=ar',
            '/service?lang=ar',
            '/contact?service=',
            '/service/manpower-supply-services?lang=ar',
            '/locations/facility-management-company-jeddah?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|blog)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic service detail body CTAs should preserve lang=ar on internal links.');

        $bodyCtas = [];
        $crawler->filter('.seo-page [data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$bodyCtas): void {
            $bodyCtas[] = (string) $node->attr('data-psfm-cta');
        });

        $duplicateBodyCtas = collect($bodyCtas)
            ->countBy()
            ->filter(fn (int $count): bool => $count > 1)
            ->keys()
            ->values()
            ->all();

        $this->assertSame([], $duplicateBodyCtas, 'Arabic service detail body CTAs should use unique analytics identifiers.');
    }

    public function test_arabic_service_area_page_keeps_body_ctas_localized(): void
    {
        $url = '/service-area/warehouse-facility-management-services-saudi-arabia?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);

        foreach ([
            '/?lang=ar',
            '/service?lang=ar',
            '/contact?service=',
            '/locations/facility-management-company-jeddah?lang=ar',
            '/locations/facility-management-company-riyadh?lang=ar',
            '/locations/facility-management-company-dammam?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|service-area)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic service-area body CTAs should preserve lang=ar on internal links.');

        $bodyCtas = [];
        $crawler->filter('.seo-page [data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$bodyCtas): void {
            $bodyCtas[] = (string) $node->attr('data-psfm-cta');
        });

        $duplicateBodyCtas = collect($bodyCtas)
            ->countBy()
            ->filter(fn (int $count): bool => $count > 1)
            ->keys()
            ->values()
            ->all();

        $this->assertSame([], $duplicateBodyCtas, 'Arabic service-area body CTAs should use unique analytics identifiers.');
    }

    public function test_arabic_location_detail_page_keeps_body_ctas_localized(): void
    {
        $url = '/locations/facility-management-company-jeddah?lang=ar';
        $response = $this->get($url);

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('<html lang="ar" dir="rtl">', $content);

        foreach ([
            '/?lang=ar',
            '/locations?lang=ar',
            '/contact?lang=ar',
            '/service/facilities-management?lang=ar',
        ] as $localizedPath) {
            $this->assertHtmlContainsLocalizedPath($content, $localizedPath, $url);
        }

        $crawler = new \Symfony\Component\DomCrawler\Crawler($content);
        $unlocalizedInternalAnchors = [];

        $crawler->filter('a[href]')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$unlocalizedInternalAnchors): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $class = (string) $anchor->attr('class');

            if (
                str_contains($class, 'lang-switch')
                || str_contains($href, 'lang=en')
                || !preg_match('#^https?://[^/]+/(service|locations|contact|blog)#', $href)
            ) {
                return;
            }

            if (!str_contains($href, 'lang=ar')) {
                $unlocalizedInternalAnchors[] = $href;
            }
        });

        $this->assertSame([], $unlocalizedInternalAnchors, 'Arabic location detail body CTAs should preserve lang=ar on internal links.');

        $bodyCtas = [];
        $crawler->filter('.seo-page [data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$bodyCtas): void {
            $bodyCtas[] = (string) $node->attr('data-psfm-cta');
        });

        $duplicateBodyCtas = collect($bodyCtas)
            ->countBy()
            ->filter(fn (int $count): bool => $count > 1)
            ->keys()
            ->values()
            ->all();

        $this->assertSame([], $duplicateBodyCtas, 'Arabic location detail body CTAs should use unique analytics identifiers.');
    }

    private function assertHtmlContainsLocalizedPath(string $content, string $path, string $context): void
    {
        if (str_ends_with($path, '=')) {
            $this->assertMatchesRegularExpression(
                '#href="https?://[^"]+' . preg_quote($path, '#') . '[^"]*(?:&amp;|&)lang=ar#',
                $content,
                $context
            );

            return;
        }

        $escapedPath = str_replace('&', '&amp;', $path);
        $this->assertTrue(
            str_contains($content, $path) || str_contains($content, $escapedPath),
            $context . ' should include localized path ' . $path
        );
    }
}
