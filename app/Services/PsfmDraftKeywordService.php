<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use Illuminate\Support\Str;

class PsfmDraftKeywordService
{
    public function blogPayload(
        string $title,
        ?string $service = null,
        ?string $city = null,
        ?string $focusKeyword = null,
        ?string $secondaryKeywords = null
    ): array {
        $service = $this->serviceFor(trim((string) $service . ' ' . $title));
        $city = $city ?: $this->cityForTopic($title, $focusKeyword);
        $focusKeyword = $this->cleanKeyword($focusKeyword) ?: $this->focusKeywordFor($title, $service, $city);
        $secondary = $this->keywordList($secondaryKeywords);

        if (count($secondary) < 4) {
            $secondary = $this->mergeKeywords($secondary, $this->secondaryKeywordsFor($service, $city));
        }

        $metaKeywords = $this->mergeKeywords([$focusKeyword], $secondary);
        $arabicKeywords = $this->arabicKeywordsFor($service, $city);

        return [
            'focus_keyword' => $focusKeyword,
            'secondary_keywords' => implode(', ', array_slice($secondary, 0, 7)),
            'meta_keywords' => implode(', ', array_slice($metaKeywords, 0, 8)),
            'meta_keywords_ar' => implode('، ', array_slice($arabicKeywords, 0, 8)),
        ];
    }

    public function payloadForBlog(Blog $blog): array
    {
        return $this->blogPayload(
            (string) ($blog->title ?: $blog->meta_title ?: 'PSFM Saudi facility services'),
            $blog->categories ?: null,
            $this->cityForTopic((string) ($blog->title ?: $blog->meta_title), $blog->focus_keyword ?: null),
            $blog->focus_keyword ?: null,
            $blog->secondary_keywords ?: null
        );
    }

    public function programmaticKeywords(ProgrammaticSeoPage $page): string
    {
        $service = $this->serviceFor(trim((string) $page->service . ' ' . (string) ($page->h1 ?: $page->seo_title ?: '')));
        $city = $page->city ?: 'Saudi Arabia';

        return implode(', ', array_slice($this->mergeKeywords([
            Str::lower("{$service} in {$city}"),
            Str::lower("{$service} company Saudi Arabia"),
        ], $this->secondaryKeywordsFor($service, $city)), 0, 8));
    }

    public function shouldImprove(?string $value, int $minimumKeywords = 4): bool
    {
        return count($this->keywordList($value)) < $minimumKeywords;
    }

    public function shouldImproveArabicKeywords(?string $value, string $expectedKeywords): bool
    {
        if ($this->shouldImprove($value)) {
            return true;
        }

        $firstKeyword = trim(preg_split('/,|،|\r\n|\r|\n/', (string) $value)[0] ?? '');
        $expectedFirstKeyword = trim(preg_split('/,|،|\r\n|\r|\n/', $expectedKeywords)[0] ?? '');

        return $firstKeyword !== ''
            && $expectedFirstKeyword !== ''
            && $firstKeyword !== $expectedFirstKeyword;
    }

    public function cityForTopic(string $title, ?string $focusKeyword = null): string
    {
        return $this->cityFor(trim($title . ' ' . (string) $focusKeyword));
    }

    private function serviceFor(string $text): string
    {
        $text = Str::lower($text);

        return match (true) {
            Str::contains($text, ['manpower', 'workforce', 'staff', 'labor', 'labour']) => 'Manpower Supply',
            Str::contains($text, ['cleaning', 'janitorial', 'washroom']) => 'Cleaning Services',
            Str::contains($text, ['housekeeping', 'hotel']) => 'Housekeeping Services',
            Str::contains($text, ['hvac', 'ac maintenance', 'air conditioning']) => 'AC/HVAC Maintenance',
            Str::contains($text, ['electrical']) => 'Electrical Maintenance',
            Str::contains($text, ['plumbing']) => 'Plumbing Services',
            Str::contains($text, ['civil', 'renovation', 'fit-out', 'contractor']) => 'Civil Works',
            Str::contains($text, ['building maintenance', 'maintenance', 'mep']) => 'Building Maintenance',
            Str::contains($text, ['industrial', 'factory']) => 'Industrial Facility Management',
            default => 'Facility Management',
        };
    }

    private function focusKeywordFor(string $title, string $service, string $city): string
    {
        $title = trim($title);

        if ($title !== '' && Str::length($title) <= 80) {
            return Str::lower($title);
        }

        return Str::lower($city === 'Saudi Arabia' ? "{$service} Saudi Arabia" : "{$service} {$city}");
    }

    private function secondaryKeywordsFor(string $service, string $city): array
    {
        $keywords = [
            "{$service} Saudi Arabia",
            "{$service} {$city}",
            'facility support services KSA',
            'commercial facility management Saudi Arabia',
            'building maintenance company Saudi Arabia',
            'PSFM Saudi Arabia',
        ];

        if ($city !== 'Saudi Arabia') {
            $keywords[] = "facility management company in {$city}";
            $keywords[] = "commercial building support {$city}";
        }

        return $this->keywordList(implode(', ', $keywords));
    }

    private function arabicKeywordsFor(string $service, string $city): array
    {
        $serviceArabic = match ($service) {
            'Manpower Supply' => 'توريد قوى عاملة',
            'Cleaning Services' => 'خدمات تنظيف',
            'Housekeeping Services' => 'خدمات تدبير',
            'AC/HVAC Maintenance' => 'صيانة تكييف',
            'Electrical Maintenance' => 'صيانة كهربائية',
            'Plumbing Services' => 'خدمات سباكة',
            'Civil Works' => 'أعمال مدنية',
            'Building Maintenance' => 'صيانة مباني',
            'Industrial Facility Management' => 'إدارة مرافق صناعية',
            default => 'إدارة مرافق',
        };
        $cityArabic = $this->arabicCity($city);

        return $this->mergeKeywords([
            "{$serviceArabic} في {$cityArabic}",
            "{$serviceArabic} في السعودية",
            'شركة إدارة مرافق في السعودية',
            'خدمات صيانة مباني في السعودية',
            'دعم مرافق تجارية في السعودية',
            'PSFM السعودية',
        ]);
    }

    private function arabicCity(string $city): string
    {
        return match (Str::lower(trim($city))) {
            'jeddah' => 'جدة',
            'riyadh' => 'الرياض',
            'makkah', 'mecca' => 'مكة',
            'madinah', 'medina' => 'المدينة',
            'dammam' => 'الدمام',
            'khobar', 'al khobar' => 'الخبر',
            'jubail' => 'الجبيل',
            'yanbu' => 'ينبع',
            'taif' => 'الطائف',
            'tabuk' => 'تبوك',
            default => 'السعودية',
        };
    }

    private function cityFor(string $text): string
    {
        $text = Str::lower($text);

        foreach (['Jeddah', 'Riyadh', 'Makkah', 'Madinah', 'Dammam', 'Khobar', 'Jubail', 'Yanbu', 'Taif', 'Tabuk'] as $city) {
            if (Str::contains($text, Str::lower($city))) {
                return $city;
            }
        }

        return 'Saudi Arabia';
    }

    private function cleanKeyword(?string $keyword): ?string
    {
        $keyword = trim((string) $keyword);

        return $keyword === '' ? null : preg_replace('/\s+/', ' ', $keyword);
    }

    private function keywordList(?string $keywords): array
    {
        return $this->mergeKeywords(preg_split('/,|،|\r\n|\r|\n/', (string) $keywords) ?: []);
    }

    private function mergeKeywords(array ...$groups): array
    {
        return collect($groups)
            ->flatten()
            ->map(fn ($keyword) => $this->cleanKeyword((string) $keyword))
            ->filter()
            ->unique(fn ($keyword) => Str::lower($keyword))
            ->values()
            ->all();
    }
}
