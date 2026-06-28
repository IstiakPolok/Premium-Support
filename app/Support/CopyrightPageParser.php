<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CopyrightPageParser
{
    public function fetch(string $url): array
    {
        $url = $this->normalizeUrl($url);

        $response = Http::accept('text/html,application/xhtml+xml')
            ->withHeaders([
                'User-Agent' => 'PSFM-Copyright-Monitor/1.0 (+https://www.premium-sa.com)',
            ])
            ->timeout((int) config('copyright_monitor.request_timeout', 12))
            ->get($url);

        if (!$response->successful()) {
            throw new \RuntimeException("Unable to fetch {$url}. HTTP status: {$response->status()}");
        }

        return $this->parse($url, $response->body());
    }

    public function parse(string $url, string $html): array
    {
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $title = $this->firstText($xpath, '//title');
        $metaDescription = $this->metaContent($xpath, 'description');
        $headings = $this->texts($xpath, '//h1|//h2|//h3|//h4|//h5|//h6');
        $paragraphs = $this->texts($xpath, '//p|//li');
        $ctas = $this->texts($xpath, '//a|//button|//input[@type="submit"]');
        $links = $this->attributes($xpath, '//a[@href]', 'href');
        $imageAlts = $this->attributes($xpath, '//img[@alt]', 'alt');
        $structure = $this->structure($xpath);

        return [
            'url' => $url,
            'title' => $title,
            'meta_description' => $metaDescription,
            'headings' => $headings,
            'paragraphs' => $paragraphs,
            'ctas' => $ctas,
            'links' => $links,
            'image_alt_text' => $imageAlts,
            'structure' => $structure,
            'content_text' => $this->cleanText(implode(' ', array_merge([$title, $metaDescription], $headings, $paragraphs, $ctas, $imageAlts))),
        ];
    }

    private function normalizeUrl(string $url): string
    {
        $url = trim($url);

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return $url;
    }

    private function firstText(\DOMXPath $xpath, string $query): string
    {
        $nodes = $xpath->query($query);

        return $nodes && $nodes->length > 0 ? $this->cleanText($nodes->item(0)?->textContent ?? '') : '';
    }

    private function texts(\DOMXPath $xpath, string $query): array
    {
        $items = [];

        foreach ($xpath->query($query) ?: [] as $node) {
            $text = $this->cleanText($node->textContent ?? '');

            if ($text !== '' && Str::length($text) >= 3) {
                $items[] = Str::limit($text, 500, '');
            }
        }

        return array_values(array_unique($items));
    }

    private function attributes(\DOMXPath $xpath, string $query, string $attribute): array
    {
        $items = [];

        foreach ($xpath->query($query) ?: [] as $node) {
            if (!$node instanceof \DOMElement) {
                continue;
            }

            $value = $this->cleanText($node->getAttribute($attribute));

            if ($value !== '' && !Str::startsWith(Str::lower($value), ['javascript:', '#'])) {
                $items[] = Str::limit($value, 500, '');
            }
        }

        return array_values(array_unique($items));
    }

    private function metaContent(\DOMXPath $xpath, string $name): string
    {
        $nodes = $xpath->query("//meta[translate(@name, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz')='{$name}']/@content");

        return $nodes && $nodes->length > 0 ? $this->cleanText($nodes->item(0)?->nodeValue ?? '') : '';
    }

    private function structure(\DOMXPath $xpath): array
    {
        $structure = [];

        foreach ($xpath->query('//body//*[self::header or self::nav or self::main or self::section or self::article or self::h1 or self::h2 or self::h3 or self::p or self::ul or self::ol or self::form or self::footer or self::a or self::button or self::img]') ?: [] as $node) {
            $structure[] = strtolower($node->nodeName);

            if (count($structure) >= 120) {
                break;
            }
        }

        return $structure;
    }

    private function cleanText(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }
}
