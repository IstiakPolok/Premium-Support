<?php

namespace Tests\Feature;

use App\Models\PaymentPolicy;
use App\Models\PrivacyPolicy;
use App\Models\TermsCondition;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FrontendCallClickTrackingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_active_frontend_tel_links_have_call_click_tracking_metadata(): void
    {
        $viewRoot = resource_path('views/frontend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $missing = [];
        $duplicateCtas = [];
        $ctaCounts = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePathForMatch = str_replace(['\\', '/'], '/', $relativePath);

            if (str_contains($relativePathForMatch, 'resources/views/frontend/layouts copy/')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            preg_match_all('/<a\\b[^>]*href="tel:[^"]*"[^>]*>/i', $content, $matches);

            foreach ($matches[0] ?? [] as $anchor) {
                if (!str_contains($anchor, 'data-psfm-event="call_click"') || !preg_match('/data-psfm-cta="([^"]+)"/', $anchor, $ctaMatch)) {
                    $missing[] = $relativePath . ' => ' . $anchor;
                    continue;
                }

                $ctaCounts[$ctaMatch[1]] = ($ctaCounts[$ctaMatch[1]] ?? 0) + 1;
            }
        }

        foreach ($ctaCounts as $cta => $count) {
            if ($count > 1) {
                $duplicateCtas[] = $cta;
            }
        }

        $this->assertSame([], $missing, 'Active frontend tel links must declare call_click and a stable data-psfm-cta.');
        $this->assertSame([], $duplicateCtas, 'Active frontend tel links must use unique data-psfm-cta values.');
    }

    public function test_active_frontend_tel_links_use_configured_phone_value(): void
    {
        $viewRoot = resource_path('views/frontend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $hardcoded = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePathForMatch = str_replace(['\\', '/'], '/', $relativePath);

            if (str_contains($relativePathForMatch, 'resources/views/frontend/layouts copy/')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            preg_match_all('/<a\\b[^>]*href="tel:\\+966126969308"[^>]*>/i', $content, $matches);

            foreach ($matches[0] ?? [] as $anchor) {
                $hardcoded[] = $relativePath . ' => ' . $anchor;
            }
        }

        $this->assertSame([], $hardcoded, 'Active frontend tel anchors should use config or the shared contact array, not hardcoded phone hrefs.');
    }

    public function test_active_frontend_tracked_ctas_have_stable_cta_metadata(): void
    {
        $viewRoot = resource_path('views/frontend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $missing = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePathForMatch = str_replace(['\\', '/'], '/', $relativePath);

            if (str_contains($relativePathForMatch, 'resources/views/frontend/layouts copy/')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            preg_match_all('/<(?:a|button)\\b[^>]*data-psfm-event="[^"]+"[^>]*>/i', $content, $matches);

            foreach ($matches[0] ?? [] as $tag) {
                if (!str_contains($tag, 'data-psfm-cta=') && !str_contains($tag, 'data-psfm-track-only="1"')) {
                    $missing[] = $relativePath . ' => ' . $tag;
                }
            }
        }

        $this->assertSame([], $missing, 'Tracked frontend CTAs must declare stable data-psfm-cta metadata.');
    }

    public function test_key_public_pages_render_clean_call_links(): void
    {
        foreach ([
            '/',
            '/contact',
            '/vendors-registration',
            '/blog',
            '/service/facility-management',
            '/locations/facility-management-company-jeddah',
            '/privacy-policy',
            '/terms-and-conditions',
            '/payment-policy',
            '/?lang=ar',
            '/?lang=en',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            $this->assertStringContainsString('href="tel:+966126969308"', $html, $uri . ' should render approved tel links.');
            $this->assertStringNotContainsString('href="tel:+966126969308" target="_blank"', $html, $uri . ' phone links must not open a new tab.');
            $this->assertDoesNotMatchRegularExpression('/<a\b[^>]*href="tel:\+966126969308"[^>]*target="_blank"[^>]*>/i', $html, $uri . ' phone links must not open a new tab.');
            $this->assertStringNotContainsString('href="tel://', $html, $uri . ' must not render browser-style tel URLs.');
            $this->assertStringContainsString('https://wa.me/966510502530', $html, $uri . ' should keep the approved WhatsApp link.');
            $this->assertStringContainsString('info@premium-sa.com', $html, $uri . ' should keep the primary public email visible.');
            $this->assertStringContainsString('info@psfm-sa.com', $html, $uri . ' should keep the secondary public email visible.');
            $this->assertStringNotContainsString('sales@premium-sa.com', $html, $uri . ' must not expose backend-only sales email.');
            $this->assertStringNotContainsString('+880', $html, $uri . ' must not expose non-KSA legacy phone prefixes.');
            $this->assertStringNotContainsString('+966 12 616 8520', $html, $uri . ' must not expose the old support phone.');
            $this->assertStringNotContainsString('+966126168520', $html, $uri . ' must not expose the old compact support phone.');
            $this->assertStringNotContainsString('info@ps-fm.com', $html, $uri . ' must not expose the old policy email.');
            $this->assertStringNotContainsString('Draft SEO guide', $html, $uri . ' must not expose draft blog wording.');
            $this->assertStringNotContainsString('AppUpNext', $html, $uri . ' must not expose old developer credit.');
            $this->assertStringNotContainsString('APPUPNEXT', $html, $uri . ' must not expose old developer credit.');
            $this->assertStringNotContainsString('Developed by', $html, $uri . ' must not expose public developer credit.');
            $this->assertStringNotContainsString('Powered by', $html, $uri . ' must not expose public powered-by credit.');
            $this->assertStringNotContainsString('24/7 Support : +966 12 616 8520', $html, $uri . ' must use approved support wording only.');
            $this->assertDoesNotMatchRegularExpression('/<a\b[^>]*href=("|\')\s*(#|javascript:[^"\']*|)\s*\1/i', $html, $uri . ' must not render placeholder or javascript links.');
            $this->assertDoesNotMatchRegularExpression('/<li\b[^>]*>\s*<\/li>/i', $html, $uri . ' must not render empty list bullets.');
        }
    }

    public function test_project_index_fallback_ctas_have_tracking_metadata(): void
    {
        $response = $this->get('/project?lang=ar');

        $response->assertOk();

        $crawler = new \Symfony\Component\DomCrawler\Crawler($response->getContent());
        $missing = [];
        $ctaValues = [];

        $crawler->filter('.psfm-project-card a[href*="/contact"], .psfm-project-support-actions a')->each(function (\Symfony\Component\DomCrawler\Crawler $anchor) use (&$missing, &$ctaValues): void {
            $href = html_entity_decode((string) $anchor->attr('href'));
            $event = (string) $anchor->attr('data-psfm-event');
            $cta = (string) $anchor->attr('data-psfm-cta');

            if ($event === '' || $cta === '') {
                $missing[] = $href;

                return;
            }

            $ctaValues[] = $cta;
        });

        $this->assertSame([], $missing, 'Project index conversion links should declare tracking event and CTA metadata.');
        $this->assertContains('project_index_support_quote', $ctaValues);
        $this->assertContains('project_index_support_whatsapp', $ctaValues);
        $this->assertSame($ctaValues, array_values(array_unique($ctaValues)), 'Project index CTA identifiers should be unique.');
    }

    public function test_contact_page_source_does_not_keep_legacy_template_form_copy(): void
    {
        $content = (string) file_get_contents(resource_path('views/frontend/pages/contact.blade.php'));

        $this->assertStringContainsString("@include('frontend.component.contact-form')", $content);
        $this->assertStringNotContainsString('live.themewild.com/spacex', $content);
        $this->assertStringNotContainsString('Your Name', $content);
        $this->assertStringNotContainsString('Your Email', $content);
        $this->assertStringNotContainsString('Your Subject', $content);
        $this->assertStringNotContainsString('Write Your Message', $content);
        $this->assertStringNotContainsString('form-messege', $content);
    }

    public function test_legacy_copied_frontend_layouts_are_not_kept_as_public_sources(): void
    {
        $this->assertDirectoryDoesNotExist(
            resource_path('views/frontend/layouts copy'),
            'Inactive copied frontend layouts must not remain in source because they carry placeholder links and stale template markup.'
        );
    }

    public function test_legacy_source_backup_and_copy_files_are_not_kept_in_public_code_paths(): void
    {
        $this->assertFileDoesNotExist(
            app_path('Providers/AppServiceProvider.php.bak-20260422-https'),
            'Legacy PHP backup files must not remain in active application source paths.'
        );

        $this->assertFileDoesNotExist(
            resource_path('views/vendor/mail/html/message.blade copy.php'),
            'Copied Blade templates must not remain in active public rendering source paths.'
        );
    }

    public function test_public_layout_keeps_tel_links_as_normal_navigation_without_copy_or_toast_behavior(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();

        $this->assertStringContainsString('href="tel:+966126969308"', $html);
        $this->assertStringNotContainsString('closest(\'a[href^="tel:"]\')', $html);
        $this->assertStringNotContainsString('navigator.clipboard.writeText', $html);
        $this->assertStringNotContainsString('Phone number copied:', $html);
        $this->assertStringNotContainsString('psfm-desktop-call-toast', $html);
    }

    public function test_public_policy_pages_do_not_expose_internal_workflow_language(): void
    {
        $blockedPhrases = [
            'approved administrative workflows',
            'internal lead tracking',
            'internal email notifications',
            'admin review tools',
            'admin integrations',
            'shared internally with relevant teams',
            'Laravel session identifiers',
            'CSRF protection tokens',
            'server-side through approved AI configuration',
            'AI configuration',
            'CRM, and communication workflows',
            'إجراءات الإدارة الداخلية',
            'التتبع الداخلي للعملاء المحتملين',
            'إشعارات بريد إلكتروني داخلية',
            'أدوات مراجعة إدارية',
            'تكاملات لوحة الإدارة',
            'معرفات جلسات Laravel',
            'رموز حماية CSRF',
            'إعدادات الذكاء الاصطناعي المعتمدة',
            'أنظمة إدارة علاقات العملاء',
        ];

        foreach ([
            '/privacy-policy',
            '/privacy-policy?lang=en',
            '/privacy-policy?lang=ar',
            '/terms-and-conditions',
            '/terms-and-conditions?lang=en',
            '/terms-and-conditions?lang=ar',
            '/payment-policy',
            '/payment-policy?lang=en',
            '/payment-policy?lang=ar',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            foreach ($blockedPhrases as $phrase) {
                $this->assertStringNotContainsString($phrase, $html, $uri . ' must keep policy copy client-facing.');
            }
        }
    }

    public function test_public_policy_pages_keep_contact_ctas_readable_and_payment_guidance_official(): void
    {
        foreach ([
            '/privacy-policy',
            '/privacy-policy?lang=ar',
            '/terms-and-conditions',
            '/terms-and-conditions?lang=ar',
            '/payment-policy',
            '/payment-policy?lang=ar',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            $this->assertStringContainsString('<bdi dir="ltr">info@premium-sa.com</bdi>', $html, $uri . ' should isolate email CTA text for English and Arabic layouts.');
            $this->assertStringContainsString('<bdi dir="ltr">+966 12 696 9308</bdi>', $html, $uri . ' should isolate phone CTA text for English and Arabic layouts.');
        }

        $this->get('/payment-policy?lang=en')
            ->assertOk()
            ->assertSee('Official Payment Instructions', false)
            ->assertSee('PSFM does not ask clients to share card details through public website forms or informal social messages.', false);

        $this->get('/payment-policy?lang=ar')
            ->assertOk()
            ->assertSee('تعليمات الدفع الرسمية', false)
            ->assertSee('لا تطلب PSFM من العملاء مشاركة بيانات البطاقات عبر نماذج الموقع العامة أو الرسائل الاجتماعية غير الرسمية.', false);
    }

    public function test_public_policy_pages_render_from_fallback_content_when_database_rows_are_missing(): void
    {
        PrivacyPolicy::query()->delete();
        TermsCondition::query()->delete();
        PaymentPolicy::query()->delete();

        $this->get('/privacy-policy?lang=en')
            ->assertOk()
            ->assertSee('Privacy and Cookie Policy for Premium Support Facility Management Ltd', false);

        $this->get('/terms-and-conditions?lang=en')
            ->assertOk()
            ->assertSee('Terms & Conditions for PSFM Website and Service Enquiries', false);

        $this->get('/payment-policy?lang=en')
            ->assertOk()
            ->assertSee('Payment Policy for PSFM Services', false);
    }

    public function test_public_policy_pages_suppress_legacy_placeholder_descriptions_when_config_copy_is_unavailable(): void
    {
        config([
            'psfm_policies.privacy' => null,
            'psfm_policies.privacy_en' => null,
            'psfm_policies.privacy_ar' => null,
            'psfm_policies.terms' => null,
            'psfm_policies.terms_en' => null,
            'psfm_policies.terms_ar' => null,
            'psfm_policies.payment' => null,
            'psfm_policies.payment_en' => null,
            'psfm_policies.payment_ar' => null,
        ]);

        PrivacyPolicy::query()->delete();
        TermsCondition::query()->delete();
        PaymentPolicy::query()->delete();

        PrivacyPolicy::create([
            'title' => 'title',
            'description' => 'privacy policy',
            'status' => '1',
        ]);

        TermsCondition::create([
            'title' => 'title',
            'description' => 'terms condition',
            'status' => '1',
        ]);

        PaymentPolicy::create([
            'title' => 'title',
            'description' => 'description',
            'status' => '1',
        ]);

        $cases = [
            '/privacy-policy?lang=en' => [
                'expected' => 'Information We Handle',
                'placeholder' => 'privacy policy',
            ],
            '/privacy-policy?lang=ar' => [
                'expected' => 'المعلومات التي نتعامل معها',
                'placeholder' => 'privacy policy',
            ],
            '/terms-and-conditions?lang=en' => [
                'expected' => 'Website Use',
                'placeholder' => 'terms condition',
            ],
            '/terms-and-conditions?lang=ar' => [
                'expected' => 'استخدام الموقع',
                'placeholder' => 'terms condition',
            ],
            '/payment-policy?lang=en' => [
                'expected' => 'Official Payment Instructions',
                'placeholder' => 'description',
            ],
            '/payment-policy?lang=ar' => [
                'expected' => 'تعليمات الدفع الرسمية',
                'placeholder' => 'description',
            ],
        ];

        foreach ($cases as $uri => $expectation) {
            $response = $this->get($uri);

            $response
                ->assertOk()
                ->assertSee($expectation['expected'], false);

            $crawler = new \Symfony\Component\DomCrawler\Crawler($response->getContent());
            $policyContent = trim($crawler->filter('.policy-content')->text(''));

            $this->assertNotSame(
                $expectation['placeholder'],
                \Illuminate\Support\Str::lower($policyContent),
                $uri . ' must not render the legacy placeholder as the public policy body.'
            );
        }
    }

    public function test_public_footer_displays_brand_ownership_protection_copy(): void
    {
        foreach ([
            '/' => [
                'rights' => 'All rights reserved.',
                'brand' => 'PSFM brand, website content, service descriptions, and media are protected business assets and may not be copied or reused without written approval.',
            ],
            '/?lang=ar' => [
                'rights' => 'جميع الحقوق محفوظة.',
                'brand' => 'علامة PSFM ومحتوى الموقع ووصف الخدمات والمواد المرئية أصول تجارية محمية ولا يجوز نسخها أو إعادة استخدامها دون موافقة كتابية.',
            ],
        ] as $uri => $expected) {
            $response = $this->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            $this->assertStringContainsString($expected['rights'], $html, $uri . ' should keep the existing rights-reserved footer copy.');
            $this->assertStringContainsString($expected['brand'], $html, $uri . ' should display PSFM brand ownership protection copy.');
        }
    }

    public function test_public_whatsapp_links_use_approved_number_and_safe_new_tab_attributes(): void
    {
        foreach ([
            '/',
            '/about',
            '/careers',
            '/contact',
            '/vendors-registration',
            '/service/facilities-management',
            '/locations',
            '/?lang=ar',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            $this->assertStringContainsString('https://wa.me/966510502530', $html, $uri . ' should keep the approved WhatsApp number.');
            $this->assertStringNotContainsString('https://wa.me/966510502530?text=', $html, $uri . ' should not render public WhatsApp links with prefilled query text.');
            $this->assertDoesNotMatchRegularExpression('/<a\b(?=[^>]*href="https:\/\/wa\.me\/966510502530")(?=[^>]*target="_blank")(?![^>]*rel="[^"]*noopener[^"]*noreferrer)(?![^>]*rel="[^"]*noreferrer[^"]*noopener)[^>]*>/i', $html, $uri . ' WhatsApp links opening a new tab must include noopener noreferrer.');
        }
    }

    public function test_homepage_decision_support_whatsapp_ctas_use_shared_contact_number(): void
    {
        config([
            'psfm.contact.whatsapp_href' => '966599999999',
            'psfm.contact.whatsapp_display' => '+966 59 999 9999',
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();

        foreach (['trust_whatsapp', 'home_review_confidence_whatsapp'] as $cta) {
            $this->assertMatchesRegularExpression(
                '/<a\b(?=[^>]*href="https:\/\/wa\.me\/966599999999")(?=[^>]*data-psfm-cta="' . $cta . '")/i',
                $html,
                $cta . ' should use the shared configured WhatsApp number.'
            );
        }
    }

    public function test_frontend_blank_target_links_use_safe_rel_attributes(): void
    {
        $viewRoot = resource_path('views/frontend');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewRoot));
        $unsafe = [];

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePathForMatch = str_replace(['\\', '/'], '/', $relativePath);

            if (str_contains($relativePathForMatch, 'resources/views/frontend/layouts copy/')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());

            preg_match_all('/<a\b[^>]*target="([^"]*)"[^>]*>/i', $content, $matches);

            foreach ($matches[0] ?? [] as $anchor) {
                if (!str_contains($anchor, 'target="_blank"')) {
                    continue;
                }

                preg_match('/\brel="([^"]*)"/i', $anchor, $relMatch);
                $rel = $relMatch[1] ?? '';

                if (!str_contains($rel, 'noopener') || !str_contains($rel, 'noreferrer')) {
                    $unsafe[] = $relativePath . ' => ' . $anchor;
                }
            }
        }

        $this->assertSame([], $unsafe, 'Frontend links opening a new tab must include safe rel attributes.');
    }

    public function test_contact_page_keeps_customer_service_note_separate_from_phone_number(): void
    {
        foreach ([
            '/contact',
            '/contact?lang=ar',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();
            $expectedSupportCopy = str_contains($uri, 'lang=ar')
                ? 'خدمة العملاء على مدار الساعة'
                : '24/7 Customer Service';

            $this->assertMatchesRegularExpression(
                '/<p class="psfm-phone-support-stack">.*?href="tel:\+966126969308".*?\+966 12 696 9308.*?<\/p>/s',
                $html,
                $uri . ' should keep the phone number inside the phone stack.'
            );

            preg_match('/<p class="psfm-phone-support-stack">(.*?)<\/p>/s', $html, $phoneStackMatch);
            $this->assertNotEmpty($phoneStackMatch[1] ?? '', $uri . ' should render a phone stack block.');
            $this->assertStringNotContainsString('24/7 Customer Service', $phoneStackMatch[1], $uri . ' should not place English support copy beside the phone number.');
            $this->assertStringNotContainsString('خدمة العملاء على مدار الساعة', $phoneStackMatch[1], $uri . ' should not place Arabic support copy beside the phone number.');
            $this->assertStringNotContainsString('fa-headset', $phoneStackMatch[1], $uri . ' should not place the support icon inside the phone number block.');

            $phoneStackPosition = strpos($html, 'class="psfm-phone-support-stack"');
            $supportNotePosition = strpos($html, 'class="contact-info psfm-contact-support-final" role="note"');
            $whatsappPosition = strpos($html, 'data-psfm-cta="contact_details_whatsapp"');
            $nextContactInfoPosition = strpos($html, '<div class="contact-info">', $supportNotePosition + 1);

            $this->assertNotFalse($supportNotePosition, $uri . ' should render the support copy as a standalone note.');
            $this->assertNotFalse($nextContactInfoPosition, $uri . ' should keep a contact row after the standalone support note.');
            $this->assertLessThan($supportNotePosition, $phoneStackPosition, $uri . ' should place the support note below the phone card.');
            $this->assertLessThan($whatsappPosition, $supportNotePosition, $uri . ' should keep the support note before the WhatsApp card.');
            $this->assertLessThan($whatsappPosition, $nextContactInfoPosition, $uri . ' should keep the next contact row as WhatsApp.');
            $this->assertStringContainsString($expectedSupportCopy, $html, $uri . ' should display the localized support copy.');
            $this->assertStringContainsString('class="psfm-contact-support-copy"', $html, $uri . ' should render support copy as text inside the standalone contact row.');
            $this->assertStringContainsString('class="contact-info-icon psfm-contact-support-icon"', $html, $uri . ' should style the standalone support icon separately from the phone icon.');
            $this->assertStringNotContainsString('d-inline-flex align-items-center gap-1"><i class="fas fa-headset"', $html, $uri . ' should not use the old inline support layout.');

            $supportNoteHtml = substr($html, $supportNotePosition, $nextContactInfoPosition - $supportNotePosition);
            $this->assertNotEmpty($supportNoteHtml, $uri . ' should render a bounded standalone support note block.');
            $this->assertStringNotContainsString('<a ', $supportNoteHtml, $uri . ' should keep the support note as text only.');
            $this->assertStringNotContainsString('tel:', $supportNoteHtml, $uri . ' should not repeat the phone link in the support note.');
            $this->assertStringNotContainsString('+966 12 696 9308', $supportNoteHtml, $uri . ' should not repeat the phone number in the support note.');
        }
    }

    public function test_customer_service_note_is_standalone_across_public_contact_blocks(): void
    {
        foreach ([
            '/',
            '/?lang=ar',
            '/vendors-registration',
            '/service/facilities-management',
            '/locations',
            '/locations/facility-management-company-jeddah',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();
            $body = preg_replace('/^.*<body[^>]*>/is', '', $html) ?? $html;
            $crawler = new \Symfony\Component\DomCrawler\Crawler($html);
            $phoneStacks = $crawler->filter('.psfm-phone-support-stack');

            $this->assertGreaterThan(0, $phoneStacks->count(), $uri . ' should render at least one public phone stack.');
            $this->assertStringNotContainsString('psfm-contact-channel-stack', $body, $uri . ' must not group the support note in the phone cluster.');
            $this->assertStringNotContainsString('psfm-contact-support-line psfm-contact-support-line-standalone', $body, $uri . ' must not render the old inline support class.');

            $phoneStacks->each(function (\Symfony\Component\DomCrawler\Crawler $stack) use ($uri): void {
                $stackText = $stack->text('');

                $this->assertStringContainsString('+966 12 696 9308', $stackText, $uri . ' should keep the approved phone number visible.');
                $this->assertStringNotContainsString('24/7 Customer Service', $stackText, $uri . ' should not place English support copy inside the phone stack.');
                $this->assertStringNotContainsString('خدمة العملاء على مدار الساعة', $stackText, $uri . ' should not place Arabic support copy inside the phone stack.');
                $this->assertSame(0, $stack->filter('.fa-headset')->count(), $uri . ' should not place a support icon inside the phone stack.');
            });

            $standaloneSupport = $crawler->filter('.psfm-contact-support-final, .psfm-contact-support-standalone');
            $this->assertGreaterThan(0, $standaloneSupport->count(), $uri . ' should render the customer-service note as a separate row.');

            $standaloneSupport->each(function (\Symfony\Component\DomCrawler\Crawler $support) use ($uri): void {
                $supportText = $support->text('');

                $this->assertThat(
                    $supportText,
                    $this->logicalOr(
                        $this->stringContains('24/7 Customer Service'),
                        $this->stringContains('خدمة العملاء على مدار الساعة')
                    ),
                    $uri . ' should display localized support copy in the standalone row.'
                );
                $this->assertSame(0, $support->filter('a[href^="tel:"]')->count(), $uri . ' support note should not repeat the phone link.');
            });
        }
    }
}
