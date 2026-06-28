<?php

namespace App\Services;

use App\Models\SeoAutomationSetting;
use Illuminate\Support\Str;

class PsfmBilingualSeoContentService
{
    public function normalizeLanguageMode(?string $mode): string
    {
        $mode = (string) ($mode ?: SeoAutomationSetting::LANGUAGE_BOTH);

        return array_key_exists($mode, SeoAutomationSetting::languageModes())
            ? $mode
            : SeoAutomationSetting::LANGUAGE_BOTH;
    }

    public function includesEnglish(?string $mode): bool
    {
        return in_array($this->normalizeLanguageMode($mode), [SeoAutomationSetting::LANGUAGE_ENGLISH, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }

    public function includesArabic(?string $mode): bool
    {
        return in_array($this->normalizeLanguageMode($mode), [SeoAutomationSetting::LANGUAGE_ARABIC, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }

    public function languageLabel(?string $mode): string
    {
        return SeoAutomationSetting::languageModes()[$this->normalizeLanguageMode($mode)];
    }

    public function slugFor(string $value, string $locale = 'en', string $fallback = 'psfm-seo-draft'): string
    {
        if ($locale !== 'ar') {
            return Str::slug($value) ?: $fallback;
        }

        $slug = preg_replace('/[^\p{Arabic}\p{L}\p{N}]+/u', '-', trim($value));
        $slug = trim((string) preg_replace('/-+/u', '-', (string) $slug), '-');

        return $slug !== '' ? $slug : $fallback;
    }

    public function arabicCity(string $city): string
    {
        return match (Str::lower(trim($city))) {
            'jeddah' => 'جدة',
            'riyadh' => 'الرياض',
            'makkah', 'mecca' => 'مكة',
            'madinah', 'medina' => 'المدينة المنورة',
            'dammam' => 'الدمام',
            'khobar', 'al khobar' => 'الخبر',
            'jubail' => 'الجبيل',
            'yanbu' => 'ينبع',
            'taif' => 'الطائف',
            'tabuk' => 'تبوك',
            'abha' => 'أبها',
            'khamis mushait' => 'خميس مشيط',
            'al ahsa', 'alahsa' => 'الأحساء',
            default => 'المملكة العربية السعودية',
        };
    }

    public function arabicService(string $service): string
    {
        $text = Str::lower($service);

        return match (true) {
            Str::contains($text, ['manpower', 'workforce', 'staff']) => 'توريد القوى العاملة',
            Str::contains($text, ['cleaning', 'janitorial']) => 'خدمات التنظيف التجاري',
            Str::contains($text, ['housekeeping', 'soft']) => 'خدمات التدبير الفندقي والتشغيلي',
            Str::contains($text, ['hvac', 'ac maintenance', 'air conditioning']) => 'صيانة التكييف وأنظمة HVAC',
            Str::contains($text, ['electrical']) => 'خدمات الصيانة الكهربائية',
            Str::contains($text, ['plumbing']) => 'خدمات السباكة والصيانة الصحية',
            Str::contains($text, ['civil', 'construction', 'renovation', 'contractor']) => 'الأعمال المدنية ودعم التجديد',
            Str::contains($text, ['building maintenance', 'maintenance']) => 'صيانة المباني',
            Str::contains($text, ['industrial']) => 'إدارة المرافق الصناعية',
            default => 'إدارة المرافق',
        };
    }

    public function arabicCategory(string $service): string
    {
        return $this->arabicService($service);
    }

    public function arabicBlogPayload(
        string $englishTitle,
        string $service,
        string $city,
        ?string $titleAr = null,
        ?string $focusKeywordAr = null,
        ?string $secondaryKeywordsAr = null
    ): array {
        $serviceAr = $this->arabicService($service);
        $cityAr = $this->arabicCity($city);
        $titleAr = trim((string) $titleAr) ?: "{$serviceAr} في {$cityAr}: دليل عملي للمنشآت";
        $h1Ar = $titleAr;
        $focusKeywordAr = trim((string) $focusKeywordAr) ?: "{$serviceAr} في {$cityAr}";
        $secondary = $this->keywordList($secondaryKeywordsAr);

        if (count($secondary) < 4) {
            $secondary = $this->mergeKeywords($secondary, [
                "{$serviceAr} في السعودية",
                'شركة إدارة مرافق في السعودية',
                'خدمات صيانة وتشغيل في السعودية',
                'دعم مرافق تجارية وصناعية',
                'PSFM السعودية',
            ]);
        }

        $metaKeywordsAr = $this->mergeKeywords([$focusKeywordAr], $secondary);
        $metaTitleAr = Str::limit($titleAr . ' | PSFM السعودية', 68, '');
        $metaDescriptionAr = Str::limit("دليل من PSFM حول {$focusKeywordAr} للمنشآت التجارية والصناعية والفندقية في السعودية، مع تركيز على السلامة والجودة وسرعة الاستجابة.", 158, '');

        return [
            'title_ar' => $titleAr,
            'slug_ar' => $this->slugFor($titleAr, 'ar'),
            'h1_ar' => $h1Ar,
            'description_ar' => $this->arabicBlogBody($serviceAr, $cityAr, $focusKeywordAr),
            'sort_description_ar' => "تدعم PSFM {$focusKeywordAr} للمنشآت التجارية والصناعية والفندقية في السعودية من خلال مراجعة نطاق واضحة وتنسيق مهني وتنفيذ موثوق يركز على الجودة والسلامة.",
            'meta_title_ar' => $metaTitleAr,
            'meta_description_ar' => $metaDescriptionAr,
            'meta_keywords_ar' => implode('، ', array_slice($metaKeywordsAr, 0, 8)),
            'focus_keyword_ar' => $focusKeywordAr,
            'secondary_keywords_ar' => implode('، ', array_slice($secondary, 0, 7)),
            'category_ar' => $this->arabicCategory($service),
            'image_alt_ar' => "{$titleAr} - خدمات PSFM في السعودية",
            'og_title_ar' => $metaTitleAr,
            'og_description_ar' => $metaDescriptionAr,
            'twitter_title_ar' => $metaTitleAr,
            'twitter_description_ar' => $metaDescriptionAr,
            'schema_json_ar' => null,
            'seo_score_ar' => $this->score([
                'title' => $titleAr,
                'meta_title' => $metaTitleAr,
                'meta_description' => $metaDescriptionAr,
                'h1' => $h1Ar,
                'content' => $this->arabicBlogBody($serviceAr, $cityAr, $focusKeywordAr),
                'focus_keyword' => $focusKeywordAr,
            ], 'ar'),
        ];
    }

    public function arabicProgrammaticDefaults(string $city, string $service): array
    {
        $cityAr = $this->arabicCity($city);
        $serviceAr = $this->arabicService($service);
        $focusKeywordAr = "{$serviceAr} في {$cityAr}";
        $h1Ar = $focusKeywordAr;
        $seoTitleAr = Str::limit("{$focusKeywordAr} | PSFM السعودية", 68, '');
        $metaDescriptionAr = Str::limit("خدمات {$serviceAr} من PSFM في {$cityAr} للمنشآت التجارية والصناعية والفندقية مع تركيز على الجودة والسلامة وسرعة الاستجابة.", 158, '');

        return [
            'slug_ar' => $this->slugFor("{$cityAr} {$serviceAr}", 'ar'),
            'url_path_ar' => '/locations/' . $this->slugFor($cityAr, 'ar') . '/' . $this->slugFor($serviceAr, 'ar'),
            'seo_title_ar' => $seoTitleAr,
            'meta_description_ar' => $metaDescriptionAr,
            'meta_keywords_ar' => implode('، ', [
                $focusKeywordAr,
                "{$serviceAr} في السعودية",
                'شركة إدارة مرافق في السعودية',
                'صيانة وتشغيل مرافق في السعودية',
                'PSFM السعودية',
            ]),
            'h1_ar' => $h1Ar,
            'intro_content_ar' => "تقدم PSFM دعما منظما في {$focusKeywordAr} للمنشآت التي تحتاج إلى تشغيل موثوق، جودة متابعة واضحة، وتنسيق عملي مع فرق الموقع. يتم التعامل مع كل طلب بحسب نوع المنشأة، نطاق الخدمة، جدول العمل، متطلبات السلامة، ومستوى الإشراف المطلوب.",
            'service_details_ar' => "يشمل نطاق العمل مراجعة احتياج الموقع، تحديد طريقة التشغيل المناسبة، تنسيق القوى العاملة أو الفنيين عند الحاجة، ومتابعة جودة التنفيذ. تخدم PSFM قطاعات تجارية وصناعية وفندقية وتجزئة ومجمعات سكنية ومشاريع تشغيلية داخل المملكة العربية السعودية.",
            'benefits_ar' => [
                'تنسيق واضح قبل بدء الخدمة',
                'تركيز على السلامة والجودة واستمرارية التشغيل',
                'دعم مناسب للمنشآت التجارية والصناعية والمشاريع',
                'مسار تواصل عملي لطلبات عروض الأسعار والمتابعة',
            ],
            'industries_served_ar' => [
                'المباني التجارية والمكاتب',
                'المنشآت الصناعية والمستودعات',
                'الفنادق والضيافة',
                'قطاع التجزئة والمجمعات السكنية',
            ],
            'faqs_ar' => [
                [
                    'question' => "هل تقدم PSFM خدمات {$serviceAr} في {$cityAr}؟",
                    'answer' => "يمكن لفريق PSFM مراجعة طلبات {$serviceAr} في {$cityAr} حسب نوع الموقع ونطاق العمل والجدول المطلوب وتوفر الموارد المناسبة.",
                ],
                [
                    'question' => 'هل يمكن تنفيذ الخدمة بعقد شهري أو حسب المشروع؟',
                    'answer' => 'نعم، يمكن دراسة المتطلبات كخدمة شهرية أو طلب لمرة واحدة أو دعم قائم على مشروع بحسب طبيعة الموقع والمدة المطلوبة.',
                ],
            ],
            'cta_text_ar' => 'اطلب عرض سعر',
            'seo_score_ar' => 0,
        ];
    }

    public function englishProgrammaticKeywords(string $city, string $service): string
    {
        return implode(', ', array_slice($this->mergeKeywords([
            Str::lower("{$service} in {$city}"),
            Str::lower("{$service} company Saudi Arabia"),
            'facility management company in Saudi Arabia',
            'building maintenance KSA',
            'commercial facility support Saudi Arabia',
            'PSFM Saudi Arabia',
        ]), 0, 8));
    }

    public function score(array $fields, string $locale = 'en'): int
    {
        $title = trim((string) ($fields['title'] ?? $fields['meta_title'] ?? ''));
        $metaTitle = trim((string) ($fields['meta_title'] ?? $title));
        $metaDescription = trim((string) ($fields['meta_description'] ?? ''));
        $h1 = trim((string) ($fields['h1'] ?? $title));
        $content = trim(strip_tags((string) ($fields['content'] ?? '')));
        $focusKeyword = trim((string) ($fields['focus_keyword'] ?? ''));
        $score = 0;

        $score += Str::length($title) >= 18 ? 10 : 0;
        $score += Str::length($metaTitle) >= 25 && Str::length($metaTitle) <= 75 ? 12 : 0;
        $score += Str::length($metaDescription) >= 95 && Str::length($metaDescription) <= 170 ? 18 : 0;
        $score += Str::length($h1) >= 12 ? 10 : 0;
        $score += Str::length($content) >= ($locale === 'ar' ? 1200 : 1600) ? 20 : 10;
        $score += $focusKeyword !== '' && Str::contains(Str::lower($title . ' ' . $h1 . ' ' . $content), Str::lower($focusKeyword)) ? 12 : 0;
        $score += Str::contains((string) ($fields['html'] ?? $fields['content'] ?? ''), ['href="/service', 'href="/locations', 'route(']) ? 8 : 0;
        $score += $this->containsCta($content, $locale) ? 5 : 0;
        $score += !$this->containsUnsafeClaims($content . ' ' . $title . ' ' . $metaDescription, $locale) ? 5 : 0;

        return min(100, max(0, $score));
    }

    public function containsUnsafeClaims(string $content, string $locale = 'en'): bool
    {
        $content = Str::lower($content);
        $claims = $locale === 'ar'
            ? ['معتمد حكوميا', 'معتمدة حكوميا', 'الأفضل في السعودية', 'رقم 1', 'حاصلة على جوائز']
            : ['government approved', 'award-winning', '#1', 'number one', 'certified by government'];

        return collect($claims)->contains(fn (string $claim) => Str::contains($content, $claim));
    }

    private function containsCta(string $content, string $locale): bool
    {
        $needles = $locale === 'ar'
            ? ['تواصل', 'اطلب عرض', 'طلب عرض', 'PSFM']
            : ['contact', 'request', 'quote', 'psfm'];

        return collect($needles)->contains(fn (string $needle) => Str::contains(Str::lower($content), Str::lower($needle)));
    }

    private function arabicBlogBody(string $serviceAr, string $cityAr, string $focusKeywordAr): string
    {
        return <<<HTML
<p><strong>مسودة للمراجعة الإدارية:</strong> تم إعداد هذا المحتوى كمسودة SEO لعلامة PSFM في السعودية. يجب مراجعته قبل النشر، خصوصا إذا تمت إضافة أمثلة مشاريع أو أسماء عملاء أو أي التزامات تجارية محددة.</p>

<h2>نظرة عامة</h2>
<p>تحتاج المنشآت في المملكة العربية السعودية إلى شريك خدمات مرافق يفهم متطلبات التشغيل اليومية، جاهزية فرق العمل، جودة المتابعة، وإجراءات السلامة. عند البحث عن {$focusKeywordAr}، لا يكفي تقييم السعر فقط. القرار الأفضل يعتمد على وضوح نطاق العمل، سرعة التواصل، مستوى الإشراف، قدرة التنسيق بين أكثر من خدمة، وملاءمة الحل لطبيعة الموقع.</p>

<h2>ما الذي تقدمه PSFM</h2>
<p>تدعم Premium Support Facility Management Ltd المنشآت التجارية والصناعية والفندقية وقطاع التجزئة والمجمعات السكنية والمواقع القائمة على المشاريع من خلال خدمات {$serviceAr} وخدمات الدعم المرتبطة بها. يمكن دراسة احتياجات إدارة المرافق، توريد القوى العاملة، التنظيف، التدبير، صيانة المباني، صيانة التكييف، الأعمال الكهربائية، السباكة، الأعمال المدنية، ودعم المقاولات بحسب نطاق كل طلب.</p>

<h2>لماذا تحتاج المنشآت إلى شريك منظم</h2>
<p>أي ضعف في خدمات المرافق قد يؤثر على راحة المستخدمين، إنتاجية الموظفين، تجربة الزوار، مستوى النظافة، وسلامة التشغيل. الشريك المنظم يساعد العميل على تحديد المتطلبات قبل البدء، توضيح طريقة المتابعة، وتقليل سوء الفهم أثناء التنفيذ. ويصبح ذلك أكثر أهمية عند العمل في جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع ومواقع المشاريع الأخرى داخل المملكة.</p>

<h2>القطاعات المناسبة للخدمة</h2>
<p>تخدم هذه الخدمة المكاتب، المراكز التجارية، فروع التجزئة، الفنادق، المطاعم، المستودعات، المنشآت الصناعية، المدارس، المجمعات السكنية، مواقع الإنشاء، ومكاتب المشاريع. يمكن لمديري المرافق والمشتريات والعمليات وأصحاب المشاريع استخدام هذا المسار عند الحاجة إلى نقطة تواصل واضحة ودعم موثوق.</p>

<h2>معايير اختيار مزود الخدمة</h2>
<p>قبل اختيار مزود الخدمة، يجب التأكد من فهمه لنطاق العمل، قدرته على مراجعة القوى العاملة والجدول بشكل واقعي، وضوح التواصل، وجود متابعة عملية، وعدم تقديم وعود غير موثقة. كما يفضل توضيح آلية التعامل مع الطلبات العاجلة، تنسيق البدائل عند الحاجة، طريقة مشاركة التقارير، وتصعيد ملاحظات الجودة.</p>

<h2>مناطق الخدمة في السعودية</h2>
<p>يقع مقر PSFM في حي الفيصلية بمدينة جدة، وتقوم الشركة بمراجعة طلبات إدارة المرافق، توريد القوى العاملة، التنظيف، الصيانة، الخدمات الفنية، ودعم المقاولات في المدن الرئيسية داخل المملكة، بما في ذلك جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع والطائف وتبوك ومواقع الأعمال والمشاريع الأخرى.</p>

<h2>خدمات مرتبطة</h2>
<p>يمكن للعملاء مراجعة <a href="/service/facilities-management">خدمات إدارة المرافق</a>، <a href="/service/manpower-supply-services">توريد القوى العاملة</a>، <a href="/service/specialized-cleaning-services">خدمات التنظيف</a>، و<a href="/locations?lang=ar">مناطق خدمة PSFM في السعودية</a> قبل طلب عرض السعر.</p>

<h2>الأسئلة الشائعة</h2>
<h3>هل يمكن تقديم {$serviceAr} في {$cityAr}؟</h3>
<p>يمكن لفريق PSFM مراجعة طلبات {$serviceAr} في {$cityAr} بحسب نوع الموقع ونطاق الخدمة والجدول المطلوب وجاهزية الموارد المناسبة.</p>
<h3>هل يمكن تنفيذ الخدمة شهريا أو حسب المشروع؟</h3>
<p>نعم، يمكن دراسة الخدمة كعقد شهري أو طلب لمرة واحدة أو دعم مؤقت أو مسار قائم على مشروع حسب طبيعة الموقع ومتطلبات التشغيل.</p>
<h3>ما المعلومات المطلوبة قبل عرض السعر؟</h3>
<p>يفضل مشاركة المدينة، نوع المنشأة، الخدمة المطلوبة، تاريخ البدء المتوقع، الجدول اليومي، عدد العمالة عند الحاجة، مدة العقد، وأي متطلبات دخول أو سلامة خاصة بالموقع.</p>

<h2>اطلب دعم PSFM</h2>
<p>يمكن للمنشآت التي تبحث عن {$focusKeywordAr} أو خدمات إدارة المرافق والتشغيل والصيانة وتوريد القوى العاملة في السعودية التواصل مع PSFM لمراجعة النطاق وتحديد مسار عرض السعر المناسب.</p>
HTML;
    }

    private function keywordList(?string $keywords): array
    {
        return $this->mergeKeywords(preg_split('/,|،|\r\n|\r|\n/', (string) $keywords) ?: []);
    }

    private function mergeKeywords(array ...$groups): array
    {
        return collect($groups)
            ->flatten()
            ->map(fn ($keyword) => trim(preg_replace('/\s+/u', ' ', (string) $keyword)))
            ->filter()
            ->unique(fn ($keyword) => Str::lower($keyword))
            ->values()
            ->all();
    }
}
