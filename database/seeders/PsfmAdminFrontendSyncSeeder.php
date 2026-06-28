<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\PageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmAdminFrontendSyncSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PsfmCoreServiceSeeder::class);
        $this->call(PsfmClientLogoSeeder::class);
        $this->call(PsfmSeoAutomationSeeder::class);

        $this->ensureHomepageBanner();
        $this->ensureHomepageSections();
        $this->ensureSeoBlogs();
        $this->call(PsfmDraftKeywordBackfillSeeder::class);
    }

    private function ensureHomepageBanner(): void
    {
        if (!Schema::hasTable('banners') || Banner::where('status', 1)->exists()) {
            return;
        }

        $image = $this->firstExisting('media/banner', [
            'one-partner-for-facility-management-manpower-in-saudi-arabia20260329161753-premium-sa.com.jpg',
            'trusted-facility-manpower-partner-across-saudi-arabia20260329155915-premium-sa.com.jpg',
            'complete-facility-management-solutions20260329163801-premium-sa.com.jpg',
        ]);

        if (!$image) {
            return;
        }

        Banner::create([
            'image' => $image,
            'title' => 'One Facility Management Partner for Saudi Business Operations',
            'slug' => 'one-facility-management-partner-saudi-business-operations',
            'sort_description' => 'PSFM supports Saudi commercial, industrial, hospitality, retail, and project clients with facility management, manpower supply, cleaning, maintenance, HVAC, MEP, civil works, and contracting coordination.',
            'categories' => 'Homepage Hero',
            'meta_title' => 'Facility Management Company in Saudi Arabia | PSFM',
            'meta_keywords' => 'facility management company in Saudi Arabia, manpower supply company in Saudi Arabia, cleaning company in Jeddah, HVAC maintenance company in Saudi Arabia',
            'meta_description' => 'PSFM provides facility management, manpower, cleaning, HVAC, MEP, civil works, and contracting support for Saudi business operations.',
            'status' => 1,
        ]);
    }

    private function ensureHomepageSections(): void
    {
        if (!Schema::hasTable('page_sections')) {
            return;
        }

        $sections = [
            [
                'page_key' => 'home',
                'section_key' => 'client_trust',
                'label' => 'Homepage Client Trust',
                'title_en' => 'Why Procurement Teams Shortlist PSFM for Facility Management in Saudi Arabia',
                'title_ar' => 'لماذا تضع فرق المشتريات PSFM ضمن خيارات إدارة المرافق في السعودية',
                'subtitle_en' => 'Authority & Reliability',
                'subtitle_ar' => 'الثقة والاعتمادية',
                'body_en' => 'PSFM presents practical service capability, responsive coordination, and disciplined facility support for procurement teams reviewing facility management, manpower, cleaning, maintenance, and contracting partners in Saudi Arabia.',
                'body_ar' => 'تعرض PSFM قدرات تشغيلية موثوقة وتنسيقا سريعا ودعما عمليا لفرق المشتريات التي تراجع شركاء إدارة المرافق والقوى العاملة والتنظيف والصيانة والمقاولات في السعودية.',
                'items_json' => [
                    'items' => [
                        ['title' => 'Reliable Coordination', 'description' => 'Structured enquiry review, service scope clarification, and practical quotation preparation.'],
                        ['title' => 'Professional Workforce', 'description' => 'Manpower, cleaning, housekeeping, maintenance, and site support aligned with client requirements.'],
                        ['title' => 'Saudi Market Coverage', 'description' => 'Support for Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, and wider KSA.'],
                    ],
                ],
                'sort_order' => 10,
            ],
            [
                'page_key' => 'home',
                'section_key' => 'saudi_coverage',
                'label' => 'Homepage Saudi Coverage',
                'title_en' => 'Facility Management & Manpower Support Across Saudi Arabia',
                'title_ar' => 'خدمات إدارة المرافق والقوى العاملة عبر مدن السعودية',
                'subtitle_en' => 'Saudi City Coverage',
                'subtitle_ar' => 'تغطية المدن السعودية',
                'body_en' => 'Premium Support Facility Management Ltd is headquartered in Al Faisaliyyah, Jeddah, and supports clients across Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Taif, Tabuk, Abha, Khamis Mushait, Al Ahsa, Qassim, and other Saudi business and project locations.',
                'body_ar' => 'يقع المكتب الرئيسي لشركة Premium Support Facility Management Ltd في حي الفيصلية، جدة، وتدعم الشركة العملاء في جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع والطائف وتبوك وأبها وخميس مشيط والأحساء والقصيم ومواقع أخرى داخل المملكة.',
                'sort_order' => 20,
            ],
            [
                'page_key' => 'home',
                'section_key' => 'industries',
                'label' => 'Homepage Industries',
                'title_en' => 'Support Capability Across Business-Critical Saudi Environments',
                'title_ar' => 'قدرات دعم تشغيلية لبيئات الأعمال الحيوية في السعودية',
                'subtitle_en' => 'Industries We Serve',
                'subtitle_ar' => 'القطاعات التي نخدمها',
                'body_en' => 'PSFM services are structured for environments where operational continuity, cleanliness, technical readiness, safety awareness, and coordinated manpower matter every day.',
                'body_ar' => 'تم تصميم خدمات PSFM للبيئات التي تعتمد يوميا على استمرارية التشغيل والنظافة والجاهزية الفنية والوعي بالسلامة وتنسيق القوى العاملة.',
                'sort_order' => 30,
            ],
            [
                'page_key' => 'home',
                'section_key' => 'project_highlights',
                'label' => 'Homepage Project Highlights',
                'title_en' => 'Recent Facility Management & Contracting Work Across Saudi Arabia',
                'title_ar' => 'نماذج حديثة لدعم إدارة المرافق والمقاولات في السعودية',
                'subtitle_en' => 'Project Highlights',
                'subtitle_ar' => 'نماذج أعمال ومشاريع',
                'body_en' => 'Use this admin-managed section to feature approved PSFM project examples, service categories, and location-based operational support without changing public URLs.',
                'body_ar' => 'يمكن استخدام هذا القسم من لوحة التحكم لعرض نماذج مشاريع معتمدة وفئات خدمات ومواقع دعم تشغيلية دون تغيير الروابط العامة.',
                'items_json' => [
                    'items' => [
                        [
                            'title' => 'Facility Management Support',
                            'location' => 'Jeddah, Saudi Arabia',
                            'tag' => 'Facility Management',
                            'scope' => 'Integrated facility support, cleaning coordination, maintenance review, and manpower planning.',
                            'image' => 'media/service/psfm-facility-management-technical-team.jpg',
                            'url' => '/service/facilities-management',
                        ],
                        [
                            'title' => 'Manpower Supply Coordination',
                            'location' => 'Riyadh, Saudi Arabia',
                            'tag' => 'Manpower Supply',
                            'scope' => 'Workforce planning for commercial, logistics, hospitality, and project-based operational needs.',
                            'image' => 'media/service/psfm-manpower-supply-warehouse-team.jpg',
                            'url' => '/service/manpower-supply-services',
                        ],
                        [
                            'title' => 'Technical Maintenance Support',
                            'location' => 'Dammam & Khobar',
                            'tag' => 'Maintenance',
                            'scope' => 'HVAC, MEP, electrical, plumbing, and building maintenance coordination for active facilities.',
                            'image' => 'media/service/psfm-mep-electrical-team-preparation.jpg',
                            'url' => '/service/maintenance-operation-services',
                        ],
                    ],
                ],
                'sort_order' => 40,
            ],
        ];

        foreach ($sections as $sectionData) {
            $section = PageSection::firstOrNew([
                'page_key' => $sectionData['page_key'],
                'section_key' => $sectionData['section_key'],
            ]);

            foreach ($sectionData as $field => $value) {
                if (!$section->exists || blank($section->{$field})) {
                    $section->{$field} = $value;
                }
            }

            if (!$section->exists) {
                $section->status = 1;
            }

            $section->save();
        }
    }

    private function ensureSeoBlogs(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        foreach ($this->posts() as $post) {
            $blog = Blog::firstOrNew(['slug' => $post['slug']]);

            if ($blog->exists) {
                continue;
            }

            $blog->created_at = now();

            $blog->fill([
                'image' => $this->firstExisting('media/blog', [$post['image']]) ?: 'psfm-facility-management-technical-team.jpg',
                'title' => $post['title'],
                'title_ar' => $post['title_ar'],
                'sort_description' => $post['summary'],
                'sort_description_ar' => $post['summary_ar'],
                'description' => $this->body($post),
                'description_ar' => $this->bodyAr($post),
                'categories' => $post['category'],
                'status' => 0,
                'meta_title' => Str::limit($post['meta_title'], 68, ''),
                'meta_title_ar' => Str::limit($post['meta_title_ar'], 68, ''),
                'meta_keywords' => $post['keywords'],
                'meta_keywords_ar' => $post['keywords_ar'],
                'meta_description' => Str::limit($post['meta_description'], 158, ''),
                'meta_description_ar' => Str::limit($post['meta_description_ar'], 158, ''),
                'meta_robots' => 'noindex,follow',
                'generated_by' => 'PsfmAdminFrontendSyncSeeder',
                'is_generated_draft' => true,
                'updated_at' => now(),
            ]);

            $blog->save();
        }
    }

    private function posts(): array
    {
        return [
            $this->post(
                'why-professional-facility-management-important-saudi-businesses',
                'Why Professional Facility Management Is Important for Businesses in Saudi Arabia',
                'لماذا تعد إدارة المرافق المهنية مهمة للشركات في السعودية',
                'Facility Management',
                'psfm-facility-management-technical-team.jpg',
                'Why Saudi businesses use professional facility management to improve uptime, service quality, safety discipline, and operational control.',
                'لماذا تعتمد الشركات في السعودية على إدارة المرافق المهنية لتحسين الاستمرارية والجودة والسلامة والانضباط التشغيلي.',
                'Professional Facility Management in Saudi Arabia | PSFM',
                'إدارة مرافق مهنية في السعودية | PSFM',
                'Learn why facility management is important for Saudi businesses needing cleaning, manpower, maintenance, HVAC, MEP, civil works, and reliable support.',
                'تعرف على أهمية إدارة المرافق للشركات في السعودية التي تحتاج إلى تنظيف وقوى عاملة وصيانة وتكييف وأعمال مدنية ودعم موثوق.',
                'facility management company in Saudi Arabia, integrated facility management Saudi Arabia, building maintenance company Saudi Arabia',
                'شركة إدارة مرافق في السعودية، إدارة مرافق متكاملة في السعودية، شركة صيانة مباني في السعودية',
                '/service/facilities-management',
                'Facility Management Services',
                ['Facility uptime', 'Service coordination', 'Quality control', 'Saudi city coverage']
            ),
            $this->post(
                'choose-best-manpower-supply-company-jeddah',
                'How to Choose the Best Manpower Supply Company in Jeddah',
                'كيفية اختيار شركة توريد قوى عاملة في جدة',
                'Manpower Supply',
                'psfm-manpower-supply-warehouse-team.jpg',
                'A practical procurement guide for Jeddah companies comparing manpower supply partners for facility, hospitality, logistics, warehouse, and project work.',
                'دليل عملي لشركات جدة عند مقارنة شركاء توريد القوى العاملة للمرافق والضيافة واللوجستيات والمستودعات والمشاريع.',
                'Manpower Supply Company in Jeddah | PSFM Guide',
                'شركة توريد قوى عاملة في جدة | دليل PSFM',
                'Compare manpower supply companies in Jeddah by scope, supervision, replacement support, service readiness, and Saudi operational fit.',
                'قارن شركات توريد القوى العاملة في جدة حسب النطاق والإشراف ودعم الاستبدال والجاهزية التشغيلية داخل السعودية.',
                'manpower supply company in Jeddah, manpower supply company in Saudi Arabia, workforce support Jeddah',
                'شركة توريد قوى عاملة في جدة، شركة توريد عمالة في السعودية، دعم القوى العاملة جدة',
                '/service/manpower-supply-services',
                'Manpower Supply Services',
                ['Role clarity', 'Supervisor control', 'Replacement planning', 'Operational continuity']
            ),
            $this->post(
                'benefits-outsourcing-cleaning-services-commercial-buildings-ksa',
                'Benefits of Outsourcing Cleaning Services for Commercial Buildings in KSA',
                'فوائد الاستعانة بخدمات التنظيف للمباني التجارية في السعودية',
                'Cleaning Services',
                'psfm-cleaning-commercial-site.jpg',
                'Why Saudi commercial buildings outsource cleaning to improve hygiene routines, presentation, workforce control, and facility user experience.',
                'لماذا تستعين المباني التجارية في السعودية بخدمات تنظيف خارجية لتحسين النظافة والمظهر والتحكم في القوى العاملة وتجربة المستخدمين.',
                'Commercial Cleaning Services Saudi Arabia | PSFM',
                'خدمات التنظيف التجاري في السعودية | PSFM',
                'Explore the business benefits of outsourcing commercial cleaning services in Saudi Arabia for offices, retail sites, hospitality, and facilities.',
                'استعرض فوائد الاستعانة بخدمات التنظيف التجاري في السعودية للمكاتب والمتاجر والضيافة والمرافق.',
                'commercial cleaning services Saudi Arabia, cleaning company in Jeddah, office cleaning services Saudi Arabia',
                'خدمات تنظيف تجاري في السعودية، شركة تنظيف في جدة، خدمات تنظيف مكاتب في السعودية',
                '/service/specialized-cleaning-services',
                'Commercial Cleaning Services',
                ['Cleanliness standards', 'Shift planning', 'Washroom routines', 'Visitor confidence']
            ),
            $this->post(
                'complete-guide-hvac-maintenance-saudi-commercial-properties',
                'Complete Guide to HVAC Maintenance for Saudi Commercial Properties',
                'دليل صيانة HVAC للعقارات التجارية في السعودية',
                'HVAC Maintenance',
                'psfm-mep-electrical-team-preparation.jpg',
                'A Saudi-focused guide to AC and HVAC maintenance planning for commercial buildings, hospitality properties, retail sites, and operational facilities.',
                'دليل موجه للسوق السعودي حول تخطيط صيانة التكييف و HVAC للمباني التجارية والضيافة والمتاجر والمرافق التشغيلية.',
                'HVAC Maintenance Company in Saudi Arabia | PSFM',
                'شركة صيانة HVAC في السعودية | PSFM',
                'Learn how Saudi commercial properties plan HVAC maintenance, response routines, inspection priorities, and service coordination with PSFM.',
                'تعرف على كيفية تخطيط العقارات التجارية في السعودية لصيانة HVAC وروتين الاستجابة والفحص وتنسيق الخدمة مع PSFM.',
                'HVAC maintenance company in Saudi Arabia, AC maintenance Saudi Arabia, building maintenance company Saudi Arabia',
                'شركة صيانة HVAC في السعودية، صيانة تكييف السعودية، شركة صيانة مباني في السعودية',
                '/service/maintenance-operation-services',
                'HVAC Maintenance Support',
                ['Comfort control', 'Preventive checks', 'Reactive response', 'Tenant experience']
            ),
            $this->post(
                'preventive-maintenance-reduces-facility-operating-costs',
                'Why Preventive Maintenance Reduces Facility Operating Costs',
                'لماذا تقلل الصيانة الوقائية تكاليف تشغيل المرافق',
                'Maintenance',
                'psfm-maintenance-civil-parking-support.jpg',
                'How preventive maintenance supports safer, more predictable facility operations for Saudi businesses managing buildings, sites, and technical assets.',
                'كيف تدعم الصيانة الوقائية تشغيل المرافق بطريقة أكثر أمانا وتوقعا للشركات السعودية التي تدير المباني والمواقع والأصول الفنية.',
                'Preventive Maintenance Services Saudi Arabia | PSFM',
                'خدمات الصيانة الوقائية في السعودية | PSFM',
                'Preventive maintenance helps Saudi facilities reduce downtime, emergency repairs, service disruption, and avoidable operating pressure.',
                'تساعد الصيانة الوقائية مرافق السعودية على تقليل التوقف والإصلاحات الطارئة واضطراب الخدمة والضغط التشغيلي.',
                'preventive maintenance services Saudi Arabia, building maintenance company Saudi Arabia, maintenance services Saudi Arabia',
                'خدمات الصيانة الوقائية في السعودية، شركة صيانة مباني في السعودية، خدمات صيانة في السعودية',
                '/service/maintenance-operation-services',
                'Maintenance & Operation Services',
                ['Asset care', 'Inspection routines', 'Reduced disruption', 'Planned response']
            ),
            $this->post(
                'housekeeping-services-hotels-offices-commercial-facilities-saudi-arabia',
                'Housekeeping Services for Hotels, Offices, and Commercial Facilities in Saudi Arabia',
                'خدمات التدبير للفنادق والمكاتب والمرافق التجارية في السعودية',
                'Housekeeping',
                'psfm-housekeeping-retail-cleaning.jpg',
                'A practical guide to housekeeping service planning for Saudi hotels, offices, commercial buildings, guest-facing spaces, and active facilities.',
                'دليل عملي لتخطيط خدمات التدبير للفنادق والمكاتب والمباني التجارية والمساحات التي تستقبل العملاء والمرافق العاملة في السعودية.',
                'Housekeeping Services in Saudi Arabia | PSFM',
                'خدمات التدبير في السعودية | PSFM',
                'PSFM supports housekeeping services in Saudi Arabia for hotels, offices, commercial properties, retail sites, and project facilities.',
                'تدعم PSFM خدمات التدبير في السعودية للفنادق والمكاتب والعقارات التجارية والمتاجر ومرافق المشاريع.',
                'housekeeping services in Saudi Arabia, soft services Saudi Arabia, hotel housekeeping Saudi Arabia',
                'خدمات التدبير في السعودية، خدمات Soft FM في السعودية، تدبير فندقي في السعودية',
                '/service/soft-services-housekeeping',
                'Housekeeping Services',
                ['Guest-facing standards', 'Pantry support', 'Public areas', 'Supervisor follow-up']
            ),
            $this->post(
                'electrical-maintenance-safety-tips-commercial-buildings',
                'Electrical Maintenance Safety Tips for Commercial Buildings',
                'نصائح سلامة الصيانة الكهربائية للمباني التجارية',
                'Electrical Maintenance',
                'psfm-mep-electrical-team-preparation.jpg',
                'Safety-focused guidance for commercial buildings reviewing electrical maintenance, inspection routines, escalation discipline, and technical coordination.',
                'إرشادات تركز على السلامة للمباني التجارية عند مراجعة الصيانة الكهربائية والفحص والتصعيد والتنسيق الفني.',
                'Electrical Maintenance Services Saudi Arabia | PSFM',
                'خدمات الصيانة الكهربائية في السعودية | PSFM',
                'Commercial buildings in Saudi Arabia need practical electrical maintenance routines, safety awareness, and responsive technical coordination.',
                'تحتاج المباني التجارية في السعودية إلى روتين صيانة كهربائية عملي ووعي بالسلامة وتنسيق فني سريع.',
                'electrical maintenance services Saudi Arabia, MEP maintenance Saudi Arabia, building maintenance Saudi Arabia',
                'خدمات الصيانة الكهربائية في السعودية، صيانة MEP في السعودية، صيانة مباني السعودية',
                '/service/mep-contracting',
                'Electrical & MEP Support',
                ['Safety checks', 'Panel awareness', 'Response process', 'Qualified coordination']
            ),
            $this->post(
                'plumbing-maintenance-solutions-residential-commercial-properties',
                'Plumbing Maintenance Solutions for Residential and Commercial Properties',
                'حلول صيانة السباكة للعقارات السكنية والتجارية',
                'Plumbing Maintenance',
                'psfm-maintenance-civil-parking-support.jpg',
                'How Saudi property teams can plan plumbing maintenance for commercial buildings, compounds, hospitality properties, and operational sites.',
                'كيف يمكن لفرق العقارات في السعودية تخطيط صيانة السباكة للمباني التجارية والمجمعات والضيافة والمواقع التشغيلية.',
                'Plumbing Services Saudi Arabia | PSFM Maintenance',
                'خدمات السباكة في السعودية | صيانة PSFM',
                'PSFM reviews plumbing maintenance requirements for Saudi commercial, residential, hospitality, and facility management environments.',
                'تراجع PSFM متطلبات صيانة السباكة للبيئات التجارية والسكنية والضيافة وإدارة المرافق في السعودية.',
                'plumbing services Saudi Arabia, plumbing maintenance Saudi Arabia, building maintenance company Saudi Arabia',
                'خدمات السباكة في السعودية، صيانة سباكة السعودية، شركة صيانة مباني في السعودية',
                '/service/mep-contracting',
                'Plumbing Maintenance Support',
                ['Leak response', 'Washroom readiness', 'Preventive checks', 'Site coordination']
            ),
            $this->post(
                'civil-works-renovation-support-business-facilities-ksa',
                'Civil Works and Renovation Support for Business Facilities in KSA',
                'دعم الأعمال المدنية والتجديد للمرافق التجارية في السعودية',
                'Civil Works',
                'psfm-civil-works-parking-support.jpg',
                'A Saudi business guide to civil works, light renovation, repair support, fit-out assistance, and project-based contracting coordination.',
                'دليل للشركات في السعودية حول الأعمال المدنية والتجديد الخفيف والإصلاحات ودعم التشطيبات والتنسيق التعاقدي للمشاريع.',
                'Civil Works Contractor Saudi Arabia | PSFM',
                'مقاول أعمال مدنية في السعودية | PSFM',
                'PSFM supports civil works, renovation, repair, fit-out, and contracting coordination for business facilities across Saudi Arabia.',
                'تدعم PSFM الأعمال المدنية والتجديد والإصلاح والتشطيبات وتنسيق المقاولات للمرافق التجارية في السعودية.',
                'civil works contractor Saudi Arabia, contracting company in Jeddah, renovation services Saudi Arabia',
                'مقاول أعمال مدنية في السعودية، شركة مقاولات في جدة، خدمات تجديد في السعودية',
                '/service/civil-construction',
                'Civil Works & Contracting Support',
                ['Repair scope', 'Fit-out support', 'Project coordination', 'Facility readiness']
            ),
            $this->post(
                'why-psfm-trusted-facility-management-partner-saudi-arabia',
                'Why PSFM Is a Trusted Facility Management Partner in Saudi Arabia',
                'لماذا تعد PSFM شريكا موثوقا لإدارة المرافق في السعودية',
                'PSFM Company',
                'psfm-facility-management-technical-team.jpg',
                'How PSFM supports Saudi businesses with professional facility management, manpower, cleaning, maintenance, HVAC, MEP, and contracting coordination.',
                'كيف تدعم PSFM الشركات في السعودية من خلال إدارة المرافق والقوى العاملة والتنظيف والصيانة والتكييف وMEP وتنسيق المقاولات.',
                'Trusted Facility Management Partner Saudi Arabia | PSFM',
                'شريك إدارة مرافق موثوق في السعودية | PSFM',
                'PSFM supports Saudi clients with reliable facility management, manpower supply, cleaning, housekeeping, maintenance, and contracting coordination.',
                'تدعم PSFM العملاء في السعودية بخدمات إدارة مرافق وقوى عاملة وتنظيف وتدبير وصيانة وتنسيق مقاولات موثوقة.',
                'facility management company in Saudi Arabia, manpower supply company in Saudi Arabia, cleaning company in Jeddah, PSFM',
                'شركة إدارة مرافق في السعودية، شركة توريد قوى عاملة في السعودية، شركة تنظيف في جدة، PSFM',
                '/about',
                'About PSFM',
                ['Integrity', 'Professionalism', 'Safety focus', 'Long-term partnerships']
            ),
        ];
    }

    private function post(
        string $slug,
        string $title,
        string $titleAr,
        string $category,
        string $image,
        string $summary,
        string $summaryAr,
        string $metaTitle,
        string $metaTitleAr,
        string $metaDescription,
        string $metaDescriptionAr,
        string $keywords,
        string $keywordsAr,
        string $linkUrl,
        string $linkLabel,
        array $focusPoints
    ): array {
        return [
            'slug' => $slug,
            'title' => $title,
            'title_ar' => $titleAr,
            'category' => $category,
            'image' => $image,
            'summary' => $summary,
            'summary_ar' => $summaryAr,
            'meta_title' => $metaTitle,
            'meta_title_ar' => $metaTitleAr,
            'meta_description' => $metaDescription,
            'meta_description_ar' => $metaDescriptionAr,
            'keywords' => $keywords,
            'keywords_ar' => $keywordsAr,
            'link_url' => $linkUrl,
            'link_label' => $linkLabel,
            'focus_points' => $focusPoints,
        ];
    }

    private function body(array $post): string
    {
        $points = collect($post['focus_points'])
            ->map(fn (string $point) => "<li>{$point}</li>")
            ->implode("\n");

        return <<<HTML
<p>{$post['summary']} PSFM prepares facility management, manpower, cleaning, housekeeping, maintenance, HVAC, MEP, plumbing, electrical, civil works, and contracting support around the real conditions of Saudi business sites. The strongest results come when the service scope is clear, the operating environment is understood, and the client has a practical route for quotation, mobilization, supervision, and ongoing follow-up.</p>

<h2>What Saudi Businesses Should Review First</h2>
<p>Before selecting a service partner, procurement and operations teams should define the site type, city, access rules, operating hours, required manpower level, technical expectations, reporting process, safety requirements, and contract duration. This preparation helps avoid vague pricing and makes it easier to compare proposals. It also allows PSFM to review whether the requirement is best handled as monthly support, a one-time service, or a project-based scope.</p>

<h2>Why Professional Coordination Matters</h2>
<p>Facility work depends on coordination as much as manpower. A commercial building, hotel, warehouse, industrial site, retail outlet, or project location may need cleaners, housekeepers, helpers, technicians, supervisors, and civil or technical support at the same time. Without a clear coordination model, small issues can affect presentation, safety, response time, and operational continuity. PSFM focuses on practical communication, scope review, and service alignment so client teams can move from enquiry to execution with fewer gaps.</p>

<h2>Key Service Considerations</h2>
<ul>
{$points}
</ul>

<h2>How PSFM Supports the Requirement</h2>
<p>PSFM reviews each enquiry according to service category, location, facility type, workforce requirement, expected start date, urgency, and delivery model. This is important for clients in Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, and wider Saudi Arabia because site requirements can vary widely by industry and operating environment. A hospitality facility may prioritize guest-facing housekeeping standards, while a warehouse may prioritize manpower attendance, loading support, and safety discipline.</p>

<h2>Quality, Safety, and Reliability</h2>
<p>Saudi clients expect service providers to protect business continuity and represent the facility professionally. For that reason, PSFM positions quality control, safety awareness, supervision, clear escalation, and reliable communication as core parts of the service discussion. The objective is not only to place people on site, but to support the client with a structured operational approach that can be reviewed, improved, and scaled as the facility or project requirement changes.</p>

<h2>Internal Links for Better Planning</h2>
<p>For a closer review of the related service, visit <a href="{$post['link_url']}">{$post['link_label']}</a>. Clients comparing service options can also review <a href="/service">PSFM services</a>, <a href="/locations">Saudi service coverage</a>, and <a href="/blog">PSFM insights</a> before preparing a formal request.</p>

<h2>Frequently Asked Questions</h2>
<h3>Can PSFM support this service across Saudi Arabia?</h3>
<p>Yes. PSFM reviews enquiries across Saudi Arabia based on city, site location, service scope, manpower requirement, contract model, and operational timeline.</p>
<h3>Can this be arranged as monthly or project-based support?</h3>
<p>Yes. Depending on the requirement, PSFM can review monthly contracts, one-time service needs, short-term support, and project-based scopes.</p>
<h3>What information should be shared before requesting a proposal?</h3>
<p>Clients should share the service location, facility type, required service, expected manpower quantity if applicable, preferred schedule, start date, and any safety or access requirements.</p>

<h2>Request PSFM Support</h2>
<p>Saudi businesses looking for reliable facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, or contracting coordination can contact PSFM through the website enquiry route and share the required scope for review.</p>
HTML;
    }

    private function bodyAr(array $post): string
    {
        return <<<HTML
<p>{$post['summary_ar']} تراجع PSFM متطلبات إدارة المرافق والقوى العاملة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية والمقاولات بناء على ظروف الموقع الفعلية داخل السعودية.</p>

<h2>ما الذي يجب مراجعته أولا</h2>
<p>قبل اختيار شريك الخدمة، يجب تحديد المدينة ونوع المنشأة وساعات التشغيل ومتطلبات الدخول والعمالة المطلوبة ونطاق الصيانة أو التنظيف أو الدعم الفني. يساعد ذلك على إعداد عرض أكثر وضوحا وتقليل الالتباس عند المقارنة بين مقدمي الخدمة.</p>

<h2>أهمية التنسيق المهني</h2>
<p>تعتمد خدمات المرافق على التنسيق بقدر اعتمادها على القوى العاملة. قد يحتاج المبنى التجاري أو الفندق أو المستودع أو الموقع الصناعي إلى عمالة وتنظيف وتدبير وصيانة ودعم فني في الوقت نفسه. لذلك تركز PSFM على مراجعة النطاق والتواصل العملي وتحديد مسار الخدمة المناسب.</p>

<h2>كيف تدعم PSFM العملاء</h2>
<p>تراجع PSFM كل طلب حسب فئة الخدمة والمدينة ونوع الموقع واحتياج العمالة وتاريخ البدء والمدة المتوقعة. هذا مهم للعملاء في جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع ومواقع أخرى داخل المملكة.</p>

<h2>الجودة والسلامة والاعتمادية</h2>
<p>يتوقع العملاء في السعودية من مزود الخدمة حماية استمرارية التشغيل وتمثيل المنشأة بمهنية. لذلك تضع PSFM الجودة والسلامة والإشراف والتصعيد الواضح ضمن عناصر النقاش قبل التنفيذ.</p>

<h2>روابط مفيدة</h2>
<p>يمكن مراجعة <a href="{$post['link_url']}">{$post['link_label']}</a> أو زيارة <a href="/service">خدمات PSFM</a> و<a href="/locations">تغطية المدن السعودية</a> قبل إرسال الطلب.</p>

<h2>أسئلة شائعة</h2>
<h3>هل يمكن لـ PSFM دعم هذه الخدمة داخل السعودية؟</h3>
<p>نعم. تراجع PSFM الطلبات حسب المدينة والموقع ونطاق الخدمة والمدة ومتطلبات القوى العاملة.</p>
<h3>هل يمكن تنفيذ الخدمة شهريا أو حسب المشروع؟</h3>
<p>نعم. يمكن مراجعة العقود الشهرية والخدمات لمرة واحدة والمتطلبات قصيرة الأجل والمشاريع حسب النطاق.</p>
<h3>ما المعلومات المطلوبة قبل عرض السعر؟</h3>
<p>يفضل مشاركة المدينة وموقع الخدمة ونوع المنشأة ونطاق العمل والعدد المطلوب من العمالة إن وجد وتاريخ البدء وأي متطلبات سلامة أو دخول.</p>
HTML;
    }

    private function firstExisting(string $directory, array $filenames): ?string
    {
        foreach ($filenames as $filename) {
            if (is_file(base_path(trim($directory, '/') . DIRECTORY_SEPARATOR . $filename))) {
                return $filename;
            }
        }

        return null;
    }
}
