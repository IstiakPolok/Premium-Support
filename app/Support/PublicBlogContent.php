<?php

namespace App\Support;

class PublicBlogContent
{
    public static function stripAdminReviewMarkers(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $patterns = [
            '/<p[^>]*>\s*<strong>\s*Draft\s+for\s+admin\s+review:\s*<\/strong>.*?<\/p>\s*/isu',
            '/<p[^>]*>\s*<strong>\s*Admin\s+review:\s*<\/strong>.*?<\/p>\s*/isu',
            '/\bDraft\s+for\s+admin\s+review:\s*This\s+PSFM\s+article.*?(?:added\s+later\.|publishing\.)\s*/isu',
        ];

        return trim(preg_replace($patterns, '', $html));
    }

    public static function publicSummary(?string $summary): ?string
    {
        if ($summary === null || trim($summary) === '') {
            return $summary;
        }

        $summary = self::rewriteEnglishSeoTemplate($summary);
        $summary = self::rewriteArabicSeoTemplate($summary);
        $summary = preg_replace('/\bprepared\s+as\s+a\s+Saudi-focused\s+SEO\s+draft\b/iu', 'developed for Saudi market service planning', $summary);
        $summary = preg_replace('/\bprepared\s+for\b/iu', 'designed for', $summary);
        $summary = preg_replace('/\bdraft\/noindex\b/iu', 'reviewed', $summary);
        $summary = preg_replace('/\bDraft\s+SEO\s+guide\b/iu', 'Professional guide', $summary);
        $summary = preg_replace('/\bSEO\s+guide\b/iu', 'Professional guide', $summary);
        $summary = preg_replace('/\bSEO\s+draft\b/iu', 'PSFM service insight', $summary);
        $summary = preg_replace('/\s{2,}/u', ' ', $summary);

        return trim($summary);
    }

    private static function rewriteEnglishSeoTemplate(string $summary): string
    {
        return preg_replace_callback(
            '/^\s*(?:Draft\s+)?SEO\s+guide\s+for\s+(.+?)(?:,\s*prepared\s+for\s+(.+?))?\.?\s*$/iu',
            static function (array $matches): string {
                $focusKeyword = trim($matches[1]);
                $audience = trim($matches[2] ?? '');
                $audience = $audience !== '' ? $audience : 'commercial, industrial, hospitality, retail, and project-based clients across Saudi Arabia';

                return "PSFM supports {$focusKeyword} for {$audience} with structured scope review, dependable coordination, and professional facility service delivery.";
            },
            $summary
        );
    }

    private static function rewriteArabicSeoTemplate(string $summary): string
    {
        return preg_replace_callback(
            '/^\s*مسودة\s+محتوى\s+SEO\s+للمراجعة\s+حول\s+(.+?)(?:\s+مع\s+تركيز\s+على\s+(.+?))?\.?\s*$/u',
            static function (array $matches): string {
                $focusKeyword = trim($matches[1]);

                return "تدعم PSFM {$focusKeyword} للمنشآت في السعودية من خلال مراجعة نطاق واضحة وتنسيق مهني وتنفيذ موثوق يركز على الجودة والسلامة.";
            },
            $summary
        );
    }
}
