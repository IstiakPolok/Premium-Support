<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendCallClickTrackingTest extends TestCase
{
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
            $this->assertDoesNotMatchRegularExpression('/<li\b[^>]*>\s*<\/li>/i', $html, $uri . ' must not render empty list bullets.');
        }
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

                if (!str_contains($rel, 'noopener') || (!str_contains($rel, 'noreferrer') && !str_contains($rel, 'nofollow'))) {
                    $unsafe[] = $relativePath . ' => ' . $anchor;
                }
            }
        }

        $this->assertSame([], $unsafe, 'Frontend links opening a new tab must include safe rel attributes.');
    }

    public function test_public_support_copy_uses_stacked_contact_layout(): void
    {
        foreach ([
            '/',
            '/contact',
            '/?lang=ar',
            '/vendors-registration',
            '/service/facilities-management',
            '/locations',
            '/locations/jeddah/facility-management',
        ] as $uri) {
            $response = $this->followingRedirects()->get($uri);
            $response->assertOk();

            $html = $response->getContent();

            $this->assertStringContainsString('psfm-phone-support-stack', $html, $uri . ' should stack phone and support text.');
            $this->assertStringContainsString('psfm-contact-support-line', $html, $uri . ' should render support text as its own line.');
            $this->assertStringNotContainsString('d-inline-flex align-items-center gap-1"><i class="fas fa-headset"', $html, $uri . ' should not use the old inline support layout.');
        }
    }
}
