<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PublicSeoTitleAuditService
{
    public function audit(string $sitemapUrl, int $limit = 0, int $minLength = 25, int $maxLength = 68, bool $insecure = false): array
    {
        $urls = $this->collectUrls($sitemapUrl, $insecure);

        if ($limit > 0) {
            $urls = array_slice($urls, 0, $limit);
        }

        $pages = [];

        foreach ($urls as $url) {
            $pages[] = $this->inspectPage($url, $minLength, $maxLength, $insecure);
        }

        return $this->summarize($pages);
    }

    private function collectUrls(string $sitemapUrl, bool $insecure): array
    {
        $request = Http::timeout(30);

        if ($insecure) {
            $request = $request->withoutVerifying();
        }

        $response = $request->get($sitemapUrl);

        if (!$response->ok()) {
            throw new \RuntimeException("Unable to fetch sitemap: {$sitemapUrl}");
        }

        $xml = @simplexml_load_string($response->body());

        if (!$xml) {
            throw new \RuntimeException("Unable to parse sitemap XML: {$sitemapUrl}");
        }

        $urls = [];
        $rootName = $xml->getName();

        if ($rootName === 'sitemapindex') {
            foreach ($xml->sitemap as $sitemap) {
                $childUrl = trim((string) $sitemap->loc);

                if ($childUrl !== '') {
                    $urls = array_merge($urls, $this->collectUrls($childUrl, $insecure));
                }
            }
        }

        if ($rootName === 'urlset') {
            foreach ($xml->url as $entry) {
                $loc = trim((string) $entry->loc);

                if ($loc !== '') {
                    $urls[] = $loc;
                }
            }
        }

        return array_values(array_unique($urls));
    }

    private function inspectPage(string $url, int $minLength, int $maxLength, bool $insecure): array
    {
        $result = [
            'url' => $url,
            'locale' => $this->detectLocale($url),
            'status' => null,
            'title' => '',
            'og_title' => '',
            'twitter_title' => '',
            'missing_title' => false,
            'short_title' => false,
            'long_title' => false,
            'social_mismatch' => false,
            'error' => null,
        ];

        try {
            $request = Http::timeout(30);

            if ($insecure) {
                $request = $request->withoutVerifying();
            }

            $response = $request->get($url);
            $result['status'] = $response->status();

            if (!$response->ok()) {
                $result['error'] = 'HTTP ' . $response->status();

                return $result;
            }

            $html = $response->body();
            $title = $this->extractTagContent($html, 'title');
            $ogTitle = $this->extractMetaContent($html, 'property', 'og:title');
            $twitterTitle = $this->extractMetaContent($html, 'name', 'twitter:title');

            $result['title'] = $title;
            $result['og_title'] = $ogTitle;
            $result['twitter_title'] = $twitterTitle;
            $result['missing_title'] = $title === '';
            $result['short_title'] = $title !== '' && Str::length($title) < $minLength;
            $result['long_title'] = $title !== '' && Str::length($title) > $maxLength;
            $result['social_mismatch'] = $title !== ''
                && (($ogTitle !== '' && $ogTitle !== $title) || ($twitterTitle !== '' && $twitterTitle !== $title));
        } catch (\Throwable $exception) {
            $result['error'] = $exception->getMessage();
        }

        return $result;
    }

    private function summarize(array $pages): array
    {
        $duplicateGroups = collect($pages)
            ->filter(fn (array $page) => $page['title'] !== '')
            ->groupBy(fn (array $page) => $page['locale'] . '|' . $page['title'])
            ->filter(fn ($group) => $group->count() > 1)
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'locale' => $first['locale'],
                    'title' => $first['title'],
                    'count' => $group->count(),
                    'urls' => $group->pluck('url')->values()->all(),
                ];
            })
            ->values()
            ->all();

        return [
            'checked' => count($pages),
            'pages' => $pages,
            'duplicates' => $duplicateGroups,
            'missing' => array_values(array_filter($pages, fn (array $page) => $page['missing_title'])),
            'short' => array_values(array_filter($pages, fn (array $page) => $page['short_title'])),
            'long' => array_values(array_filter($pages, fn (array $page) => $page['long_title'])),
            'social_mismatches' => array_values(array_filter($pages, fn (array $page) => $page['social_mismatch'])),
            'errors' => array_values(array_filter($pages, fn (array $page) => !empty($page['error']))),
        ];
    }

    private function detectLocale(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '';
        $query = parse_url($url, PHP_URL_QUERY) ?: '';

        if (Str::contains($query, 'lang=ar') || Str::startsWith($path, '/ar/')) {
            return 'ar';
        }

        return 'en';
    }

    private function extractTagContent(string $html, string $tag): string
    {
        if (preg_match('/<' . preg_quote($tag, '/') . '[^>]*>(.*?)<\/' . preg_quote($tag, '/') . '>/is', $html, $matches)) {
            return $this->cleanText($matches[1]);
        }

        return '';
    }

    private function extractMetaContent(string $html, string $attribute, string $value): string
    {
        $quotedValue = preg_quote($value, '/');
        $quotedAttribute = preg_quote($attribute, '/');
        $pattern = '/<meta\b(?=[^>]*\b' . $quotedAttribute . '=["\']' . $quotedValue . '["\'])(?=[^>]*\bcontent=["\']([^"\']*)["\'])[^>]*>/is';

        if (preg_match($pattern, $html, $matches)) {
            return $this->cleanText($matches[1]);
        }

        return '';
    }

    private function cleanText(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5)));
    }
}
