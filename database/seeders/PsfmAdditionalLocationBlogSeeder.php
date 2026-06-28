<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmAdditionalLocationBlogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->topics() as $slug => $topic) {
            $existing = Blog::where('slug', $slug)->first();

            if ($existing && $existing->title !== $topic['title']) {
                continue;
            }

            $blog = $existing ?: new Blog(['slug' => $slug]);
            $now = now();

            if (!$blog->exists) {
                $blog->created_at = $now;
            }

            $blog->fill([
                'image' => $blog->image ?: $topic['image'],
                'title' => $topic['title'],
                'title_ar' => $topic['title_ar'],
                'sort_description' => $this->summary($topic),
                'sort_description_ar' => $this->summaryAr($topic),
                'description' => $this->body($topic),
                'description_ar' => $this->bodyAr($topic),
                'categories' => $topic['category'],
                'status' => 1,
                'video_url' => $blog->video_url,
                'meta_title' => $topic['title'] . ' | PSFM Saudi Arabia',
                'meta_title_ar' => $topic['title_ar'] . ' | PSFM',
                'meta_keywords' => $this->keywords($topic),
                'meta_keywords_ar' => $this->keywordsAr($topic),
                'meta_description' => $this->metaDescription($topic),
                'meta_description_ar' => $this->metaDescriptionAr($topic),
                'updated_at' => $now,
            ]);

            $blog->save();
        }
    }

    private function topics(): array
    {
        $facility = 'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam-premium-sa.com.jpg';
        $manpower = 'best-manpower-supply-services-in-saudi-arabia-premium-sa.com.jpg';
        $cleaning = 'best-cleaning-services-in-saudi-arabia-premium-sa.com.jpg';
        $maintenance = 'best-maintenance-operation-services-in-saudi-arabia-premium-sa.com.jpg';
        $technical = 'technical-maintenance-services-in-saudi-arabia-premium-sa.com.jpg';
        $warehouse = 'warehouse-manpower-saudi-arabia-premium-sa.com.jpg';
        $hospitality = 'hospitality-staffing-saudi-arabia-premium-sa.com.jpg';
        $uniform = 'housekeeping-services-in-saudi-arabia-premium-sa.com.jpg';

        return [
            'facility-management-company-khobar-commercial-buildings' => $this->topic('Facility Management Company in Khobar for Commercial Buildings', 'شركة إدارة مرافق في الخبر للمباني التجارية', 'facility management planning for commercial buildings and managed properties', 'تخطيط إدارة المرافق للمباني التجارية والعقارات المدارة', 'property managers and procurement teams', 'مديري العقارات وفرق المشتريات', 'Khobar', 'الخبر', 'Facility Management', $facility, '/service/facilities-management', '/locations/facility-management-company-khobar'),
            'manpower-supply-company-khobar-industrial-operations' => $this->topic('Manpower Supply Company in Khobar for Industrial Operations', 'شركة توريد قوى عاملة في الخبر للعمليات الصناعية', 'workforce supply for industrial operations, logistics, and site support', 'توريد القوى العاملة للعمليات الصناعية واللوجستية ودعم المواقع', 'industrial operators and site managers', 'مشغلي المواقع الصناعية ومديري المواقع', 'Khobar', 'الخبر', 'Manpower Supply', $manpower, '/service/manpower-supply-services', '/locations/manpower-supply-company-khobar'),
            'cleaning-services-khobar-offices-facilities' => $this->topic('Cleaning Services in Khobar for Offices and Facilities', 'خدمات التنظيف في الخبر للمكاتب والمرافق', 'commercial cleaning routines for offices and active facilities', 'روتين التنظيف التجاري للمكاتب والمرافق العاملة', 'office managers and facility teams', 'مديري المكاتب وفرق المرافق', 'Khobar', 'الخبر', 'Cleaning Services', $cleaning, '/service/specialized-cleaning-services', '/locations/facility-management-company-khobar'),
            'hvac-maintenance-company-khobar-business-sites' => $this->topic('HVAC Maintenance Company in Khobar for Business Sites', 'شركة صيانة HVAC في الخبر لمواقع الأعمال', 'HVAC maintenance planning for commercial and operational business sites', 'تخطيط صيانة HVAC للمواقع التجارية والتشغيلية', 'facility managers and technical supervisors', 'مديري المرافق والمشرفين الفنيين', 'Khobar', 'الخبر', 'HVAC Maintenance', $maintenance, '/service/maintenance-operation-services', '/locations/facility-management-company-khobar'),
            'facility-management-company-makkah-hospitality-commercial-sites' => $this->topic('Facility Management Company in Makkah for Hospitality and Commercial Sites', 'شركة إدارة مرافق في مكة لمواقع الضيافة والأعمال', 'facility management support for hospitality and commercial environments', 'دعم إدارة المرافق لبيئات الضيافة والمواقع التجارية', 'hospitality operators and property teams', 'مشغلي الضيافة وفرق العقارات', 'Makkah', 'مكة', 'Facility Management', $hospitality, '/service/facilities-management', '/locations/cleaning-services-makkah'),
            'manpower-supply-company-makkah-project-operations' => $this->topic('Manpower Supply Company in Makkah for Project Operations', 'شركة توريد قوى عاملة في مكة لعمليات المشاريع', 'project workforce support for site operations and service delivery', 'دعم القوى العاملة للمشاريع وتشغيل المواقع', 'project teams and operations managers', 'فرق المشاريع ومديري العمليات', 'Makkah', 'مكة', 'Manpower Supply', $manpower, '/service/manpower-supply-services', '/locations/cleaning-services-makkah'),
            'cleaning-services-makkah-hotels-offices-facilities' => $this->topic('Cleaning Services in Makkah for Hotels, Offices, and Facilities', 'خدمات التنظيف في مكة للفنادق والمكاتب والمرافق', 'cleaning and housekeeping coordination for hospitality, offices, and managed sites', 'تنسيق التنظيف والتدبير للضيافة والمكاتب والمواقع المدارة', 'hospitality and facility teams', 'فرق الضيافة والمرافق', 'Makkah', 'مكة', 'Cleaning Services', $cleaning, '/service/specialized-cleaning-services', '/locations/cleaning-services-makkah'),
            'hvac-maintenance-company-makkah-commercial-buildings' => $this->topic('HVAC Maintenance Company in Makkah for Commercial Buildings', 'شركة صيانة HVAC في مكة للمباني التجارية', 'HVAC maintenance support for commercial buildings and hospitality facilities', 'دعم صيانة HVAC للمباني التجارية ومرافق الضيافة', 'building managers and technical teams', 'مديري المباني والفرق الفنية', 'Makkah', 'مكة', 'HVAC Maintenance', $maintenance, '/service/maintenance-operation-services', '/locations/hvac-maintenance-company-makkah'),
            'facility-management-company-madinah-managed-properties' => $this->topic('Facility Management Company in Madinah for Managed Properties', 'شركة إدارة مرافق في المدينة للعقارات المدارة', 'facility management support for managed properties and operating sites', 'دعم إدارة المرافق للعقارات المدارة والمواقع التشغيلية', 'property managers and operations teams', 'مديري العقارات وفرق التشغيل', 'Madinah', 'المدينة', 'Facility Management', $facility, '/service/facilities-management', '/locations/facility-management-company-madinah'),
            'manpower-supply-company-madinah-hospitality-site-support' => $this->topic('Manpower Supply Company in Madinah for Hospitality and Site Support', 'شركة توريد قوى عاملة في المدينة للضيافة ودعم المواقع', 'manpower supply for hospitality, facility, and site support requirements', 'توريد القوى العاملة للضيافة والمرافق ودعم المواقع', 'hospitality teams and site supervisors', 'فرق الضيافة ومشرفي المواقع', 'Madinah', 'المدينة', 'Manpower Supply', $hospitality, '/service/manpower-supply-services', '/locations/manpower-supply-company-madinah'),
            'cleaning-services-madinah-commercial-hospitality-facilities' => $this->topic('Cleaning Services in Madinah for Commercial and Hospitality Facilities', 'خدمات التنظيف في المدينة للمرافق التجارية والضيافة', 'cleaning service planning for commercial and hospitality facilities', 'تخطيط خدمات التنظيف للمرافق التجارية ومرافق الضيافة', 'facility operators and hospitality managers', 'مشغلي المرافق ومديري الضيافة', 'Madinah', 'المدينة', 'Cleaning Services', $cleaning, '/service/specialized-cleaning-services', '/locations/facility-management-company-madinah'),
            'hvac-maintenance-company-madinah-facility-operations' => $this->topic('HVAC Maintenance Company in Madinah for Facility Operations', 'شركة صيانة HVAC في المدينة لعمليات المرافق', 'HVAC support for facility operations and commercial buildings', 'دعم HVAC لعمليات المرافق والمباني التجارية', 'technical supervisors and facility managers', 'المشرفين الفنيين ومديري المرافق', 'Madinah', 'المدينة', 'HVAC Maintenance', $maintenance, '/service/maintenance-operation-services', '/locations/facility-management-company-madinah'),
            'facility-management-company-yanbu-industrial-commercial-sites' => $this->topic('Facility Management Company in Yanbu for Industrial and Commercial Sites', 'شركة إدارة مرافق في ينبع للمواقع الصناعية والتجارية', 'facility management support for industrial and commercial sites', 'دعم إدارة المرافق للمواقع الصناعية والتجارية', 'industrial operators and property teams', 'مشغلي الصناعة وفرق العقارات', 'Yanbu', 'ينبع', 'Facility Management', $facility, '/service/facilities-management', '/locations/hvac-maintenance-company-yanbu'),
            'manpower-supply-company-yanbu-industrial-support' => $this->topic('Manpower Supply Company in Yanbu for Industrial Support', 'شركة توريد قوى عاملة في ينبع للدعم الصناعي', 'industrial workforce deployment for plants, warehouses, and project environments', 'توفير قوى عاملة صناعية للمصانع والمستودعات وبيئات المشاريع', 'industrial supervisors and procurement teams', 'المشرفين الصناعيين وفرق المشتريات', 'Yanbu', 'ينبع', 'Industrial Manpower', $manpower, '/service/industrial-services', '/locations/hvac-maintenance-company-yanbu'),
            'cleaning-services-yanbu-warehouses-commercial-facilities' => $this->topic('Cleaning Services in Yanbu for Warehouses and Commercial Facilities', 'خدمات التنظيف في ينبع للمستودعات والمرافق التجارية', 'cleaning support for warehouses, commercial sites, and industrial support areas', 'دعم التنظيف للمستودعات والمواقع التجارية ومناطق الدعم الصناعي', 'warehouse managers and facility teams', 'مديري المستودعات وفرق المرافق', 'Yanbu', 'ينبع', 'Cleaning Services', $cleaning, '/service/specialized-cleaning-services', '/locations/cleaning-services-yanbu'),
            'hvac-maintenance-company-yanbu-industrial-facilities' => $this->topic('HVAC Maintenance Company in Yanbu for Industrial Facilities', 'شركة صيانة HVAC في ينبع للمرافق الصناعية', 'HVAC maintenance for industrial facilities and operational buildings', 'صيانة HVAC للمرافق الصناعية والمباني التشغيلية', 'technical teams and facility operators', 'الفرق الفنية ومشغلي المرافق', 'Yanbu', 'ينبع', 'HVAC Maintenance', $maintenance, '/service/maintenance-operation-services', '/locations/hvac-maintenance-company-yanbu'),
            'industrial-manpower-supply-jubail-plants-project-sites' => $this->topic('Industrial Manpower Supply in Jubail for Plants and Project Sites', 'توريد القوى العاملة الصناعية في الجبيل للمصانع ومواقع المشاريع', 'industrial manpower deployment for plants and project-based operations', 'توفير القوى العاملة الصناعية للمصانع وعمليات المشاريع', 'plant operators and project teams', 'مشغلي المصانع وفرق المشاريع', 'Jubail', 'الجبيل', 'Industrial Manpower', $warehouse, '/service/industrial-services', '/locations/industrial-manpower-supply-jubail'),
            'warehouse-manpower-supply-dammam-logistics-operations' => $this->topic('Warehouse Manpower Supply in Dammam for Logistics Operations', 'توريد عمالة المستودعات في الدمام للعمليات اللوجستية', 'warehouse manpower for logistics, distribution, and daily operations', 'عمالة مستودعات للوجستيات والتوزيع والتشغيل اليومي', 'warehouse and logistics supervisors', 'مشرفي المستودعات واللوجستيات', 'Dammam', 'الدمام', 'Warehouse Manpower', $warehouse, '/service/warehouse-logistics-manpower', '/locations/facility-management-company-dammam'),
            'loading-unloading-labour-riyadh-warehouses' => $this->topic('Loading and Unloading Labour in Riyadh for Warehouses', 'عمالة التحميل والتفريغ في الرياض للمستودعات', 'loading and unloading labour support for warehouses and logistics sites', 'دعم عمالة التحميل والتفريغ للمستودعات ومواقع اللوجستيات', 'logistics teams and warehouse managers', 'فرق اللوجستيات ومديري المستودعات', 'Riyadh', 'الرياض', 'Loading & Unloading Labour', $warehouse, '/service/loading-unloading-labour-ksa', '/locations/manpower-supply-company-riyadh'),
            'housekeeping-services-jeddah-hospitality-facilities' => $this->topic('Housekeeping Services in Jeddah for Hospitality Facilities', 'خدمات التدبير في جدة لمرافق الضيافة', 'housekeeping routines for hospitality facilities and managed properties', 'روتين التدبير لمرافق الضيافة والعقارات المدارة', 'hospitality operators and facility managers', 'مشغلي الضيافة ومديري المرافق', 'Jeddah', 'جدة', 'Housekeeping Services', $hospitality, '/service/soft-services-housekeeping', '/locations/cleaning-services-jeddah'),
            'mep-maintenance-services-riyadh-commercial-buildings' => $this->topic('MEP Maintenance Services in Riyadh for Commercial Buildings', 'خدمات صيانة MEP في الرياض للمباني التجارية', 'MEP maintenance planning for commercial buildings and operating sites', 'تخطيط صيانة MEP للمباني التجارية والمواقع التشغيلية', 'technical managers and facility teams', 'المديرين الفنيين وفرق المرافق', 'Riyadh', 'الرياض', 'MEP Maintenance', $technical, '/service/mep-contracting', '/locations/facility-management-company-riyadh'),
            'civil-works-support-jeddah-property-project-sites' => $this->topic('Civil Works Support in Jeddah for Property and Project Sites', 'دعم الأعمال المدنية في جدة للعقارات ومواقع المشاريع', 'civil works support for property upgrades, repairs, and project sites', 'دعم الأعمال المدنية لتطوير العقارات والإصلاحات ومواقع المشاريع', 'property owners and project teams', 'ملاك العقارات وفرق المشاريع', 'Jeddah', 'جدة', 'Civil Works', 'civil-and-mechanical-construction-premium-sa.com.jpg', '/service/civil-construction', '/locations/facility-management-company-jeddah'),
            'plumbing-maintenance-services-saudi-arabia-commercial-facilities' => $this->topic('Plumbing Maintenance Services in Saudi Arabia for Commercial Facilities', 'خدمات صيانة السباكة في السعودية للمرافق التجارية', 'plumbing maintenance support for commercial facilities and active buildings', 'دعم صيانة السباكة للمرافق التجارية والمباني العاملة', 'facility managers and maintenance teams', 'مديري المرافق وفرق الصيانة', 'Saudi Arabia', 'السعودية', 'Plumbing Services', 'reliable-plumbing-services-by-premium-support-facility-management-ltd-premium-sa.com.jpg', '/service/mep-contracting', '/locations/facility-management-services-saudi-arabia'),
            'electrical-maintenance-services-saudi-arabia-business-sites' => $this->topic('Electrical Maintenance Services in Saudi Arabia for Business Sites', 'خدمات الصيانة الكهربائية في السعودية لمواقع الأعمال', 'electrical maintenance coordination for business sites and commercial buildings', 'تنسيق الصيانة الكهربائية لمواقع الأعمال والمباني التجارية', 'technical supervisors and operations teams', 'المشرفين الفنيين وفرق التشغيل', 'Saudi Arabia', 'السعودية', 'Electrical Services', 'electrical-technician-services-in-saudi-arabia-premium-sa.com.jpg', '/service/mep-contracting', '/locations/facility-management-services-saudi-arabia'),
            'uniform-workwear-supply-facility-teams-ksa' => $this->topic('Uniform and Workwear Supply for Facility Teams in KSA', 'توريد الزي الموحد وملابس العمل لفرق المرافق في السعودية', 'uniform and workwear planning for facility and service teams', 'تخطيط الزي الموحد وملابس العمل لفرق المرافق والخدمات', 'facility operators and workforce managers', 'مشغلي المرافق ومديري القوى العاملة', 'Saudi Arabia', 'السعودية', 'Uniform & Workwear', $uniform, '/service/regarding-garments', '/locations/facility-management-services-saudi-arabia'),
            'event-support-manpower-riyadh-jeddah-corporate-operations' => $this->topic('Event Support Manpower in Riyadh and Jeddah for Corporate Operations', 'قوى عاملة لدعم الفعاليات في الرياض وجدة للعمليات المؤسسية', 'temporary manpower and operational support for corporate event requirements', 'قوى عاملة مؤقتة ودعم تشغيلي لمتطلبات الفعاليات المؤسسية', 'corporate operations teams and hospitality coordinators', 'فرق العمليات المؤسسية ومنسقي الضيافة', 'Riyadh and Jeddah', 'الرياض وجدة', 'Event Support Manpower', $hospitality, '/service/event-management', '/locations/facility-management-services-saudi-arabia'),
            'recruitment-workforce-supply-services-saudi-projects' => $this->topic('Recruitment and Workforce Supply Services for Saudi Projects', 'خدمات التوظيف وتوريد القوى العاملة للمشاريع السعودية', 'recruitment support and workforce deployment for project-based requirements', 'دعم التوظيف وتوفير القوى العاملة لمتطلبات المشاريع', 'project owners and procurement teams', 'ملاك المشاريع وفرق المشتريات', 'Saudi Arabia', 'السعودية', 'Recruitment & Workforce Supply', $manpower, '/service/recruitment', '/locations/facility-management-services-saudi-arabia'),
            'carpet-upholstery-cleaning-hotels-jeddah-makkah-madinah' => $this->topic('Carpet and Upholstery Cleaning for Hotels in Jeddah, Makkah, and Madinah', 'تنظيف السجاد والمفروشات للفنادق في جدة ومكة والمدينة', 'carpet and upholstery cleaning support for hospitality facilities', 'دعم تنظيف السجاد والمفروشات لمرافق الضيافة', 'hotel operators and housekeeping managers', 'مشغلي الفنادق ومديري التدبير', 'Jeddah, Makkah, and Madinah', 'جدة ومكة والمدينة', 'Carpet & Upholstery Cleaning', $cleaning, '/service/carpet-cleaning', '/locations/cleaning-services-jeddah'),
            'facility-management-retail-malls-riyadh-jeddah' => $this->topic('Facility Management for Retail Malls in Riyadh and Jeddah', 'إدارة المرافق للمراكز التجارية في الرياض وجدة', 'facility management support for retail malls and high-traffic commercial properties', 'دعم إدارة المرافق للمراكز التجارية والممتلكات ذات الحركة العالية', 'retail operators and property managers', 'مشغلي التجزئة ومديري العقارات', 'Riyadh and Jeddah', 'الرياض وجدة', 'Facility Management', $facility, '/service/facilities-management', '/locations/facility-management-company-riyadh'),
            'facility-management-warehouses-logistics-dammam-khobar-jubail' => $this->topic('Facility Management for Warehouses and Logistics Sites in Dammam, Khobar, and Jubail', 'إدارة المرافق للمستودعات والمواقع اللوجستية في الدمام والخبر والجبيل', 'facility and manpower support for warehouses and logistics environments', 'دعم المرافق والقوى العاملة للمستودعات والبيئات اللوجستية', 'warehouse operators and logistics leaders', 'مشغلي المستودعات وقادة اللوجستيات', 'Dammam, Khobar, and Jubail', 'الدمام والخبر والجبيل', 'Facility Management', $warehouse, '/service/facilities-management', '/locations/facility-management-company-dammam'),
        ];
    }

    private function topic(string $title, string $titleAr, string $focus, string $focusAr, string $audience, string $audienceAr, string $city, string $cityAr, string $category, string $image, string $serviceUrl, string $locationUrl): array
    {
        return [
            'title' => $title,
            'title_ar' => $titleAr,
            'focus' => $focus,
            'focus_ar' => $focusAr,
            'audience' => $audience,
            'audience_ar' => $audienceAr,
            'city' => $city,
            'city_ar' => $cityAr,
            'category' => $category,
            'image' => $image,
            'service_url' => $serviceUrl,
            'location_url' => $locationUrl,
        ];
    }

    private function summary(array $topic): string
    {
        return "PSFM explains {$topic['focus']} for {$topic['audience']} in {$topic['city']}, with guidance on scope planning, supervision, mobilization, site coordination, and quotation readiness.";
    }

    private function summaryAr(array $topic): string
    {
        return "توضح PSFM {$topic['focus_ar']} لخدمة {$topic['audience_ar']} في {$topic['city_ar']} مع إرشادات حول تخطيط النطاق والإشراف والحشد وتنسيق الموقع وجاهزية عرض السعر.";
    }

    private function metaDescription(array $topic): string
    {
        return Str::limit("PSFM guide to {$topic['category']} in {$topic['city']}: scope planning, manpower coordination, site readiness, and quotation steps for Saudi operations.", 155, '');
    }

    private function metaDescriptionAr(array $topic): string
    {
        return Str::limit("دليل PSFM حول {$topic['category']} في {$topic['city_ar']}: تخطيط النطاق وتنسيق القوى العاملة وجاهزية الموقع وخطوات عرض السعر.", 155, '');
    }

    private function keywords(array $topic): string
    {
        return implode(', ', array_unique([
            Str::lower($topic['category']),
            Str::lower($topic['city']),
            'PSFM',
            'facility management Saudi Arabia',
            'manpower supply Saudi Arabia',
            'cleaning services KSA',
            'maintenance services KSA',
            'Saudi Arabia facility services',
        ]));
    }

    private function keywordsAr(array $topic): string
    {
        return implode('، ', array_unique([
            $topic['category'],
            $topic['city_ar'],
            'PSFM',
            'إدارة المرافق في السعودية',
            'توريد القوى العاملة في السعودية',
            'خدمات التنظيف في السعودية',
            'خدمات الصيانة في السعودية',
        ]));
    }

    private function body(array $topic): string
    {
        return <<<HTML
<p>{$this->summary($topic)}</p>
<h2>Service planning for {$topic['city']}</h2>
<p>Business facilities, hospitality operations, industrial sites, warehouses, and project environments in {$topic['city']} need clear service planning before mobilization. A dependable service request should define the scope, site location, working schedule, workforce quantity if applicable, access requirements, and the expected contract model.</p>
<p>For {$topic['audience']}, {$topic['focus']} should not be treated as a generic request. The best results come from matching the right service team, supervision model, and communication process to the operating environment.</p>
<h2>What PSFM helps clients coordinate</h2>
<ul>
    <li>Reviewing the site requirement and matching it to the correct facility, manpower, cleaning, maintenance, or technical support scope.</li>
    <li>Planning monthly, short-term, urgent, and project-based support according to the operating need.</li>
    <li>Coordinating manpower quantity, shift expectations, service frequency, and supervision requirements.</li>
    <li>Supporting commercial buildings, hospitality facilities, warehouses, logistics sites, industrial environments, and project locations where the scope is suitable.</li>
    <li>Preparing a clearer quotation request so procurement and operations teams can compare scope, timing, and delivery expectations.</li>
</ul>
<h2>Quotation checklist</h2>
<p>Before requesting a quotation, prepare the city, site location, service category, preferred start date, expected contract type, manpower quantity if needed, working hours, safety requirements, and any access limitations. If the site needs more than one service, separate the requirement into daily, weekly, monthly, and project-based needs.</p>
<h2>Related PSFM pages</h2>
<p>Explore the relevant service page for <a href="{$topic['service_url']}">{$topic['category']}</a>, review the location page for <a href="{$topic['location_url']}">{$topic['city']} service coverage</a>, browse all <a href="/service">PSFM services</a>, or <a href="/contact">contact PSFM for a quotation</a>.</p>
HTML;
    }

    private function bodyAr(array $topic): string
    {
        return <<<HTML
<p>{$this->summaryAr($topic)}</p>
<h2>تخطيط الخدمة في {$topic['city_ar']}</h2>
<p>تحتاج المرافق التجارية وعمليات الضيافة والمواقع الصناعية والمستودعات وبيئات المشاريع في {$topic['city_ar']} إلى تخطيط واضح قبل الحشد. يجب أن يحدد طلب الخدمة نطاق العمل وموقع الخدمة وجدول العمل وعدد العمالة عند الحاجة ومتطلبات الدخول ونوع العقد المتوقع.</p>
<p>بالنسبة إلى {$topic['audience_ar']}، لا ينبغي التعامل مع {$topic['focus_ar']} كطلب عام. تتحقق أفضل النتائج عند ربط فريق الخدمة المناسب ونموذج الإشراف وآلية التواصل مع طبيعة الموقع التشغيلي.</p>
<h2>ما الذي تساعد PSFM في تنسيقه</h2>
<ul>
    <li>مراجعة احتياج الموقع وربطه بنطاق إدارة المرافق أو القوى العاملة أو التنظيف أو الصيانة أو الدعم الفني المناسب.</li>
    <li>تخطيط الدعم الشهري أو قصير المدى أو العاجل أو القائم على المشاريع حسب الاحتياج التشغيلي.</li>
    <li>تنسيق عدد العمالة وتوقعات الورديات وتكرار الخدمة ومتطلبات الإشراف.</li>
    <li>دعم المباني التجارية ومرافق الضيافة والمستودعات والمواقع اللوجستية والبيئات الصناعية ومواقع المشاريع عندما يكون النطاق مناسباً.</li>
    <li>تجهيز طلب عرض سعر أوضح حتى تتمكن فرق المشتريات والتشغيل من مقارنة النطاق والتوقيت وتوقعات التنفيذ.</li>
</ul>
<h2>قائمة تجهيز عرض السعر</h2>
<p>قبل طلب عرض السعر، جهز المدينة وموقع العمل وفئة الخدمة وتاريخ البدء المتوقع ونوع العقد وعدد العمالة عند الحاجة وساعات العمل ومتطلبات السلامة وأي قيود خاصة بالدخول. إذا كان الموقع يحتاج إلى أكثر من خدمة، فمن الأفضل تقسيم المتطلبات إلى يومية وأسبوعية وشهرية ومرتبطة بالمشروع.</p>
<h2>صفحات PSFM ذات الصلة</h2>
<p>استعرض صفحة الخدمة ذات الصلة <a href="{$topic['service_url']}">{$topic['category']}</a>، وراجع صفحة التغطية المحلية <a href="{$topic['location_url']}">خدمة {$topic['city_ar']}</a>، وتصفح جميع <a href="/service">خدمات PSFM</a>، أو <a href="/contact">تواصل مع PSFM لطلب عرض سعر</a>.</p>
HTML;
    }
}
