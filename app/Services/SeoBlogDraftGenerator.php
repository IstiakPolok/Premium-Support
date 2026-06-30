<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoBlogDraftGenerator
{
    public function generate(?SeoTopicQueue $topic = null, bool $manual = false): array
    {
        if (!Schema::hasTable('seo_topic_queues') || !Schema::hasTable('blogs')) {
            return $this->log('generate_daily_blog', 'failed', 'SEO queue or blog table is not available.');
        }

        $setting = SeoAutomationSetting::current();
        $bilingual = app(PsfmBilingualSeoContentService::class);

        if (!$manual && !$setting->daily_generation_enabled) {
            return $this->log('generate_daily_blog', 'skipped', 'Daily SEO blog generation is disabled in admin settings.');
        }

        $topic = $topic ?: SeoTopicQueue::where('status', 'queued')
            ->whereNull('generated_blog_id')
            ->orderBy('id')
            ->first();

        if (!$topic) {
            return $this->log('generate_daily_blog', 'skipped', 'No queued SEO blog topic is available.');
        }

        $languageMode = $bilingual->normalizeLanguageMode($topic->language_mode ?: $setting->languageMode());
        $service = $this->serviceFor($topic);
        $keywordService = app(PsfmDraftKeywordService::class);
        $city = $topic->target_city ?: $keywordService->cityForTopic($topic->title, $topic->focus_keyword);
        $keywordPayload = $keywordService->blogPayload(
            $topic->title,
            $service,
            $city,
            $topic->focus_keyword,
            $topic->secondary_keywords
        );
        $focusKeyword = $keywordPayload['focus_keyword'];
        $secondaryKeywords = $keywordPayload['secondary_keywords'];
        $baseSlug = Str::slug($topic->slug ?: $topic->title) ?: 'psfm-seo-draft';
        $body = $this->body($topic, $service, $city, $focusKeyword);

        if (Blog::whereRaw('LOWER(title) = ?', [Str::lower($topic->title)])->exists()) {
            $topic->update([
                'status' => 'skipped',
                'notes' => 'Skipped because a blog with the same title already exists.',
            ]);

            return $this->log('generate_daily_blog', 'skipped', 'Duplicate blog title prevented.', [
                'topic_id' => $topic->id,
                'title' => $topic->title,
            ]);
        }

        if ($this->blogSlugExists($baseSlug)) {
            $topic->update([
                'status' => 'skipped',
                'notes' => 'Skipped because a blog with the same SEO slug already exists.',
            ]);

            return $this->log('generate_daily_blog', 'skipped', 'Duplicate blog slug prevented.', [
                'topic_id' => $topic->id,
                'slug' => $baseSlug,
                'title' => $topic->title,
            ]);
        }

        $slug = $this->uniqueSlug($baseSlug);

        $arabicPayload = [];

        if ($bilingual->includesArabic($languageMode)) {
            $arabicPayload = $bilingual->arabicBlogPayload(
                $topic->title,
                $service,
                $city,
                $topic->title_ar ?? null,
                $topic->focus_keyword_ar ?? null,
                $topic->secondary_keywords_ar ?? null
            );
            $arabicPayload['slug_ar'] = $this->uniqueSlugAr($arabicPayload['slug_ar']);
            $arabicPayload['meta_title_ar'] = $this->uniqueMetaTitleAr($arabicPayload['meta_title_ar'], $arabicPayload['title_ar']);
            $arabicPayload['canonical_url_ar'] = route('frontend_Blog_Single', $arabicPayload['slug_ar']);

            if ($this->arabicTitleExists($arabicPayload['title_ar'])) {
                $topic->update([
                    'status' => 'skipped',
                    'notes' => 'Skipped because an Arabic blog title already exists.',
                ]);

                return $this->log('generate_daily_blog', 'skipped', 'Duplicate Arabic blog title prevented.', [
                    'topic_id' => $topic->id,
                    'title_ar' => $arabicPayload['title_ar'],
                    'language_mode' => $languageMode,
                ]);
            }
        }

        $image = $this->imageForTopic($topic, $service);
        $metaTitle = $this->uniqueMetaTitle($topic->title, $city, $focusKeyword);
        $metaDescription = Str::limit("A PSFM draft guide for {$focusKeyword}, covering service scope, Saudi city relevance, operations planning, quality control, and quotation preparation.", 158, '');
        $autoPublishRequested = (bool) $setting->auto_publish_enabled;
        $status = 0;
        $metaRobots = 'noindex,follow';
        $includesEnglish = $bilingual->includesEnglish($languageMode);
        $includesArabic = $bilingual->includesArabic($languageMode);
        $seoScoreEn = $bilingual->includesEnglish($languageMode)
            ? $bilingual->score([
                'title' => $topic->title,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'h1' => $topic->title,
                'content' => $body,
                'focus_keyword' => $focusKeyword,
            ])
            : null;

        $blog = Blog::create($this->filterBlogData(array_merge([
            'image' => $image,
            'title' => $topic->title,
            'slug' => $slug,
            'description' => $body,
            'sort_description' => "PSFM supports {$focusKeyword} for Saudi commercial, industrial, hospitality, retail, and project-based clients with structured scope review, reliable coordination, and professional facility service delivery.",
            'categories' => $topic->category ?: $service,
            'status' => $status,
            'meta_title' => $metaTitle,
            'meta_keywords' => $keywordPayload['meta_keywords'],
            'meta_keywords_ar' => $includesArabic ? $keywordPayload['meta_keywords_ar'] : null,
            'meta_description' => $metaDescription,
            'focus_keyword' => $focusKeyword,
            'secondary_keywords' => $secondaryKeywords,
            'image_alt' => $topic->title . ' - PSFM Saudi facility services',
            'canonical_url' => $includesEnglish ? route('frontend_Blog_Single', $slug) : null,
            'og_title' => $metaTitle,
            'og_description' => $metaDescription,
            'og_image' => $image,
            'twitter_title' => $metaTitle,
            'twitter_description' => $metaDescription,
            'twitter_image' => $image,
            'schema_json' => null,
            'meta_robots' => $metaRobots,
            'generated_by' => 'seo:generate-daily-blog',
            'seo_score' => $seoScoreEn ?: ($arabicPayload['seo_score_ar'] ?? 82),
            'seo_score_en' => $seoScoreEn,
            'seo_score_ar' => $arabicPayload['seo_score_ar'] ?? null,
            'is_generated_draft' => true,
            'language_mode' => $languageMode,
            'h1' => $topic->title,
        ], $arabicPayload)));

        $topic->update([
            'status' => 'generated',
            'generated_blog_id' => $blog->id,
            'used_at' => now(),
            'notes' => $autoPublishRequested
                ? "Generated as {$bilingual->languageLabel($languageMode)} draft/noindex. Auto-publish was blocked by the PSFM review-first guardrail."
                : "Generated as {$bilingual->languageLabel($languageMode)} draft. Admin approval is required before publishing.",
        ]);

        $setting->update([
            'last_run_at' => now(),
            'last_run_status' => 'generated',
            'last_run_message' => "Generated {$bilingual->languageLabel($languageMode)} draft blog: {$blog->title}",
        ]);

        return $this->log('generate_daily_blog', 'generated', "Generated {$bilingual->languageLabel($languageMode)} draft blog: {$blog->title}", [
            'topic_id' => $topic->id,
            'blog_id' => $blog->id,
            'slug' => $blog->slug,
            'slug_ar' => $blog->slug_ar ?? null,
            'status' => $blog->status,
            'language_mode' => $languageMode,
        ]);
    }

    private function serviceFor(SeoTopicQueue $topic): string
    {
        if ($topic->target_service_slug) {
            return match ($topic->target_service_slug) {
                'manpower-supply-services' => 'Manpower Supply',
                'specialized-cleaning-services' => 'Cleaning Services',
                'soft-services-housekeeping' => 'Housekeeping Services',
                'maintenance-operation-services' => 'AC/HVAC Maintenance',
                'mep-contracting' => 'Electrical Maintenance',
                'civil-construction' => 'Civil Works',
                'industrial-services' => 'Industrial Facility Management',
                default => 'Facility Management',
            };
        }

        $text = Str::lower(implode(' ', [
            $topic->title,
            $topic->focus_keyword,
            $topic->category,
            $topic->title_ar,
            $topic->focus_keyword_ar,
            $topic->category_ar,
        ]));

        return match (true) {
            Str::contains($text, ['manpower', 'workforce', 'staff', 'توريد', 'عمالة', 'القوى العاملة']) => 'Manpower Supply',
            Str::contains($text, ['cleaning', 'office cleaning', 'commercial cleaning', 'تنظيف', 'النظافة']) => 'Cleaning Services',
            Str::contains($text, ['housekeeping', 'hotel', 'تدبير', 'فندقي']) => 'Housekeeping Services',
            Str::contains($text, ['hvac', 'ac maintenance', 'تكييف', 'تبريد']) => 'AC/HVAC Maintenance',
            Str::contains($text, ['electrical', 'كهرباء', 'كهربائية']) => 'Electrical Maintenance',
            Str::contains($text, ['plumbing', 'سباكة', 'صحية']) => 'Plumbing Services',
            Str::contains($text, ['civil', 'renovation', 'contractor', 'مدنية', 'تجديد', 'مقاولات']) => 'Civil Works',
            Str::contains($text, ['building maintenance', 'maintenance']) => 'Building Maintenance',
            default => 'Facility Management',
        };
    }

    private function secondaryKeywordsFor(string $service, string $city): string
    {
        return implode(', ', array_filter([
            "{$service} Saudi Arabia",
            "{$service} {$city}",
            'facility support services KSA',
            'commercial facility management Saudi Arabia',
            'building maintenance company Saudi Arabia',
        ]));
    }

    private function body(SeoTopicQueue $topic, string $service, string $city, string $focusKeyword): string
    {
        $serviceSlug = $topic->target_service_slug ?: $this->serviceSlugFor($service);
        $serviceLink = route('frontend_Service_Single', $serviceSlug, false);
        $locationLink = route('frontend_Locations_Index', [], false);

        return <<<HTML
<h2>Overview</h2>
<p>Saudi businesses need facility service partners that understand daily operations, site access, workforce readiness, quality control, safety awareness, and fast communication. For companies evaluating {$focusKeyword}, the right approach is not only to compare prices. The stronger decision is to review service scope, supervision, response process, contract model, city coverage, and the ability to coordinate multiple facility support requirements under one accountable service path.</p>

<h2>What PSFM Provides</h2>
<p>Premium Support Facility Management Ltd supports commercial, industrial, hospitality, retail, residential compound, logistics, warehouse, and project-based clients with practical {$service} and related facility support services. Depending on the requirement, PSFM can review manpower supply, cleaning, housekeeping, building maintenance, AC/HVAC maintenance, electrical work, plumbing support, civil works, renovation support, and contracting coordination. Each enquiry should be reviewed according to city, site type, expected schedule, manpower quantity, access rules, safety requirements, and the level of supervision required.</p>

<h2>Why Saudi Businesses Need a Structured Service Partner</h2>
<p>In active facilities, small service gaps can affect tenant comfort, employee productivity, guest experience, hygiene standards, safety, and operational continuity. A structured provider helps the client define the requirement before mobilization, confirms the expected service model, and creates a practical route for daily coordination. This is especially important in Saudi Arabia where businesses may operate across Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, and other project locations with different access, timing, and operational priorities.</p>

<h2>Who This Service Is For</h2>
<p>{$service} is relevant for office buildings, shopping centers, retail branches, hotels, restaurants, warehouses, logistics facilities, factories, industrial sites, schools, healthcare-related facilities, residential compounds, construction sites, and project offices. Procurement teams, facility managers, operations managers, hotel managers, retail operations teams, project owners, and property administrators can use this service when they need reliable coordination and a clear point of contact for facility support.</p>

<h2>Important Selection Criteria</h2>
<p>Before selecting a provider, Saudi clients should confirm whether the company understands the required scope, can review manpower and timing realistically, provides clear communication, supports practical supervision, and avoids vague commitments. The client should also ask how urgent requests are handled, how replacements are coordinated where manpower is involved, how reporting is shared, and how quality issues are escalated. PSFM recommends documenting the scope before starting because a clear scope protects both the client and the service provider.</p>

<h2>Service Areas in Saudi Arabia</h2>
<p>PSFM is headquartered in Al Faisaliyyah, Jeddah, and reviews facility management, manpower, cleaning, maintenance, technical, and contracting enquiries across key Saudi markets. Priority service areas include Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Taif, Tabuk, Abha, Khamis Mushait, Al Ahsa, Qassim, and other business or project locations across the Kingdom where service scope and availability can be assessed.</p>

<h2>How PSFM Reviews a New Requirement</h2>
<p>The first step is to understand the facility type, city, service category, expected start date, contract duration, daily schedule, manpower level if applicable, site access requirements, and safety or documentation needs. PSFM can then review whether the requirement is best handled as a monthly contract, one-time service, emergency support, or project-based arrangement. This helps the client receive a more relevant proposal and reduces misunderstanding during execution.</p>

<h2>Related PSFM Services</h2>
<p>Clients comparing options can review <a href="{$serviceLink}">{$service}</a>, <a href="/service/facilities-management">facility management services</a>, <a href="/service/manpower-supply-services">manpower supply services</a>, <a href="/service/specialized-cleaning-services">cleaning services</a>, and <a href="{$locationLink}">Saudi service coverage</a>. These internal pages help clients understand the full PSFM service range before submitting a quotation request.</p>

<h2>Frequently Asked Questions</h2>
<h3>Can PSFM support {$service} in {$city}?</h3>
<p>PSFM can review {$service} enquiries in {$city} and other Saudi locations based on site type, service scope, manpower requirement, schedule, and operational readiness.</p>
<h3>Can the service be arranged monthly or project-based?</h3>
<p>Yes. PSFM can review monthly contracts, one-time requirements, short-term support, and project-based service needs depending on the scope and site conditions.</p>
<h3>What information should a client share before requesting a quotation?</h3>
<p>Clients should share the city, site location, facility type, service category, expected start date, required schedule, manpower quantity if applicable, contract duration, urgency, and any access or safety requirements.</p>

<h2>Request PSFM Support</h2>
<p>Saudi businesses looking for reliable {$service}, facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, or contracting support can contact PSFM through the website to request a scope review and quotation path.</p>
HTML;
    }

    private function serviceSlugFor(string $service): string
    {
        return match ($service) {
            'Manpower Supply' => 'manpower-supply-services',
            'Cleaning Services' => 'specialized-cleaning-services',
            'Housekeeping Services' => 'soft-services-housekeeping',
            'AC/HVAC Maintenance', 'Building Maintenance' => 'maintenance-operation-services',
            'Electrical Maintenance', 'Plumbing Services' => 'mep-contracting',
            'Civil Works' => 'civil-construction',
            default => 'facilities-management',
        };
    }

    private function imageForTopic(SeoTopicQueue $topic, string $service): string
    {
        $text = Str::lower($topic->title . ' ' . $topic->focus_keyword . ' ' . $topic->category . ' ' . $service);

        $imageCandidates = match (true) {
            Str::contains($text, ['pantry', 'office boy', 'barista', 'coffee', 'tea']) => [
                'psfm-pantry-support-cleaning-saudi-arabia-202606.jpg',
                'psfm-office-workstation-cleaning-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['housekeeping', 'hotel', 'room', 'compound', 'hospitality']) => [
                'psfm-room-housekeeping-cleaning-saudi-arabia-202606.jpg',
                'psfm-pantry-support-cleaning-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['hvac', 'ac maintenance', 'air conditioning', 'air-condition', 'cooling']) => [
                'psfm-exterior-facility-ac-area-cleaning-saudi-arabia-202606.jpg',
                'psfm-outdoor-facility-cleaning-team-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['electrical', 'mep', 'technical']) => [
                'psfm-elevator-facility-cleaning-saudi-arabia-202606.jpg',
                'psfm-common-area-elevator-maintenance-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['plumbing', 'water', 'leak', 'washroom']) => [
                'psfm-indoor-facility-floor-maintenance-saudi-arabia-202606.jpg',
                'psfm-common-area-elevator-maintenance-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['civil', 'renovation', 'contractor', 'fit-out', 'repair']) => [
                'psfm-exterior-gate-facility-upkeep-saudi-arabia-202606.jpg',
                'psfm-common-area-elevator-maintenance-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['manpower', 'workforce', 'staff', 'labour', 'labor', 'recruitment']) => [
                'psfm-manpower-site-support-saudi-arabia-202606.jpg',
                'psfm-facility-management-team-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['cleaning', 'janitorial', 'deep clean', 'office cleaning', 'commercial cleaning']) => [
                'psfm-office-desk-cleaning-saudi-businesses-202606.jpg',
                'psfm-office-glass-cleaning-saudi-arabia-202606.jpg',
                'psfm-office-corridor-mopping-saudi-arabia-202606.jpg',
            ],
            Str::contains($text, ['rfq', 'procurement', 'contract', 'proposal', 'tender']) => [
                'psfm-meeting-room-cleaning-saudi-businesses-202606.jpg',
                'psfm-executive-office-cleaning-saudi-arabia-202606.jpg',
                'psfm-conference-room-surface-cleaning-saudi-arabia-202606.jpg',
            ],
            default => [
                'psfm-facility-management-team-saudi-arabia-202606.jpg',
                'psfm-branded-reception-cleaning-saudi-arabia-202606.jpg',
                'psfm-meeting-room-cleaning-saudi-businesses-202606.jpg',
            ],
        };

        return $this->firstExistingBlogImage([
            ...$imageCandidates,
            'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg',
            'best-facility-management-company-in-saudi-arabia-ksa-premium-sa.com.jpg',
            'best-cleaning-services-in-saudi-arabia-premium-sa.com.jpg',
        ]);
    }

    private function uniqueSlug(string $slug): string
    {
        $base = Str::slug($slug) ?: 'psfm-seo-draft';
        $candidate = $base;
        $counter = 2;

        while (Blog::where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function blogSlugExists(string $slug): bool
    {
        return Blog::whereRaw('LOWER(slug) = ?', [Str::lower($slug)])->exists();
    }

    private function uniqueSlugAr(string $slug): string
    {
        if (!Schema::hasColumn('blogs', 'slug_ar')) {
            return $slug;
        }

        $base = trim($slug) ?: 'psfm-arabic-seo-draft';
        $candidate = $base;
        $counter = 2;

        while (Blog::where('slug_ar', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function uniqueMetaTitle(string $title, string $city, string $focusKeyword): string
    {
        $candidates = [
            Str::limit($title . ' | PSFM Saudi Arabia', 68, ''),
            Str::limit($title . " in {$city} | PSFM", 68, ''),
            Str::limit(Str::title($focusKeyword) . ' Guide | PSFM Saudi Arabia', 68, ''),
        ];

        foreach ($candidates as $candidate) {
            if (!$this->metaTitleExists($candidate)) {
                return $candidate;
            }
        }

        $counter = 2;
        do {
            $candidate = Str::limit($title . " {$counter} | PSFM Saudi Arabia", 68, '');
            $counter++;
        } while ($this->metaTitleExists($candidate));

        return $candidate;
    }

    private function metaTitleExists(string $title): bool
    {
        return Blog::whereRaw('LOWER(meta_title) = ?', [Str::lower($title)])->exists();
    }

    private function uniqueMetaTitleAr(string $metaTitle, string $titleAr): string
    {
        if (!Schema::hasColumn('blogs', 'meta_title_ar')) {
            return $metaTitle;
        }

        $candidate = $metaTitle;
        $counter = 2;

        while (Blog::whereRaw('LOWER(meta_title_ar) = ?', [Str::lower($candidate)])->exists()) {
            $candidate = Str::limit($titleAr . " {$counter} | PSFM السعودية", 68, '');
            $counter++;
        }

        return $candidate;
    }

    private function arabicTitleExists(string $titleAr): bool
    {
        return Schema::hasColumn('blogs', 'title_ar')
            && Blog::whereRaw('LOWER(title_ar) = ?', [Str::lower($titleAr)])->exists();
    }

    private function filterBlogData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('blogs', $column))
            ->all();
    }

    private function firstExistingBlogImage(array $filenames): string
    {
        $existing = collect($filenames)
            ->map(fn ($filename) => $this->normalizeBlogImageFilename((string) $filename))
            ->filter(fn (string $filename) => $filename !== '' && is_file(base_path('media/blog/' . $filename)))
            ->unique()
            ->values();

        if ($existing->isEmpty()) {
            return 'default.png';
        }

        if (!Schema::hasColumn('blogs', 'image')) {
            return (string) $existing->first();
        }

        $candidateLookup = $existing->flip();
        $usage = Blog::query()
            ->whereNotNull('image')
            ->pluck('image')
            ->map(fn ($image) => $this->normalizeBlogImageFilename((string) $image))
            ->filter(fn (string $filename) => $filename !== '' && $candidateLookup->has($filename))
            ->countBy();

        $selected = (string) $existing->first();
        $selectedCount = PHP_INT_MAX;

        foreach ($existing as $filename) {
            $count = (int) ($usage[$filename] ?? 0);

            if ($count < $selectedCount) {
                $selected = (string) $filename;
                $selectedCount = $count;

                if ($count === 0) {
                    break;
                }
            }
        }

        return $selected;
    }

    private function normalizeBlogImageFilename(string $filename): string
    {
        $filename = trim($filename);

        if ($filename === '') {
            return '';
        }

        return basename(str_replace('\\', '/', $filename));
    }

    private function log(string $action, string $status, string $message, array $context = []): array
    {
        if (Schema::hasTable('seo_generation_logs')) {
            SeoGenerationLog::create(compact('action', 'status', 'message', 'context'));
        }

        if (Schema::hasTable('seo_automation_settings')) {
            SeoAutomationSetting::current()->update([
                'last_run_at' => now(),
                'last_run_status' => $status,
                'last_run_message' => $message,
            ]);
        }

        return compact('action', 'status', 'message', 'context');
    }
}
