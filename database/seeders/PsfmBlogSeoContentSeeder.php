<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmBlogSeoContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->topics() as $slug => $topic) {
            $blog = Blog::firstOrNew(['slug' => $slug]);
            $now = now();

            if (!$blog->exists) {
                $blog->created_at = $now;
            }

            $blog->fill([
                'title' => $topic['title'],
                'title_ar' => $topic['title_ar'],
                'sort_description' => $this->summary($topic),
                'sort_description_ar' => $this->summaryAr($topic),
                'description' => $this->body($topic),
                'description_ar' => $this->bodyAr($topic),
                'categories' => $topic['category'],
                'status' => 1,
                'meta_title' => $this->seoTitle($topic),
                'meta_title_ar' => $this->seoTitleAr($topic),
                'meta_keywords' => $this->keywords($topic),
                'meta_keywords_ar' => $this->keywordsAr($topic),
                'meta_description' => $this->metaDescription($topic),
                'meta_description_ar' => $this->metaDescriptionAr($topic),
                'updated_at' => $now,
            ]);

            if (!$blog->image) {
                $blog->image = $topic['image'];
            }

            $blog->save();
        }
    }

    private function topics(): array
    {
        $facilityImage = 'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam-premium-sa.com.jpg';
        $manpowerImage = 'best-manpower-supply-services-in-saudi-arabia-premium-sa.com.jpg';
        $cleaningImage = 'best-cleaning-services-in-saudi-arabia-premium-sa.com.jpg';
        $maintenanceImage = 'best-maintenance-operation-services-in-saudi-arabia-premium-sa.com.jpg';
        $technicalImage = 'technical-maintenance-services-in-saudi-arabia-premium-sa.com.jpg';
        $warehouseImage = 'warehouse-manpower-saudi-arabia-premium-sa.com.jpg';
        $hospitalityImage = 'hospitality-staffing-saudi-arabia-premium-sa.com.jpg';
        $careerImage = 'apply-jobs-in-saudi-arabia-premium-sa.com.jpg';

        return [
            'apply-jobs-in-saudi-arabia' => $this->topic('Facility Management Jobs and Workforce Careers in Saudi Arabia', 'وظائف إدارة المرافق وفرص القوى العاملة في السعودية', 'career pathways for facility, cleaning, maintenance, and site support teams', 'مسارات العمل في إدارة المرافق والتنظيف والصيانة ودعم المواقع', 'job seekers and operational teams', 'الباحثين عن عمل وفرق التشغيل', 'Saudi Arabia', 'المملكة العربية السعودية', 'Careers', $careerImage, '/job-apply'),
            'benefits-of-outsourcing-manpower-saudi-arabia' => $this->topic('Benefits of Outsourcing Manpower Support in Saudi Arabia', 'فوائد الاستعانة بدعم القوى العاملة في السعودية', 'outsourced manpower planning for commercial and industrial operations', 'تخطيط توريد القوى العاملة للعمليات التجارية والصناعية', 'procurement teams and operations managers', 'فرق المشتريات ومديري العمليات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', $manpowerImage, '/service/manpower-supply-services'),
            'best-cleaning-services-in-saudi-arabia' => $this->topic('Commercial Cleaning Services in Saudi Arabia for Active Facilities', 'خدمات التنظيف التجاري في السعودية للمرافق العاملة', 'commercial cleaning routines for offices, facilities, and project sites', 'خطط التنظيف التجاري للمكاتب والمرافق ومواقع المشاريع', 'property managers and facility operators', 'مديري العقارات ومشغلي المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Cleaning Services', $cleaningImage, '/service/specialized-cleaning-services'),
            'best-cleaning-services-in-saudi-arabia-afdl-khdmat-altnthyf-fy-almmlk-alaarby-alsaaody' => $this->topic('Cleaning Services in Saudi Arabia for Business Facilities', 'خدمات تنظيف المرافق التجارية في السعودية', 'cleaning service planning for business facilities and client-facing environments', 'تخطيط خدمات التنظيف للمرافق التجارية والبيئات التي تستقبل العملاء', 'commercial and hospitality clients', 'عملاء القطاع التجاري والضيافة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Cleaning Services', $cleaningImage, '/service/specialized-cleaning-services'),
            'best-facility-management-company-in-saudi-arabia-ksa' => $this->topic('Facility Management Company in Saudi Arabia for B2B Clients', 'شركة إدارة مرافق في السعودية لعملاء الأعمال', 'integrated facility management for business-critical sites', 'إدارة مرافق متكاملة للمواقع الحيوية للأعمال', 'commercial, industrial, and project-based clients', 'العملاء التجاريين والصناعيين وأصحاب المشاريع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Facility Management', $facilityImage, '/service/facilities-management'),
            'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam' => $this->topic('Facility Management Support Across Jeddah, Riyadh, and Dammam', 'دعم إدارة المرافق في جدة والرياض والدمام', 'facility management coverage across major Saudi business locations', 'تغطية إدارة المرافق في أهم المدن التجارية في السعودية', 'multi-site operators and procurement teams', 'مشغلي المواقع المتعددة وفرق المشتريات', 'Jeddah, Riyadh, and Dammam', 'جدة والرياض والدمام', 'Facility Management', $facilityImage, '/locations/facility-management-services-saudi-arabia'),
            'best-facility-management-company-saudi-arabia' => $this->topic('Choosing a Facility Management Company in Saudi Arabia', 'اختيار شركة إدارة مرافق في السعودية', 'selection criteria for dependable facility management partners', 'معايير اختيار شركاء إدارة مرافق موثوقين', 'business decision-makers and property teams', 'صناع القرار وفرق إدارة العقارات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Facility Management', $facilityImage, '/service/facilities-management'),
            'best-home-cleaning-services-in-jeddah' => $this->topic('Cleaning and Housekeeping Support for Managed Properties in Jeddah', 'دعم التنظيف والتدبير للمجمعات والمرافق في جدة', 'cleaning and housekeeping support for managed residential compounds and business properties', 'دعم التنظيف والتدبير للمجمعات السكنية المدارة والمرافق التجارية', 'compound managers and facility teams', 'مديري المجمعات وفرق المرافق', 'Jeddah', 'جدة', 'Cleaning Services', $cleaningImage, '/locations/cleaning-services-jeddah'),
            'best-maintenance-operation-services-in-saudi-arabia' => $this->topic('Maintenance and Operations Support Services in Saudi Arabia', 'خدمات دعم الصيانة والتشغيل في السعودية', 'maintenance coordination for active commercial, hospitality, and industrial facilities', 'تنسيق الصيانة للمرافق التجارية والصناعية والضيافة العاملة', 'operations managers and facility leaders', 'مديري العمليات وقادة المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Building Maintenance', $maintenanceImage, '/service/maintenance-operation-services'),
            'best-manpower-supply-services-in-saudi-arabia' => $this->topic('Manpower Supply Services in Saudi Arabia for Operational Sites', 'خدمات توريد القوى العاملة في السعودية للمواقع التشغيلية', 'reliable manpower deployment for facilities, warehouses, cleaning, and technical support', 'توفير قوى عاملة موثوقة للمرافق والمستودعات والتنظيف والدعم الفني', 'procurement and site operations teams', 'فرق المشتريات وتشغيل المواقع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', $manpowerImage, '/service/manpower-supply-services'),
            'choose-manpower-supply-company-jeddah' => $this->topic('How to Choose a Manpower Supply Company in Jeddah', 'كيفية اختيار شركة توريد قوى عاملة في جدة', 'workforce supplier evaluation for Jeddah commercial and project operations', 'تقييم موردي القوى العاملة للعمليات التجارية والمشاريع في جدة', 'Jeddah business operators and project teams', 'مشغلي الأعمال وفرق المشاريع في جدة', 'Jeddah', 'جدة', 'Manpower Supply', $manpowerImage, '/locations/manpower-supply-company-jeddah'),
            'choose-manpower-supply-company-saudi-arabia' => $this->topic('How to Choose a Manpower Supply Company in Saudi Arabia', 'كيفية اختيار شركة توريد قوى عاملة في السعودية', 'manpower supplier selection across Saudi business and industrial markets', 'اختيار موردي القوى العاملة في الأسواق التجارية والصناعية السعودية', 'procurement leaders and site managers', 'قادة المشتريات ومديري المواقع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', $manpowerImage, '/service/manpower-supply-services'),
            'civil-and-mechanical-construction' => $this->topic('Civil Works and Technical Contracting Support in Saudi Arabia', 'الأعمال المدنية والدعم الفني للمقاولات في السعودية', 'civil works, technical coordination, and site support for facility upgrades', 'الأعمال المدنية والتنسيق الفني ودعم المواقع لتطوير المرافق', 'contractors and facility owners', 'المقاولين وملاك المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Civil Works', 'civil-and-mechanical-construction-premium-sa.com.jpg', '/service/civil-construction'),
            'commercial-cleaning-services-jeddah-business-planning' => $this->topic('Commercial Cleaning Services in Jeddah for Business Planning', 'خدمات التنظيف التجاري في جدة لتخطيط الأعمال', 'cleaning service planning for offices, retail, hospitality, and business properties', 'تخطيط خدمات التنظيف للمكاتب والتجزئة والضيافة والمرافق التجارية', 'Jeddah facility and property teams', 'فرق المرافق والعقارات في جدة', 'Jeddah', 'جدة', 'Cleaning Services', $cleaningImage, '/locations/cleaning-services-jeddah'),
            'construction-consultancy-services-in-saudi-arabia' => $this->topic('Construction and Contracting Support Services in Saudi Arabia', 'خدمات دعم الإنشاءات والمقاولات في السعودية', 'practical contracting support for repairs, fit-out, handover, and project scopes', 'دعم مقاولات عملي للإصلاحات والتجهيز والتسليم ونطاقات المشاريع', 'project owners and contractors', 'ملاك المشاريع والمقاولين', 'Saudi Arabia', 'المملكة العربية السعودية', 'Contracting Solutions', 'construction-consultancy-services-in-saudi-arabia-premium-sa.com.jpg', '/service/civil-construction'),
            'electrical-technician-services-in-saudi-arabia' => $this->topic('Electrical Maintenance Support Services in Saudi Arabia', 'خدمات دعم الصيانة الكهربائية في السعودية', 'electrical support coordination for facilities, project sites, and operational buildings', 'تنسيق الدعم الكهربائي للمرافق ومواقع المشاريع والمباني التشغيلية', 'facility managers and technical teams', 'مديري المرافق والفرق الفنية', 'Saudi Arabia', 'المملكة العربية السعودية', 'Electrical Services', 'electrical-technician-services-in-saudi-arabia-premium-sa.com.jpg', '/service/mep-contracting'),
            'facility-management-cleaning-hvac-manpower-saudi-arabia' => $this->topic('Facility Management, Cleaning, HVAC, and Manpower Support in Saudi Arabia', 'إدارة المرافق والتنظيف والـ HVAC والقوى العاملة في السعودية', 'integrated facility, cleaning, HVAC, and manpower support for Saudi operations', 'دعم متكامل لإدارة المرافق والتنظيف والـ HVAC والقوى العاملة للعمليات السعودية', 'commercial and industrial operators', 'مشغلي القطاع التجاري والصناعي', 'Saudi Arabia', 'المملكة العربية السعودية', 'Facility Management', $facilityImage, '/service/facilities-management'),
            'facility-management-company-riyadh-growing-operations' => $this->topic('Facility Management Company in Riyadh for Growing Operations', 'شركة إدارة مرافق في الرياض للعمليات المتنامية', 'facility management planning for expanding corporate and commercial operations', 'تخطيط إدارة المرافق للعمليات المؤسسية والتجارية المتنامية', 'Riyadh corporate and property teams', 'فرق الشركات والعقارات في الرياض', 'Riyadh', 'الرياض', 'Facility Management', 'facility-management-services-in-riyadh-for-enterprises-premium-sa.com.jpg', '/locations/facility-management-company-riyadh'),
            'facility-management-services-dammam-industrial-commercial-sites' => $this->topic('Facility Management Services in Dammam for Industrial and Commercial Sites', 'خدمات إدارة المرافق في الدمام للمواقع الصناعية والتجارية', 'facility support for Dammam industrial, logistics, and commercial facilities', 'دعم المرافق في الدمام للمواقع الصناعية واللوجستية والتجارية', 'Eastern Province operations teams', 'فرق العمليات في المنطقة الشرقية', 'Dammam', 'الدمام', 'Facility Management', $facilityImage, '/locations/facility-management-company-dammam'),
            'facility-management-services-in-jeddah' => $this->topic('Facility Management Services in Jeddah for Commercial Sites', 'خدمات إدارة المرافق في جدة للمواقع التجارية', 'facility management support for offices, hospitality facilities, retail properties, and project sites', 'دعم إدارة المرافق للمكاتب ومرافق الضيافة ومواقع التجزئة والمشاريع', 'Jeddah property and operations teams', 'فرق العقارات والعمليات في جدة', 'Jeddah', 'جدة', 'Facility Management', 'facility-management-services-in-jeddah-premium-sa.com.jpg', '/locations/facility-management-company-jeddah'),
            'facility-management-services-in-riyadh-for-enterprises' => $this->topic('Facility Management Services in Riyadh for Enterprises', 'خدمات إدارة المرافق في الرياض للشركات', 'enterprise facility support for corporate offices, commercial sites, and managed properties', 'دعم مرافق الشركات للمكاتب والمواقع التجارية والعقارات المدارة', 'Riyadh enterprise clients', 'عملاء الشركات في الرياض', 'Riyadh', 'الرياض', 'Facility Management', 'facility-management-services-in-riyadh-for-enterprises-premium-sa.com.jpg', '/locations/facility-management-company-riyadh'),
            'facility-management-services-jeddah-commercial-project-sites' => $this->topic('Facility Management Services in Jeddah for Commercial and Project Sites', 'خدمات إدارة المرافق في جدة للمواقع التجارية ومواقع المشاريع', 'site-focused facility management for Jeddah business and project environments', 'إدارة مرافق مركزة على المواقع التجارية ومواقع المشاريع في جدة', 'project teams and commercial operators', 'فرق المشاريع والمشغلين التجاريين', 'Jeddah', 'جدة', 'Facility Management', 'facility-management-services-in-jeddah-premium-sa.com.jpg', '/locations/facility-management-company-jeddah'),
            'from-struggle-to-strength-the-psfm-journey-in-saudi-arabia' => $this->topic('PSFM Journey in Saudi Facility Management and Workforce Support', 'مسيرة PSFM في إدارة المرافق ودعم القوى العاملة في السعودية', 'the PSFM service approach for disciplined facility and workforce support', 'نهج PSFM في دعم المرافق والقوى العاملة بانضباط تشغيلي', 'clients evaluating long-term service partners', 'العملاء الذين يقيّمون شركاء خدمة طويل الأمد', 'Saudi Arabia', 'المملكة العربية السعودية', 'Company Insights', 'from-struggle-to-strength-the-psfm-journey-in-saudi-arabia-premium-sa.com.jpg', '/about'),
            'future-of-facility-management-services-in-saudi-arabia' => $this->topic('The Future of Facility Management Services in Saudi Arabia', 'مستقبل خدمات إدارة المرافق في السعودية', 'facility management trends shaped by operational readiness, manpower planning, and technical support', 'اتجاهات إدارة المرافق القائمة على الجاهزية التشغيلية وتخطيط القوى العاملة والدعم الفني', 'business leaders and property operators', 'قادة الأعمال ومشغلي العقارات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Facility Management', 'future-of-facility-management-services-in-saudi-arabia-premium-sa.com.jpg', '/service/facilities-management'),
            'heavy-labour-services' => $this->topic('Heavy Labour and Site Support Manpower in Saudi Arabia', 'العمالة الثقيلة ودعم المواقع في السعودية', 'site labour support for material movement, loading, logistics, and project operations', 'دعم العمالة للمواقع في نقل المواد والتحميل واللوجستيات وتشغيل المشاريع', 'warehouses, logistics teams, and project sites', 'المستودعات وفرق اللوجستيات ومواقع المشاريع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Loading & Unloading Labour', 'heavy-labour-services-premium-sa.com.jpg', '/service/loading-unloading-labour-ksa'),
            'hospitality-staffing-saudi-arabia' => $this->topic('Hospitality Staffing and Soft Services Support in Saudi Arabia', 'دعم التوظيف والضيافة والخدمات المساندة في السعودية', 'hospitality workforce, housekeeping, cleaning, and guest-facing operational support', 'دعم قوى عاملة للضيافة والتدبير والتنظيف والعمليات التي تواجه الضيوف', 'hotels and hospitality operators', 'الفنادق ومشغلي الضيافة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Housekeeping & Soft Services', $hospitalityImage, '/service/soft-services-housekeeping'),
            'housekeeping-services-in-saudi-arabia' => $this->topic('Housekeeping Services in Saudi Arabia for Commercial and Hospitality Facilities', 'خدمات التدبير في السعودية للمرافق التجارية والضيافة', 'housekeeping routines for business, hospitality, and managed facilities', 'روتين التدبير للمرافق التجارية والضيافة والمرافق المدارة', 'facility and hospitality managers', 'مديري المرافق والضيافة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Housekeeping Services', 'housekeeping-services-in-saudi-arabia-premium-sa.com.jpg', '/service/soft-services-housekeeping'),
            'how-psfm-delivers-exceptional-services-when-you-need-them-most' => $this->topic('How PSFM Coordinates Facility and Manpower Support When It Matters', 'كيف تنسق PSFM دعم المرافق والقوى العاملة عند الحاجة', 'responsive coordination for urgent facility, manpower, cleaning, and technical requirements', 'تنسيق سريع لمتطلبات المرافق والقوى العاملة والتنظيف والدعم الفني', 'clients with time-sensitive requirements', 'العملاء ذوي المتطلبات العاجلة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Operational Support', 'how-psfm-delivers-exceptional-services-when-you-need-them-most-premium-sa.com.jpg', '/contact'),
            'hvac-maintenance-services-jeddah-active-facilities' => $this->topic('HVAC Maintenance Services in Jeddah for Active Facilities', 'خدمات صيانة HVAC في جدة للمرافق العاملة', 'AC and HVAC maintenance planning for commercial and hospitality facilities', 'تخطيط صيانة التكييف والـ HVAC للمرافق التجارية والضيافة', 'Jeddah facility managers and technical teams', 'مديري المرافق والفرق الفنية في جدة', 'Jeddah', 'جدة', 'HVAC Maintenance', $maintenanceImage, '/locations/hvac-maintenance-company-jeddah'),
            'industrial-manpower-supply-jubail-workforce-support' => $this->topic('Industrial Manpower Supply in Jubail for Workforce Support', 'توريد القوى العاملة الصناعية في الجبيل لدعم التشغيل', 'industrial workforce support for plants, warehouses, logistics, and project sites', 'دعم قوى عاملة صناعية للمصانع والمستودعات واللوجستيات والمشاريع', 'Jubail industrial and project operators', 'مشغلي الصناعة والمشاريع في الجبيل', 'Jubail', 'الجبيل', 'Industrial Manpower', $warehouseImage, '/locations/industrial-manpower-supply-jubail'),
            'manpower-and-facility-services-across-saudi-arabia' => $this->topic('Manpower and Facility Services Across Saudi Arabia', 'خدمات القوى العاملة والمرافق في أنحاء السعودية', 'combined facility and manpower support for multi-sector operations', 'دعم متكامل للمرافق والقوى العاملة للعمليات متعددة القطاعات', 'multi-site clients and procurement teams', 'العملاء متعددي المواقع وفرق المشتريات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Facility Management', 'manpower-and-facility-services-across-saudi-arabia-premium-sa.com.jpg', '/locations/facility-management-services-saudi-arabia'),
            'message-from-the-managing-director' => $this->topic('A Practical Message on PSFM Service Commitment in Saudi Arabia', 'رسالة عملية حول التزام PSFM بالخدمة في السعودية', 'service commitment, operational discipline, and client-focused support', 'الالتزام بالخدمة والانضباط التشغيلي ودعم العملاء', 'clients and business partners', 'العملاء وشركاء الأعمال', 'Saudi Arabia', 'المملكة العربية السعودية', 'Company Insights', 'message-from-the-managing-director-premium-sa.com.jpg', '/about'),
            'overseas-recruitment-from-bangladesh-to-saudi-arabia' => $this->topic('Recruitment and Workforce Mobilization for Saudi Operations', 'التوظيف وتحريك القوى العاملة للعمليات في السعودية', 'workforce sourcing, recruitment coordination, and manpower mobilization for Saudi operations', 'استقطاب القوى العاملة وتنسيق التوظيف والتحريك للعمليات السعودية', 'manpower planners and operations teams', 'مخططي القوى العاملة وفرق العمليات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Recruitment & Workforce Supply', 'overseas-recruitment-from-bangladesh-to-saudi-arabia-premium-sa.com.jpg', '/service/recruitment'),
            'pantry-office-boy-services-in-saudi-arabia' => $this->topic('Office Support and Pantry Manpower Services in Saudi Arabia', 'خدمات دعم المكاتب وعمالة البوفيه في السعودية', 'office support manpower for corporate environments and managed facilities', 'قوى عاملة لدعم المكاتب والبيئات المؤسسية والمرافق المدارة', 'corporate offices and facility teams', 'المكاتب المؤسسية وفرق المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', 'pantry-office-boy-services-in-saudi-arabia-premium-sa.com.jpg', '/service/manpower-supply-services'),
            'professional-baristas-by-premium-support-facility-management-ltd' => $this->topic('Hospitality Support Manpower for Corporate and Guest-Facing Facilities', 'قوى عاملة لدعم الضيافة في المرافق المؤسسية', 'hospitality support manpower for corporate, accommodation, and guest-facing operations', 'قوى عاملة لدعم الضيافة للعمليات المؤسسية والسكنية والتي تستقبل الضيوف', 'hospitality and corporate facility operators', 'مشغلي الضيافة والمرافق المؤسسية', 'Saudi Arabia', 'المملكة العربية السعودية', 'Hospitality Support', 'professional-baristas-by-premium-support-facility-management-ltd-premium-sa.com.jpg', '/service/soft-services-housekeeping'),
            'professional-cleaning-services-in-riyadh' => $this->topic('Professional Cleaning Services in Riyadh for Business Facilities', 'خدمات تنظيف احترافية في الرياض للمرافق التجارية', 'cleaning service coordination for offices, retail sites, hospitality, and managed facilities', 'تنسيق خدمات التنظيف للمكاتب ومواقع التجزئة والضيافة والمرافق المدارة', 'Riyadh property and facility teams', 'فرق العقارات والمرافق في الرياض', 'Riyadh', 'الرياض', 'Cleaning Services', 'professional-cleaning-services-in-riyadh-premium-sa.com.jpg', '/locations/facility-management-company-riyadh'),
            'professional-home-painting-services-in-jeddah' => $this->topic('Painting and Civil Works Support for Managed Facilities in Jeddah', 'دعم الدهانات والأعمال المدنية للمرافق المدارة في جدة', 'painting, touch-up, civil repair, and facility improvement support', 'دعم الدهانات والإصلاحات المدنية وتحسينات المرافق', 'Jeddah property managers and project teams', 'مديري العقارات وفرق المشاريع في جدة', 'Jeddah', 'جدة', 'Civil Works', 'professional-home-painting-services-in-jeddah-premium-sa.com.jpg', '/service/civil-construction'),
            'professional-home-repair-maintenance-services-in-saudi-arabia' => $this->topic('Building Repair and Maintenance Services in Saudi Arabia', 'خدمات إصلاح وصيانة المباني في السعودية', 'repair and maintenance support for buildings, facilities, compounds, and project sites', 'دعم الإصلاح والصيانة للمباني والمرافق والمجمعات ومواقع المشاريع', 'facility owners and property operators', 'ملاك المرافق ومشغلي العقارات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Building Maintenance', 'professional-home-repair-maintenance-services-in-saudi-arabia-premium-sa.com.jpg', '/service/maintenance-operation-services'),
            'professional-manpower-supply-services-in-ksa' => $this->topic('Professional Manpower Supply Services in KSA', 'خدمات توريد قوى عاملة احترافية في السعودية', 'professional workforce supply for commercial, industrial, logistics, and project requirements', 'توريد قوى عاملة احترافية للمتطلبات التجارية والصناعية واللوجستية والمشاريع', 'Saudi procurement and site teams', 'فرق المشتريات والمواقع في السعودية', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', 'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg', '/service/manpower-supply-services'),
            'professional-manpower-supply-services-in-saudi-arabia' => $this->topic('Professional Manpower Supply Services in Saudi Arabia', 'خدمات توريد قوى عاملة احترافية في المملكة العربية السعودية', 'workforce supply for facility operations, logistics, cleaning, and technical support', 'توريد قوى عاملة لتشغيل المرافق واللوجستيات والتنظيف والدعم الفني', 'business clients and project operators', 'عملاء الأعمال ومشغلي المشاريع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', 'professional-manpower-supply-services-in-saudi-arabia-premium-sa.com.jpg', '/service/manpower-supply-services'),
            'professional-manpower-technical-services-in-saudi-arabia' => $this->topic('Technical Manpower Services in Saudi Arabia', 'خدمات القوى العاملة الفنية في السعودية', 'technical manpower support for maintenance, MEP, HVAC, plumbing, and electrical needs', 'دعم القوى العاملة الفنية للصيانة والـ MEP والـ HVAC والسباكة والكهرباء', 'technical managers and facility operators', 'مديري التقنية ومشغلي المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Technical Manpower', 'professional-manpower-technical-services-in-saudi-arabia-premium-sa.com.jpg', '/service/mep-contracting'),
            'professional-office-cleaning-services-in-saudi-arabia' => $this->topic('Office Cleaning Services in Saudi Arabia for Corporate Facilities', 'خدمات تنظيف المكاتب في السعودية للمرافق المؤسسية', 'office cleaning routines for corporate environments and managed business facilities', 'روتين تنظيف المكاتب للبيئات المؤسسية والمرافق التجارية المدارة', 'corporate offices and facility teams', 'المكاتب المؤسسية وفرق المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Office Cleaning', 'professional-office-cleaning-services-in-saudi-arabia-premium-sa.com.jpg', '/service/specialized-cleaning-services'),
            'professional-residential-cleaning-services' => $this->topic('Cleaning Support for Residential Compounds and Managed Properties', 'دعم التنظيف للمجمعات السكنية والعقارات المدارة', 'cleaning and housekeeping support for compounds, staff accommodation, and managed properties', 'دعم التنظيف والتدبير للمجمعات وسكن الموظفين والعقارات المدارة', 'compound managers and property teams', 'مديري المجمعات وفرق العقارات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Cleaning Services', 'professional-residential-cleaning-services-premium-sa.com.jpg', '/service/specialized-cleaning-services'),
            'professional-welding-services-in-saudi-arabia' => $this->topic('Technical Workforce and Welding Support in Saudi Arabia', 'دعم القوى العاملة الفنية وأعمال اللحام في السعودية', 'technical workforce coordination for maintenance, industrial, and project support scopes', 'تنسيق القوى العاملة الفنية لنطاقات الصيانة والصناعة ودعم المشاريع', 'industrial and contracting teams', 'فرق الصناعة والمقاولات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Technical Support', 'professional-welding-services-in-saudi-arabia-premium-sa.com.jpg', '/service/industrial-services'),
            'psfm-journey-to-facility-management-excellence-in-saudi-arabia' => $this->topic('PSFM and Facility Management Excellence in Saudi Arabia', 'PSFM وتميز إدارة المرافق في السعودية', 'PSFM service principles for reliable facility, manpower, and technical support', 'مبادئ خدمة PSFM لدعم المرافق والقوى العاملة والدعم الفني', 'commercial and industrial clients', 'العملاء التجاريين والصناعيين', 'Saudi Arabia', 'المملكة العربية السعودية', 'Company Insights', 'psfm-journey-to-facility-management-excellence-in-saudi-arabia-premium-sa.com.jpg', '/about'),
            'reliable-plumbing-services-by-premium-support-facility-management-ltd' => $this->topic('Plumbing Maintenance Support Services in Saudi Arabia', 'خدمات دعم صيانة السباكة في السعودية', 'plumbing support for commercial buildings, facilities, and operational sites', 'دعم السباكة للمباني التجارية والمرافق والمواقع التشغيلية', 'facility managers and property operators', 'مديري المرافق ومشغلي العقارات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Plumbing Services', 'reliable-plumbing-services-by-premium-support-facility-management-ltd-premium-sa.com.jpg', '/service/mep-contracting'),
            'skilled-vs-unskilled-manpower-in-saudi-arabia' => $this->topic('Skilled and General Manpower Planning in Saudi Arabia', 'تخطيط العمالة الماهرة والعامة في السعودية', 'planning skilled and general manpower for operational, maintenance, and project needs', 'تخطيط العمالة الماهرة والعامة لاحتياجات التشغيل والصيانة والمشاريع', 'manpower planners and project teams', 'مخططي القوى العاملة وفرق المشاريع', 'Saudi Arabia', 'المملكة العربية السعودية', 'Manpower Supply', 'skilled-vs-unskilled-manpower-in-saudi-arabia-premium-sa.com.jpg', '/service/manpower-supply-services'),
            'technical-maintenance-services-in-saudi-arabia' => $this->topic('Technical Maintenance Services in Saudi Arabia', 'خدمات الصيانة الفنية في السعودية', 'technical maintenance support for building systems, MEP, HVAC, plumbing, and electrical work', 'دعم الصيانة الفنية لأنظمة المباني والـ MEP والـ HVAC والسباكة والكهرباء', 'facility managers and technical supervisors', 'مديري المرافق والمشرفين الفنيين', 'Saudi Arabia', 'المملكة العربية السعودية', 'Technical Maintenance', $technicalImage, '/service/maintenance-operation-services'),
            'warehouse-manpower-saudi-arabia' => $this->topic('Warehouse Manpower Supply in Saudi Arabia', 'توريد عمالة المستودعات في السعودية', 'warehouse manpower for logistics, loading, unloading, sorting, and daily operations', 'عمالة مستودعات للوجستيات والتحميل والتفريغ والفرز والتشغيل اليومي', 'warehouse and logistics operators', 'مشغلي المستودعات واللوجستيات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Warehouse Manpower', $warehouseImage, '/service/warehouse-logistics-manpower'),

            'preventive-maintenance-commercial-facilities-saudi-arabia' => $this->topic('Preventive Maintenance for Commercial Facilities in Saudi Arabia', 'الصيانة الوقائية للمرافق التجارية في السعودية', 'preventive maintenance planning for commercial buildings and managed properties', 'تخطيط الصيانة الوقائية للمباني التجارية والعقارات المدارة', 'property managers and operations leaders', 'مديري العقارات وقادة العمليات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Building Maintenance', $maintenanceImage, '/service/maintenance-operation-services'),
            'soft-services-housekeeping-hospitality-facilities-ksa' => $this->topic('Soft Services and Housekeeping for Hospitality Facilities in KSA', 'الخدمات المساندة والتدبير لمرافق الضيافة في السعودية', 'soft services and housekeeping routines for hospitality and guest-facing environments', 'روتين الخدمات المساندة والتدبير لمرافق الضيافة والبيئات التي تستقبل الضيوف', 'hospitality operators and facility managers', 'مشغلي الضيافة ومديري المرافق', 'Saudi Arabia', 'المملكة العربية السعودية', 'Housekeeping Services', $hospitalityImage, '/service/soft-services-housekeeping'),
            'building-maintenance-checklist-jeddah-riyadh' => $this->topic('Building Maintenance Checklist for Property Managers in Jeddah and Riyadh', 'قائمة فحص صيانة المباني لمديري العقارات في جدة والرياض', 'building maintenance checklist planning for property managers in Saudi business cities', 'تخطيط قوائم فحص صيانة المباني لمديري العقارات في المدن التجارية السعودية', 'property managers in Jeddah and Riyadh', 'مديري العقارات في جدة والرياض', 'Jeddah and Riyadh', 'جدة والرياض', 'Building Maintenance', $maintenanceImage, '/service/maintenance-operation-services'),
            'mep-maintenance-planning-commercial-buildings-saudi-arabia' => $this->topic('MEP Maintenance Planning for Commercial Buildings in Saudi Arabia', 'تخطيط صيانة MEP للمباني التجارية في السعودية', 'MEP maintenance planning for commercial buildings, technical teams, and operating sites', 'تخطيط صيانة MEP للمباني التجارية والفرق الفنية والمواقع التشغيلية', 'facility managers and technical stakeholders', 'مديري المرافق وأصحاب المصلحة الفنيين', 'Saudi Arabia', 'المملكة العربية السعودية', 'MEP Maintenance', $technicalImage, '/service/mep-contracting'),
            'loading-unloading-labour-warehouses-ksa' => $this->topic('Loading and Unloading Labour Support for Warehouses in KSA', 'دعم عمالة التحميل والتفريغ للمستودعات في السعودية', 'loading and unloading labour support for warehouses, logistics yards, and project sites', 'دعم عمالة التحميل والتفريغ للمستودعات وساحات اللوجستيات ومواقع المشاريع', 'warehouse and logistics supervisors', 'مشرفي المستودعات واللوجستيات', 'Saudi Arabia', 'المملكة العربية السعودية', 'Loading & Unloading Labour', $warehouseImage, '/service/loading-unloading-labour-ksa'),
            'uniform-workwear-standards-facility-teams-saudi-arabia' => $this->topic('Uniform and Workwear Standards for Facility Teams in Saudi Arabia', 'معايير الزي الموحد وملابس العمل لفرق المرافق في السعودية', 'uniform and workwear planning for facility, housekeeping, cleaning, and site teams', 'تخطيط الزي الموحد وملابس العمل لفرق المرافق والتدبير والتنظيف والمواقع', 'facility operators and workforce managers', 'مشغلي المرافق ومديري القوى العاملة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Uniform & Workwear', 'housekeeping-services-in-saudi-arabia-premium-sa.com.jpg', '/service/regarding-garments'),
            'event-support-manpower-corporate-hospitality-ksa' => $this->topic('Event Support Manpower for Corporate and Hospitality Operations in KSA', 'قوى عاملة لدعم الفعاليات التشغيلية للشركات والضيافة في السعودية', 'temporary manpower, cleaning, setup, and coordination support for operational events', 'قوى عاملة مؤقتة ودعم التنظيف والتجهيز والتنسيق للفعاليات التشغيلية', 'corporate and hospitality operations teams', 'فرق عمليات الشركات والضيافة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Event Support Manpower', $hospitalityImage, '/service/event-management'),
            'carpet-upholstery-cleaning-offices-hotels-saudi-arabia' => $this->topic('Carpet and Upholstery Cleaning for Offices and Hotels in Saudi Arabia', 'تنظيف السجاد والمفروشات للمكاتب والفنادق في السعودية', 'carpet, rug, upholstery, and soft furnishing cleaning for offices and hospitality facilities', 'تنظيف السجاد والموكيت والمفروشات والفرش الناعم للمكاتب ومرافق الضيافة', 'office managers and hospitality facility teams', 'مديري المكاتب وفرق مرافق الضيافة', 'Saudi Arabia', 'المملكة العربية السعودية', 'Carpet & Upholstery Cleaning', $cleaningImage, '/service/carpet-cleaning'),
        ];
    }

    private function topic(string $title, string $titleAr, string $focus, string $focusAr, string $audience, string $audienceAr, string $city, string $cityAr, string $category, string $image, string $serviceUrl): array
    {
        return compact('title', 'titleAr', 'focus', 'focusAr', 'audience', 'audienceAr', 'city', 'cityAr', 'category', 'image', 'serviceUrl') + [
            'title_ar' => $titleAr,
            'audience_ar' => $audienceAr,
            'city_ar' => $cityAr,
            'focus_ar' => $focusAr,
            'service_url' => $serviceUrl,
        ];
    }

    private function summary(array $topic): string
    {
        return "PSFM explains {$topic['focus']} for {$topic['audience']} in {$topic['city']}, with practical guidance on scope planning, supervision, workforce coordination, site readiness, and quotation requirements.";
    }

    private function summaryAr(array $topic): string
    {
        return "توضح PSFM {$topic['focus_ar']} لخدمة {$topic['audience_ar']} في {$topic['city_ar']} مع إرشادات عملية حول تخطيط النطاق والإشراف وتنسيق القوى العاملة وجاهزية الموقع ومتطلبات عرض السعر.";
    }

    private function metaDescription(array $topic): string
    {
        return Str::limit("PSFM guide: {$topic['title']}. Plan {$topic['category']} in {$topic['city']} with scope, scheduling, manpower, and quotation steps.", 155, '');
    }

    private function metaDescriptionAr(array $topic): string
    {
        return Str::limit("دليل PSFM: {$topic['title_ar']}. خطط الدعم في {$topic['city_ar']} مع نطاق واضح وجدولة وقوى عاملة وخطوات عرض السعر.", 155, '');
    }

    private function seoTitle(array $topic): string
    {
        $suffix = Str::contains($topic['title'], ['Saudi Arabia', 'KSA', 'Jeddah', 'Riyadh', 'Dammam', 'Jubail'])
            ? ' | PSFM'
            : ' | PSFM Saudi Arabia';

        return $topic['title'] . $suffix;
    }

    private function seoTitleAr(array $topic): string
    {
        return $topic['title_ar'] . ' | PSFM';
    }

    private function keywords(array $topic): string
    {
        return implode(', ', array_unique([
            Str::lower($topic['category']),
            Str::lower($topic['city']),
            'facility management Saudi Arabia',
            'manpower supply Saudi Arabia',
            'PSFM',
            'cleaning services KSA',
            'maintenance services KSA',
        ]));
    }

    private function keywordsAr(array $topic): string
    {
        return implode('، ', array_unique([
            $topic['category'],
            $topic['city_ar'],
            'إدارة المرافق في السعودية',
            'توريد القوى العاملة في السعودية',
            'PSFM',
            'خدمات التنظيف',
            'خدمات الصيانة',
        ]));
    }

    private function body(array $topic): string
    {
        $serviceUrl = $topic['service_url'];

        return <<<HTML
<p>{$this->summary($topic)}</p>
<h2>Why this topic matters for Saudi operations</h2>
<p>Saudi commercial, hospitality, industrial, logistics, and project environments need service partners that can connect daily operations with practical workforce and facility support. For {$topic['audience']} in {$topic['city']}, {$topic['focus']} should be planned around response time, supervision, site access, safety requirements, documentation, and clear scope confirmation before work starts.</p>
<p>A strong plan also reduces confusion between the client, site team, procurement department, and service provider. When manpower, cleaning, housekeeping, maintenance, HVAC, MEP, civil works, or contracting support are requested without a defined scope, delays and cost changes become more likely. PSFM encourages clients to define the requirement early so the service can be reviewed with the right operational context.</p>
<h2>What PSFM helps coordinate</h2>
<ul>
    <li>Requirement review, site coordination, and practical service scope planning for the requested location.</li>
    <li>Alignment between facility management, manpower supply, cleaning, housekeeping, maintenance, and technical support where relevant.</li>
    <li>Monthly, short-term, urgent, and project-based support options depending on scope, timing, workforce quantity, and site conditions.</li>
    <li>Operational communication for quotation requests, mobilization planning, site access, shift timing, and follow-up.</li>
    <li>Support for commercial buildings, corporate offices, hospitality facilities, retail sites, warehouses, logistics operations, industrial sites, and project environments where the scope is suitable.</li>
</ul>
<h2>Planning checklist before requesting a quotation</h2>
<p>Before requesting support, prepare the site location, expected start date, required manpower quantity if applicable, working schedule, access requirements, supervision expectations, safety requirements, and any documentation or permit needs. It is also useful to clarify whether the requirement is monthly, one-time, short-term, or project-based.</p>
<p>For multi-service requirements, identify which services must be delivered together and which can be scheduled separately. For example, a facility may need cleaning and housekeeping daily, HVAC or MEP support on a planned schedule, and manpower supply for peak operational periods. Clear separation of these needs helps PSFM review the requirement more accurately.</p>
<h2>How this supports procurement and operations teams</h2>
<p>Procurement teams need clear service categories, realistic mobilization expectations, and documented scope before approving a supplier. Operations teams need dependable coordination and practical communication during delivery. A structured request helps both teams compare proposals, avoid vague service assumptions, and keep site activity aligned with business needs.</p>
<h2>Useful local SEO paths for this requirement</h2>
<p>If the request is city-specific, start with <a href="/locations/facility-management-company-jeddah">facility management in Jeddah</a>, <a href="/locations/manpower-supply-company-riyadh">manpower supply in Riyadh</a>, <a href="/locations/facility-management-company-dammam">facility management in Dammam</a>, <a href="/locations/industrial-manpower-supply-jubail">industrial manpower in Jubail</a>, or <a href="/locations/facility-management-services-saudi-arabia">facility management services across Saudi Arabia</a>. These pages help procurement and operations teams connect the service need with the correct city coverage before contacting PSFM.</p>
<h2>Related PSFM services</h2>
<p>Explore <a href="/service">PSFM services</a>, review the related service page for <a href="{$serviceUrl}">{$topic['category']}</a>, or <a href="/contact">contact PSFM for a quotation</a>. You can also review <a href="/locations">PSFM service locations</a> for city-specific support across Jeddah, Riyadh, Dammam, Khobar, Jubail, Makkah, Madinah, Yanbu, and wider Saudi Arabia.</p>
HTML;
    }

    private function bodyAr(array $topic): string
    {
        $serviceUrl = $topic['service_url'];

        return <<<HTML
<p>{$this->summaryAr($topic)}</p>
<h2>لماذا يهم هذا الموضوع للعمليات في السعودية</h2>
<p>تحتاج البيئات التجارية والضيافة والصناعية واللوجستية ومواقع المشاريع في السعودية إلى شريك خدمة قادر على ربط التشغيل اليومي بدعم عملي للمرافق والقوى العاملة. بالنسبة إلى {$topic['audience_ar']} في {$topic['city_ar']}، يجب تخطيط {$topic['focus_ar']} بناءً على سرعة الاستجابة والإشراف ومتطلبات دخول الموقع والسلامة والمستندات وتأكيد نطاق العمل قبل البدء.</p>
<p>يساعد التخطيط الواضح أيضاً على تقليل الالتباس بين العميل وفريق الموقع وقسم المشتريات ومقدم الخدمة. عندما يتم طلب القوى العاملة أو التنظيف أو التدبير أو الصيانة أو HVAC أو MEP أو الأعمال المدنية أو الدعم التعاقدي دون نطاق محدد، تصبح احتمالات التأخير وتغير التكلفة أعلى. لذلك تشجع PSFM العملاء على تحديد الاحتياج مبكراً حتى تتم مراجعة الطلب ضمن سياقه التشغيلي الصحيح.</p>
<h2>ما الذي تساعد PSFM في تنسيقه</h2>
<ul>
    <li>مراجعة المتطلبات وتنسيق الموقع وتحديد نطاق الخدمة بشكل عملي للمدينة أو موقع العمل المطلوب.</li>
    <li>ربط إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة والدعم الفني عند الحاجة.</li>
    <li>خيارات دعم شهرية أو قصيرة المدى أو عاجلة أو قائمة على المشاريع حسب النطاق والتوقيت وعدد العمالة وظروف الموقع.</li>
    <li>تواصل تشغيلي واضح لطلبات عروض الأسعار وتخطيط الحشد والدخول للموقع ومواعيد الورديات والمتابعة.</li>
    <li>دعم للمباني التجارية والمكاتب والضيافة والتجزئة والمستودعات واللوجستيات والمواقع الصناعية وبيئات المشاريع عندما يكون النطاق مناسباً.</li>
</ul>
<h2>قائمة تجهيز قبل طلب عرض السعر</h2>
<p>قبل طلب الدعم، يفضل تجهيز موقع العمل وتاريخ البدء المتوقع وعدد العمالة المطلوبة إن وجد وجدول العمل ومتطلبات الدخول وتوقعات الإشراف ومتطلبات السلامة وأي مستندات أو تصاريح مطلوبة. من المفيد أيضاً توضيح ما إذا كان الاحتياج شهرياً أو لمرة واحدة أو قصير المدى أو مرتبطاً بمشروع.</p>
<p>في المتطلبات متعددة الخدمات، يجب تحديد الخدمات التي يجب تنفيذها معاً والخدمات التي يمكن جدولتها بشكل منفصل. على سبيل المثال، قد يحتاج الموقع إلى تنظيف وتدبير يومي، ودعم HVAC أو MEP وفق جدول مخطط، وقوى عاملة لفترات تشغيل مرتفعة. هذا الفصل يساعد PSFM على مراجعة الطلب بدقة أعلى.</p>
<h2>كيف يدعم ذلك فرق المشتريات والتشغيل</h2>
<p>تحتاج فرق المشتريات إلى فئات خدمة واضحة وتوقعات واقعية للحشد ونطاق موثق قبل اعتماد المورد. وتحتاج فرق التشغيل إلى تنسيق موثوق وتواصل عملي أثناء التنفيذ. الطلب المنظم يساعد الفريقين على مقارنة العروض وتجنب الافتراضات العامة والحفاظ على توافق نشاط الموقع مع احتياجات العمل.</p>
<h2>روابط محلية مفيدة لهذا النوع من الطلبات</h2>
<p>إذا كان الطلب مرتبطاً بمدينة محددة، يمكن البدء من صفحة <a href="/locations/facility-management-company-jeddah">إدارة المرافق في جدة</a> أو <a href="/locations/manpower-supply-company-riyadh">توريد القوى العاملة في الرياض</a> أو <a href="/locations/facility-management-company-dammam">إدارة المرافق في الدمام</a> أو <a href="/locations/industrial-manpower-supply-jubail">القوى العاملة الصناعية في الجبيل</a> أو <a href="/locations/facility-management-services-saudi-arabia">خدمات إدارة المرافق في السعودية</a>. تساعد هذه الصفحات فرق المشتريات والتشغيل على ربط الاحتياج بالمدينة المناسبة قبل التواصل مع PSFM.</p>
<h2>خدمات PSFM ذات الصلة</h2>
<p>يمكنك استعراض <a href="/service">خدمات PSFM</a>، أو زيارة صفحة الخدمة ذات الصلة <a href="{$serviceUrl}">{$topic['title_ar']}</a>، أو <a href="/contact">التواصل مع PSFM لطلب عرض سعر</a>. كما يمكنك مراجعة <a href="/locations">مناطق خدمة PSFM</a> للدعم حسب المدينة في جدة والرياض والدمام والخبر والجبيل ومكة والمدينة وينبع ومختلف مناطق المملكة العربية السعودية.</p>
HTML;
    }
}
