<?php

namespace App\Support;

use App\Models\ManagedSite;
use App\Models\ManagedSiteCheck;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectionException;
use Throwable;

class ManagedSiteHealthChecker
{
    public function check(ManagedSite $site): ManagedSiteCheck
    {
        $startedAt = microtime(true);

        $payload = [
            'checked_at' => now(),
            'homepage_ok' => false,
            'robots_ok' => false,
            'sitemap_ok' => false,
        ];

        try {
            $home = $this->get($site->canonical_url);
            $body = $home->body();

            $payload['http_status'] = $home->status();
            $payload['response_time_ms'] = (int) round((microtime(true) - $startedAt) * 1000);
            $payload['homepage_ok'] = $home->successful();
            $payload['detected_ga4_id'] = $this->detectGa4($body);
            $payload['detected_gtm_id'] = $this->detectGtm($body);
            $payload['canonical_detected'] = $this->detectCanonical($body);

            if ($site->robots_url) {
                $robots = $this->get($site->robots_url);
                $payload['robots_status'] = $robots->status();
                $payload['robots_ok'] = $robots->successful()
                    && Str::contains($robots->body(), $site->sitemap_url ?: 'sitemap.xml');
            }

            if ($site->sitemap_url) {
                $sitemap = $this->get($site->sitemap_url);
                $payload['sitemap_status'] = $sitemap->status();
                $payload['sitemap_ok'] = $sitemap->successful()
                    && Str::contains(Str::lower($sitemap->body()), ['<urlset', '<sitemapindex']);
            }
        } catch (Throwable $exception) {
            $payload['response_time_ms'] = (int) round((microtime(true) - $startedAt) * 1000);
            $payload['error_message'] = Str::limit($exception->getMessage(), 1000, '');
        }

        return $site->checks()->create($payload);
    }

    protected function get(?string $url)
    {
        try {
            return $this->request((string) $url, true);
        } catch (ConnectionException $exception) {
            if (!config('psfm.multi_site_monitor.relax_ssl_on_ca_failure') || !Str::contains($exception->getMessage(), 'cURL error 60')) {
                throw $exception;
            }

            return $this->request((string) $url, false);
        }
    }

    protected function request(string $url, bool $verify)
    {
        return Http::timeout(12)
            ->connectTimeout(6)
            ->withHeaders(['User-Agent' => 'PSFM Admin Site Health Monitor'])
            ->withOptions([
                'allow_redirects' => ['max' => 5, 'track_redirects' => true],
                'verify' => $verify,
            ])
            ->get($url);
    }

    protected function detectGa4(string $body): ?string
    {
        preg_match('/G-[A-Z0-9]{6,}/', $body, $matches);

        return $matches[0] ?? null;
    }

    protected function detectGtm(string $body): ?string
    {
        preg_match('/GTM-[A-Z0-9]+/', $body, $matches);

        return $matches[0] ?? null;
    }

    protected function detectCanonical(string $body): ?string
    {
        preg_match('/<link[^>]+rel=["\']canonical["\'][^>]+href=["\']([^"\']+)["\']/i', $body, $matches);

        return isset($matches[1]) ? Str::limit($matches[1], 255, '') : null;
    }
}
