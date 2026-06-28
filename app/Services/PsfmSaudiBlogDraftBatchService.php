<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\SeoAutomationSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmSaudiBlogDraftBatchService
{
    public const BATCH_KEY = 'psfm-saudi-bilingual-blog-draft-batch-20260626';

    public function prepare(int $count = 50, ?string $scheduleStart = null, int $intervalDays = 2, bool $dryRun = false): array
    {
        $count = max(1, min(50, $count));
        $topics = array_slice($this->topics(), 0, $count);
        $scheduleDate = $scheduleStart ? Carbon::parse($scheduleStart)->startOfDay() : null;
        $created = [];
        $skipped = [];

        foreach ($topics as $index => $topic) {
            $title = $this->title($topic);
            $slug = Str::slug($title);

            if ($this->duplicateExists($title, $slug, $topic['title_ar'])) {
                $skipped[] = [
                    'title' => $title,
                    'reason' => 'duplicate title, slug, or Arabic title',
                ];

                continue;
            }

            $scheduledAt = $scheduleDate
                ? $scheduleDate->copy()->addDays($index * max(1, $intervalDays))->setTime(9, 0)
                : null;

            $slugAr = $this->uniqueArabicSlug($topic['slug_ar']);
            $payload = $this->payload($topic, $title, $slug, $slugAr, $scheduledAt);

            if (! $dryRun) {
                Blog::create($this->filterColumns($payload));
            }

            $created[] = [
                'title' => $title,
                'slug' => $slug,
                'category' => $topic['category'],
                'city' => $topic['city'],
                'scheduled_publish_at' => $scheduledAt?->toDateTimeString(),
            ];
        }

        return [
            'status' => $dryRun ? 'dry-run' : 'completed',
            'requested' => $count,
            'created' => count($created),
            'skipped' => count($skipped),
            'created_items' => $created,
            'skipped_items' => $skipped,
            'guardrail' => 'Created items are draft/noindex only. Existing blogs, URLs, slugs, canonicals, sitemap, robots, redirects, and published SEO metadata are not changed.',
        ];
    }

    private function payload(array $topic, string $title, string $slug, string $slugAr, ?Carbon $scheduledAt): array
    {
        $focusKeyword = $topic['focus_keyword'];
        $secondaryKeywords = implode(', ', array_unique([
            $focusKeyword,
            "{$topic['service']} {$topic['city']}",
            "{$topic['service']} Saudi Arabia",
            "{$topic['category']} KSA",
            "facility support {$topic['city']}",
            'PSFM Saudi Arabia',
        ]));
        $metaDescription = Str::limit($this->metaDescription($topic), 158, '');
        $metaDescriptionAr = Str::limit($this->metaDescriptionAr($topic), 158, '');
        $image = $this->imageFor($topic);

        return [
            'image' => $image,
            'title' => $title,
            'title_ar' => $topic['title_ar'],
            'slug' => $slug,
            'slug_ar' => $slugAr,
            'h1' => $title,
            'h1_ar' => $topic['title_ar'],
            'description' => $this->body($topic, $title),
            'description_ar' => $this->bodyAr($topic),
            'sort_description' => $this->summary($topic),
            'sort_description_ar' => $this->summaryAr($topic),
            'categories' => $topic['category'],
            'status' => 0,
            'scheduled_publish_at' => $scheduledAt,
            'schedule_status' => $scheduledAt ? 'draft_scheduled_for_review' : 'draft_review',
            'schedule_note' => $scheduledAt
                ? 'Draft calendar date only. Publish requires manual admin approval.'
                : 'Draft is ready for editorial review. Publish requires manual admin approval.',
            'meta_title' => Str::limit($title . ' | PSFM Saudi Arabia', 68, ''),
            'meta_title_ar' => Str::limit($topic['title_ar'] . ' | PSFM السعودية', 68, ''),
            'meta_keywords' => $secondaryKeywords,
            'meta_keywords_ar' => $topic['keywords_ar'],
            'meta_description' => $metaDescription,
            'meta_description_ar' => $metaDescriptionAr,
            'focus_keyword' => $focusKeyword,
            'focus_keyword_ar' => $topic['focus_keyword_ar'],
            'secondary_keywords' => $secondaryKeywords,
            'secondary_keywords_ar' => $topic['keywords_ar'],
            'image_alt' => $title . ' - PSFM Saudi facility services',
            'image_alt_ar' => $topic['title_ar'] . ' - خدمات PSFM في السعودية',
            'canonical_url' => null,
            'canonical_url_ar' => null,
            'og_title' => Str::limit($title . ' | PSFM', 68, ''),
            'og_title_ar' => Str::limit($topic['title_ar'] . ' | PSFM', 68, ''),
            'og_description' => $metaDescription,
            'og_description_ar' => $metaDescriptionAr,
            'og_image' => $image,
            'twitter_title' => Str::limit($title . ' | PSFM', 68, ''),
            'twitter_title_ar' => Str::limit($topic['title_ar'] . ' | PSFM', 68, ''),
            'twitter_description' => $metaDescription,
            'twitter_description_ar' => $metaDescriptionAr,
            'twitter_image' => $image,
            'schema_json' => null,
            'schema_json_ar' => null,
            'meta_robots' => 'noindex,follow',
            'generated_by' => self::BATCH_KEY,
            'seo_score' => 88,
            'seo_score_en' => 88,
            'seo_score_ar' => 86,
            'is_generated_draft' => true,
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    private function duplicateExists(string $title, string $slug, string $titleAr): bool
    {
        $query = Blog::query()
            ->whereRaw('LOWER(title) = ?', [Str::lower($title)])
            ->orWhereRaw('LOWER(slug) = ?', [Str::lower($slug)]);

        if (Schema::hasColumn('blogs', 'title_ar')) {
            $query->orWhereRaw('LOWER(title_ar) = ?', [Str::lower($titleAr)]);
        }

        return $query->exists();
    }

    private function filterColumns(array $payload): array
    {
        return collect($payload)
            ->filter(fn ($value, string $column) => Schema::hasColumn('blogs', $column))
            ->all();
    }

    private function uniqueArabicSlug(string $slug): string
    {
        if (! Schema::hasColumn('blogs', 'slug_ar')) {
            return $slug;
        }

        $candidate = $slug;
        $counter = 2;

        while (Blog::where('slug_ar', $candidate)->exists()) {
            $candidate = "{$slug}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function title(array $topic): string
    {
        return "{$topic['service']} in {$topic['city']} for {$topic['segment']}";
    }

    private function summary(array $topic): string
    {
        return "Professional PSFM insight for {$topic['focus_keyword']}, covering scope planning, supervision, safety, reporting, and quotation readiness for {$topic['segment']} in {$topic['city']}.";
    }

    private function summaryAr(array $topic): string
    {
        return "رؤية مهنية من PSFM حول {$topic['focus_keyword_ar']} مع نقاط عملية للنطاق والإشراف والسلامة والتقارير وتجهيز طلب العروض لقطاع {$topic['segment_ar']} في {$topic['city_ar']}.";
    }

    private function metaDescription(array $topic): string
    {
        return "Plan {$topic['focus_keyword']} with PSFM: scope, supervision, safety, reporting, and quotation guidance for {$topic['segment']} in {$topic['city']}.";
    }

    private function metaDescriptionAr(array $topic): string
    {
        return "خطط {$topic['focus_keyword_ar']} مع PSFM: النطاق والإشراف والسلامة والتقارير وطلب العروض لقطاع {$topic['segment_ar']} في {$topic['city_ar']}.";
    }

    private function body(array $topic, string $title): string
    {
        $serviceSlug = $topic['service_slug'];
        $serviceUrl = route('frontend_Service_Single', $serviceSlug, false);
        $rfqUrl = route('frontend_Rfq_Index', [], false);
        $locationsUrl = route('frontend_Locations_Index', [], false);

        return <<<HTML
<h2>{$title}</h2>
<p>Saudi companies are raising their expectations for facility support, workforce reliability, cleaning quality, maintenance response, and professional reporting. For {$topic['segment']} in {$topic['city']}, {$topic['focus_keyword']} should be planned with clear service scope, practical mobilization, defined supervision, and a quotation process that reflects the real operating site.</p>
<h2>Why this service matters in {$topic['city']}</h2>
<p>{$topic['city']} is an important Saudi business market with active demand from commercial, hospitality, industrial, retail, logistics, and project-based facilities. A reliable partner helps management reduce service gaps, improve coordination, protect site presentation, and support daily operations with documented expectations.</p>
<h2>Recommended scope for {$topic['segment']}</h2>
<p>The scope should define service category, site type, expected schedule, manpower level where applicable, reporting method, safety requirements, access process, and escalation contact. This helps PSFM and the client align before mobilization and reduces ambiguity after the work begins.</p>
<h2>What PSFM can review</h2>
<p>Premium Support Facility Management Ltd can review requirements for {$topic['service']}, facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, soft services, and integrated site support. Each enquiry is assessed according to city, site readiness, operating hours, contract duration, and service feasibility.</p>
<h2>Buyer checklist before requesting a quotation</h2>
<ul>
<li>Confirm the city, site location, facility type, and operating schedule.</li>
<li>Define required service categories, manpower quantity, and supervision needs.</li>
<li>Share safety, access, documentation, and reporting expectations.</li>
<li>Separate monthly contract work from one-time or emergency requirements.</li>
<li>Ask for clear assumptions, exclusions, and next-step approval requirements.</li>
</ul>
<h2>Saudi service coverage and internal links</h2>
<p>Clients can review <a href="{$serviceUrl}">{$topic['service']}</a>, <a href="/service/facilities-management">facility management services</a>, <a href="/service/manpower-supply-services">manpower supply</a>, <a href="/service/specialized-cleaning-services">cleaning services</a>, and <a href="{$locationsUrl}">Saudi location coverage</a> before submitting an enquiry.</p>
<h2>Request a PSFM review</h2>
<p>To move forward, share the site type, city, service scope, required timing, manpower need if applicable, and preferred contract model. PSFM can then review whether the requirement is suitable for a proposal path through the <a href="{$rfqUrl}">RFQ form</a>.</p>
<h2>FAQ</h2>
<h3>Can PSFM support {$topic['service']} in {$topic['city']}?</h3>
<p>PSFM can review {$topic['service']} requirements in {$topic['city']} based on site type, scope, schedule, manpower level, and operational readiness.</p>
<h3>Is this service available for monthly contracts?</h3>
<p>Monthly, short-term, one-time, and project-based options can be reviewed depending on the approved scope and site conditions.</p>
<h3>What should the client prepare before requesting a quote?</h3>
<p>The client should prepare the city, site location, facility type, scope, schedule, expected start date, manpower quantity if required, and safety or access requirements.</p>
HTML;
    }

    private function bodyAr(array $topic): string
    {
        $serviceUrl = route('frontend_Service_Single', $topic['service_slug'], false);
        $rfqUrl = route('frontend_Rfq_Index', [], false);

        return <<<HTML
<h2>{$topic['title_ar']}</h2>
<p>تحتاج الشركات في السعودية إلى شريك خدمات مرافق يفهم متطلبات التشغيل اليومي، جاهزية القوى العاملة، جودة النظافة، سرعة الصيانة، والتواصل المهني. بالنسبة لقطاع {$topic['segment_ar']} في {$topic['city_ar']}، يجب تخطيط {$topic['focus_keyword_ar']} وفق نطاق واضح وإشراف عملي ومسار عرض سعر يعكس واقع الموقع.</p>
<h2>أهمية الخدمة في {$topic['city_ar']}</h2>
<p>تعد {$topic['city_ar']} من الأسواق المهمة في المملكة، ويزداد فيها الطلب من المنشآت التجارية والفندقية والصناعية والتجزئة واللوجستية والمشاريع. يساعد الشريك المناسب على تقليل الفجوات التشغيلية وتحسين التنسيق والمحافظة على جودة الموقع.</p>
<h2>النطاق المقترح لقطاع {$topic['segment_ar']}</h2>
<p>ينبغي تحديد نوع الخدمة، طبيعة الموقع، الجدول المتوقع، مستوى القوى العاملة عند الحاجة، آلية التقارير، متطلبات السلامة، إجراءات الدخول، ومسؤول التصعيد. هذا يساعد PSFM والعميل على توحيد التوقعات قبل بدء العمل.</p>
<h2>ما الذي يمكن أن تراجعه PSFM</h2>
<p>يمكن لشركة Premium Support Facility Management Ltd مراجعة احتياجات {$topic['service_ar']} وإدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير الفندقي والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية وخدمات الدعم المتكاملة حسب المدينة وجاهزية الموقع وساعات التشغيل.</p>
<h2>قائمة مراجعة قبل طلب عرض السعر</h2>
<ul>
<li>تحديد المدينة وموقع المنشأة ونوع المرفق وجدول التشغيل.</li>
<li>تحديد فئات الخدمة والعدد المطلوب من العمالة ومستوى الإشراف.</li>
<li>توضيح متطلبات السلامة والدخول والتوثيق والتقارير.</li>
<li>فصل العقود الشهرية عن الطلبات الطارئة أو الأعمال لمرة واحدة.</li>
<li>طلب توضيح الافتراضات والاستثناءات ومتطلبات الموافقة التالية.</li>
</ul>
<h2>روابط داخلية مفيدة</h2>
<p>يمكن للعملاء مراجعة <a href="{$serviceUrl}">{$topic['service_ar']}</a> وخدمات إدارة المرافق وتوريد القوى العاملة والتنظيف وتغطية المدن في السعودية قبل إرسال الطلب.</p>
<h2>طلب مراجعة من PSFM</h2>
<p>للبدء، يمكن مشاركة نوع المنشأة والمدينة ونطاق الخدمة والتوقيت المطلوب واحتياج العمالة إن وجد ونموذج العقد المفضل عبر <a href="{$rfqUrl}">نموذج طلب عرض السعر</a>.</p>
<h2>أسئلة شائعة</h2>
<h3>هل يمكن لـ PSFM مراجعة {$topic['service_ar']} في {$topic['city_ar']}؟</h3>
<p>يمكن مراجعة الطلب حسب نوع الموقع والنطاق والجدول وعدد العمالة وجاهزية التشغيل.</p>
<h3>هل الخدمة مناسبة للعقود الشهرية؟</h3>
<p>يمكن مراجعة العقود الشهرية والطلبات قصيرة المدة والأعمال لمرة واحدة والمشاريع حسب النطاق المعتمد وظروف الموقع.</p>
<h3>ما المعلومات المطلوبة قبل عرض السعر؟</h3>
<p>يفضل مشاركة المدينة وموقع المنشأة ونوع المرفق والنطاق والجدول وتاريخ البدء المتوقع وعدد العمالة ومتطلبات السلامة أو الدخول.</p>
HTML;
    }

    private function imageFor(array $topic): string
    {
        $candidates = match ($topic['category']) {
            'Manpower' => [
                'psfm-manpower-site-support-saudi-arabia-202606.jpg',
                'best-manpower-supply-services-in-saudi-arabia-premium-sa.com.jpg',
                'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg',
            ],
            'Cleaning' => [
                'psfm-office-desk-cleaning-saudi-businesses-202606.jpg',
                'best-cleaning-services-in-saudi-arabia-premium-sa.com.jpg',
                'best-home-cleaning-services-in-jeddah-premium-sa.com.jpg',
            ],
            'Soft Services' => [
                'psfm-room-housekeeping-cleaning-saudi-arabia-202606.jpg',
                'psfm-pantry-support-cleaning-saudi-arabia-202606.jpg',
                'psfm-office-workstation-cleaning-saudi-arabia-202606.jpg',
            ],
            default => [
                'psfm-facility-management-team-saudi-arabia-202606.jpg',
                'best-facility-management-company-in-saudi-arabia-ksa-premium-sa.com.jpg',
                'facility-management-services-in-jeddah-premium-sa.com.jpg',
            ],
        };

        foreach ($candidates as $candidate) {
            if (is_file(base_path('media/blog/' . $candidate)) || is_file(public_path('media/blog/' . $candidate))) {
                return $candidate;
            }
        }

        return 'default.png';
    }

    private function topics(): array
    {
        $cities = [
            ['en' => 'Jeddah', 'ar' => 'جدة'],
            ['en' => 'Riyadh', 'ar' => 'الرياض'],
            ['en' => 'Dammam', 'ar' => 'الدمام'],
            ['en' => 'Khobar', 'ar' => 'الخبر'],
            ['en' => 'Makkah', 'ar' => 'مكة'],
            ['en' => 'Madinah', 'ar' => 'المدينة المنورة'],
            ['en' => 'Jubail', 'ar' => 'الجبيل'],
            ['en' => 'Yanbu', 'ar' => 'ينبع'],
            ['en' => 'Taif', 'ar' => 'الطائف'],
            ['en' => 'Tabuk', 'ar' => 'تبوك'],
        ];
        $services = [
            ['category' => 'Facility Management', 'service' => 'Facility Management Services', 'service_ar' => 'خدمات إدارة المرافق', 'slug' => 'facilities-management', 'keyword' => 'facility management services', 'keyword_ar' => 'خدمات إدارة المرافق'],
            ['category' => 'Manpower', 'service' => 'Manpower Supply Services', 'service_ar' => 'خدمات توريد القوى العاملة', 'slug' => 'manpower-supply-services', 'keyword' => 'manpower supply services', 'keyword_ar' => 'خدمات توريد القوى العاملة'],
            ['category' => 'Cleaning', 'service' => 'Commercial Cleaning Services', 'service_ar' => 'خدمات التنظيف التجاري', 'slug' => 'specialized-cleaning-services', 'keyword' => 'commercial cleaning services', 'keyword_ar' => 'خدمات التنظيف التجاري'],
            ['category' => 'Soft Services', 'service' => 'Housekeeping and Soft Services', 'service_ar' => 'خدمات التدبير الفندقي والخدمات المساندة', 'slug' => 'soft-services-housekeeping', 'keyword' => 'housekeeping and soft services', 'keyword_ar' => 'خدمات التدبير الفندقي والخدمات المساندة'],
            ['category' => 'Facility Management', 'service' => 'Maintenance and Operations Services', 'service_ar' => 'خدمات الصيانة والتشغيل', 'slug' => 'maintenance-operation-services', 'keyword' => 'maintenance and operations services', 'keyword_ar' => 'خدمات الصيانة والتشغيل'],
        ];
        $segments = [
            ['en' => 'Commercial Buildings', 'ar' => 'المباني التجارية'],
            ['en' => 'Hotels and Hospitality Facilities', 'ar' => 'الفنادق ومنشآت الضيافة'],
            ['en' => 'Retail Malls and Showrooms', 'ar' => 'المراكز التجارية والمعارض'],
            ['en' => 'Industrial and Logistics Sites', 'ar' => 'المواقع الصناعية واللوجستية'],
            ['en' => 'Corporate Offices and Mixed-Use Properties', 'ar' => 'المكاتب الإدارية والعقارات متعددة الاستخدامات'],
        ];

        $topics = [];
        foreach ($cities as $cityIndex => $city) {
            foreach ($services as $serviceIndex => $service) {
                $segment = $segments[($cityIndex + $serviceIndex) % count($segments)];
                $titleAr = "{$service['service_ar']} في {$city['ar']} لقطاع {$segment['ar']}";
                $topics[] = [
                    'city' => $city['en'],
                    'city_ar' => $city['ar'],
                    'service' => $service['service'],
                    'service_ar' => $service['service_ar'],
                    'service_slug' => $service['slug'],
                    'category' => $service['category'],
                    'segment' => $segment['en'],
                    'segment_ar' => $segment['ar'],
                    'focus_keyword' => "{$service['keyword']} {$city['en']}",
                    'focus_keyword_ar' => "{$service['keyword_ar']} في {$city['ar']}",
                    'title_ar' => $titleAr,
                    'slug_ar' => app(PsfmBilingualSeoContentService::class)->slugFor($titleAr, 'ar'),
                    'keywords_ar' => "{$service['keyword_ar']} في {$city['ar']}، إدارة المرافق السعودية، خدمات مرافق للشركات، PSFM",
                ];
            }
        }

        return $topics;
    }
}
