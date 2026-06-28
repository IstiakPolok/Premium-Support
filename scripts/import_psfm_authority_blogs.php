<?php

use App\Models\Blog;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$isDryRun = in_array('--dry-run', $argv, true);
$timestamp = date('Ymd-His');
$backupDir = base_path("storage/codex-backups/psfm-seo-authority-{$timestamp}");

$serviceLinks = [
    'facility' => url('/service/facilities-management'),
    'manpower' => url('/service/manpower-supply-services'),
    'cleaning' => url('/service/specialized-cleaning-services'),
    'maintenance' => url('/service/maintenance-operation-services'),
    'contracting' => url('/service/civil-construction'),
    'jeddah' => url('/locations/facility-management-company-jeddah'),
    'contact' => url('/contact'),
];

$posts = [
    [
        'slug' => 'how-to-choose-best-facility-management-company-saudi-arabia',
        'title' => 'How to Choose the Best Facility Management Company in Saudi Arabia',
        'title_ar' => 'كيفية اختيار شركة إدارة مرافق مناسبة في السعودية',
        'summary' => 'A procurement-focused guide for evaluating facility management companies in Saudi Arabia by scope, supervision, manpower readiness, maintenance capability, and quotation clarity.',
        'summary_ar' => 'دليل عملي لفرق المشتريات لتقييم شركات إدارة المرافق في السعودية حسب النطاق والإشراف وجاهزية القوى العاملة والصيانة ووضوح العرض.',
        'image' => 'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam-premium-sa.com.jpg',
        'keywords' => 'facility management company in Saudi Arabia, professional facility management services KSA, integrated facility management company Saudi Arabia, commercial facility management services Saudi Arabia',
        'keywords_ar' => 'شركة إدارة مرافق في السعودية, خدمات إدارة المرافق في جدة, خدمات إدارة المرافق في الرياض, شركة دعم مرافق في المملكة العربية السعودية',
        'sections' => [
            ['Start with business fit', 'Review whether the provider understands commercial buildings, hotels, offices, warehouses, factories, malls, compounds, and project sites in Saudi Arabia. A strong facility management partner should translate service scope into manpower, supervision, response times, and reporting.'],
            ['Check integrated capability', 'Procurement teams should confirm whether facility management, cleaning, manpower supply, HVAC, electrical, plumbing, soft FM, hard FM, civil works, and maintenance coordination can be managed through one accountable service route.'],
            ['Review quotation discipline', 'Ask for a clear scope, manpower count, shift pattern, site type, contract duration, mobilization requirements, exclusions, and any site-visit assumptions before final commercial comparison.'],
        ],
        'sections_ar' => [
            ['ابدأ بملاءمة النشاط', 'راجع مدى فهم مزود الخدمة للمباني التجارية والفنادق والمكاتب والمستودعات والمصانع والمولات والمجمعات ومواقع المشاريع في السعودية.'],
            ['تحقق من القدرة المتكاملة', 'ينبغي التأكد من قدرة المزود على تنسيق إدارة المرافق والتنظيف وتوريد القوى العاملة والتكييف والكهرباء والسباكة والصيانة والأعمال المدنية.'],
            ['راجع وضوح العرض', 'اطلب نطاقاً واضحاً وعدد العمالة ونظام الورديات ونوع الموقع ومدة العقد ومتطلبات التعبئة والاستثناءات قبل المقارنة التجارية.'],
        ],
        'faqs' => [
            ['What should procurement teams check first?', 'Start with service scope, site type, manpower count, supervision model, safety requirements, and response expectations.'],
            ['Is integrated facility management better for complex sites?', 'Integrated support can reduce coordination gaps when cleaning, manpower, maintenance, HVAC, and civil works need one accountable route.'],
            ['Can PSFM support Jeddah enquiries?', 'PSFM is headquartered in Jeddah and reviews facility management, manpower, cleaning, and maintenance requests from Jeddah and other Saudi cities.'],
        ],
        'faqs_ar' => [
            ['ما الذي يجب أن تراجعه فرق المشتريات أولاً؟', 'ابدأ بنطاق الخدمة ونوع الموقع وعدد العمالة ونموذج الإشراف ومتطلبات السلامة وتوقعات الاستجابة.'],
            ['هل الإدارة المتكاملة أفضل للمواقع المعقدة؟', 'الدعم المتكامل يقلل فجوات التنسيق عندما تحتاج خدمات التنظيف والقوى العاملة والصيانة والتكييف والأعمال المدنية إلى مسار مسؤول واحد.'],
            ['هل تدعم PSFM طلبات جدة؟', 'يقع مقر PSFM في جدة وتراجع طلبات إدارة المرافق والقوى العاملة والتنظيف والصيانة من جدة ومدن السعودية الأخرى.'],
        ],
    ],
    [
        'slug' => 'facility-management-company-jeddah-procurement-checklist',
        'title' => 'Facility Management Company in Jeddah: What Procurement Teams Should Check',
        'title_ar' => 'شركة إدارة مرافق في جدة: قائمة مراجعة لفرق المشتريات',
        'summary' => 'A Jeddah-first checklist for commercial, hospitality, retail, warehouse, compound, and project-site buyers evaluating facility management partners.',
        'summary_ar' => 'قائمة مراجعة موجهة لجدة لعملاء المكاتب والفنادق والتجزئة والمستودعات والمجمعات ومواقع المشاريع عند تقييم مزودي إدارة المرافق.',
        'image' => 'facility-management-services-in-jeddah-premium-sa.com.jpg',
        'keywords' => 'facility management company in Jeddah Saudi Arabia, office facility management services Jeddah, hotel facility management services Saudi Arabia, warehouse facility management services KSA',
        'keywords_ar' => 'شركة إدارة مرافق في جدة, خدمات إدارة مرافق في جدة, إدارة مرافق للمكاتب والفنادق والمستودعات في جدة',
        'sections' => [
            ['Match the site type', 'A Jeddah office, hotel, retail branch, warehouse, compound, or project site needs a different manpower plan, cleaning schedule, maintenance response, and supervision rhythm.'],
            ['Prioritize local coordination', 'Jeddah-based coordination helps procurement teams arrange site visits, scope reviews, quotation clarification, and escalation paths more efficiently.'],
            ['Build the RFQ clearly', 'Include city, site type, area, operating hours, manpower categories, equipment expectations, start date, contract period, and tender deadline.'],
        ],
        'sections_ar' => [
            ['طابق نوع الموقع', 'يحتاج المكتب أو الفندق أو فرع التجزئة أو المستودع أو المجمع أو موقع المشروع في جدة إلى خطة قوى عاملة وجدول تنظيف واستجابة صيانة مختلفة.'],
            ['أعط الأولوية للتنسيق المحلي', 'يساعد التنسيق من جدة فرق المشتريات في ترتيب الزيارات ومراجعة النطاق وتوضيح العرض ومسار التصعيد.'],
            ['ابن طلب السعر بوضوح', 'اذكر المدينة ونوع الموقع والمساحة وساعات التشغيل وفئات العمالة والمعدات وتاريخ البدء ومدة العقد وموعد المناقصة.'],
        ],
        'faqs' => [
            ['Why is Jeddah a priority location for PSFM?', 'PSFM has a Jeddah head office, making the city a key coordination point for facility management and manpower enquiries.'],
            ['What sectors should a Jeddah FM provider understand?', 'Hotels, offices, retail, warehouses, compounds, industrial facilities, and project sites often need different operating models.'],
            ['What should be included in a Jeddah FM RFQ?', 'Include site type, city, manpower count, service scope, contract duration, urgency, and any BOQ or site photos.'],
        ],
        'faqs_ar' => [
            ['لماذا تعد جدة موقعاً مهماً لـ PSFM؟', 'لدى PSFM مكتب رئيسي في جدة، مما يجعل المدينة نقطة تنسيق أساسية لطلبات إدارة المرافق والقوى العاملة.'],
            ['ما القطاعات التي يجب أن يفهمها مزود إدارة المرافق في جدة؟', 'الفنادق والمكاتب والتجزئة والمستودعات والمجمعات والمرافق الصناعية ومواقع المشاريع لها نماذج تشغيل مختلفة.'],
            ['ما الذي يجب تضمينه في طلب السعر؟', 'اذكر نوع الموقع والمدينة وعدد العمالة ونطاق الخدمة ومدة العقد ودرجة الاستعجال وأي BOQ أو صور للموقع.'],
        ],
    ],
    [
        'slug' => 'manpower-supply-company-saudi-arabia-contract-staffing-guide',
        'title' => 'Manpower Supply Company in Saudi Arabia: Contract Staffing Guide',
        'title_ar' => 'شركة توريد عمالة في السعودية: دليل التعاقد والتشغيل',
        'summary' => 'A guide for employers planning manpower supply, contract staffing, skilled and unskilled labor, cleaning manpower, technical teams, and project workforce support in KSA.',
        'summary_ar' => 'دليل لأصحاب العمل عند تخطيط توريد القوى العاملة والتعاقد والعمالة الماهرة وغير الماهرة وفرق التنظيف والفنيين ودعم المشاريع في السعودية.',
        'image' => 'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg',
        'keywords' => 'manpower supply company in Saudi Arabia, manpower outsourcing company Saudi Arabia, skilled manpower supply services KSA, contract staffing company KSA',
        'keywords_ar' => 'شركة توريد عمالة في السعودية, توريد عمالة مهنية في السعودية, قوى عاملة للمشاريع في السعودية',
        'sections' => [
            ['Define the workforce category', 'Separate skilled manpower, unskilled labor, cleaning manpower, hospitality manpower, warehouse teams, technical manpower, and construction support before comparing quotations.'],
            ['Confirm supervision and attendance', 'A manpower plan should explain shift coverage, attendance control, replacement handling, site communication, safety expectations, and reporting.'],
            ['Align contract terms', 'Procurement teams should review contract duration, start date, mobilization period, working hours, overtime assumptions, and site accommodation or transport needs where applicable.'],
        ],
        'sections_ar' => [
            ['حدد فئة القوى العاملة', 'افصل بين العمالة الماهرة وغير الماهرة وفرق التنظيف والضيافة والمستودعات والفنيين ودعم البناء قبل مقارنة العروض.'],
            ['أكد الإشراف والحضور', 'ينبغي أن توضح الخطة تغطية الورديات ومتابعة الحضور والتبديل والتواصل ومتطلبات السلامة والتقارير.'],
            ['طابق شروط العقد', 'راجع مدة العقد وتاريخ البداية وفترة التعبئة وساعات العمل وافتراضات العمل الإضافي ومتطلبات السكن أو النقل عند الحاجة.'],
        ],
        'faqs' => [
            ['What manpower categories can employers request?', 'Employers can request skilled, unskilled, cleaning, hospitality, warehouse, technical, construction, and project support manpower based on scope.'],
            ['Is manpower supply different from recruitment?', 'Manpower supply is usually an operational service arrangement, while recruitment focuses on sourcing and selection. The exact model should be confirmed before contracting.'],
            ['How can a client request manpower from PSFM?', 'Share city, role categories, headcount, shift plan, contract duration, start date, and site requirements through the PSFM contact form.'],
        ],
        'faqs_ar' => [
            ['ما فئات العمالة التي يمكن طلبها؟', 'يمكن طلب عمالة ماهرة وغير ماهرة وتنظيف وضيافة ومستودعات وفنيين وبناء ودعم مشاريع حسب النطاق.'],
            ['هل توريد العمالة يختلف عن التوظيف؟', 'توريد العمالة غالباً ترتيب تشغيلي، بينما يركز التوظيف على الاستقطاب والاختيار. يجب تأكيد النموذج قبل التعاقد.'],
            ['كيف يطلب العميل العمالة من PSFM؟', 'شارك المدينة والفئات والعدد والورديات ومدة العقد وتاريخ البداية ومتطلبات الموقع من خلال نموذج التواصل.'],
        ],
    ],
    [
        'slug' => 'commercial-cleaning-services-jeddah-offices-hotels-retail',
        'title' => 'Commercial Cleaning Services in Jeddah for Offices, Hotels and Retail',
        'title_ar' => 'خدمات تنظيف تجاري في جدة للمكاتب والفنادق والتجزئة',
        'summary' => 'Practical cleaning scope guidance for Jeddah offices, hotels, retail branches, malls, warehouses, and commercial buildings.',
        'summary_ar' => 'إرشادات عملية لتحديد نطاق التنظيف في مكاتب وفنادق ومتاجر ومولات ومستودعات ومبان تجارية في جدة.',
        'image' => 'psfm-commercial-office-cleaning.jpg',
        'keywords' => 'commercial cleaning services Jeddah, office cleaning company Jeddah, hotel cleaning services KSA, mall cleaning services Saudi Arabia',
        'keywords_ar' => 'خدمات تنظيف في جدة, شركة تنظيف في جدة, تنظيف تجاري في السعودية, تنظيف مكاتب وفنادق',
        'sections' => [
            ['Separate daily and periodic work', 'Daily cleaning, housekeeping, washroom care, floor care, glass cleaning, deep cleaning, sanitization, and post-construction cleaning should be scoped separately.'],
            ['Match cleaning to operating hours', 'A retail or hotel site may need high-frequency cleaning, while offices may need daily or split-shift routines depending on footfall and visibility.'],
            ['Ask for quality checks', 'Cleaning contracts should include supervision, materials expectations, equipment, reporting, and escalation for missed areas or urgent requests.'],
        ],
        'sections_ar' => [
            ['افصل الأعمال اليومية والدورية', 'ينبغي فصل التنظيف اليومي والتدبير ودورات المياه والأرضيات والزجاج والتنظيف العميق والتعقيم والتنظيف بعد البناء.'],
            ['طابق التنظيف مع ساعات التشغيل', 'قد يحتاج متجر أو فندق إلى تنظيف متكرر، بينما تحتاج المكاتب إلى جدول يومي أو ورديات حسب الحركة.'],
            ['اطلب نقاط جودة واضحة', 'ينبغي أن يشمل العقد الإشراف والمواد والمعدات والتقارير ومسار التصعيد للملاحظات العاجلة.'],
        ],
        'faqs' => [
            ['What sites need commercial cleaning in Jeddah?', 'Offices, hotels, retail branches, malls, warehouses, showrooms, compounds, and commercial buildings often require structured cleaning scopes.'],
            ['Can cleaning be combined with manpower supply?', 'Yes, cleaning teams and housekeeping manpower can be planned together when the scope requires managed workforce support.'],
            ['What details help PSFM quote cleaning work?', 'Share city, site type, area, cleaning frequency, timing, manpower requirement, materials expectation, and contract duration.'],
        ],
        'faqs_ar' => [
            ['ما المواقع التي تحتاج تنظيفاً تجارياً في جدة؟', 'المكاتب والفنادق والفروع التجارية والمولات والمستودعات والمعارض والمجمعات والمباني التجارية تحتاج غالباً إلى نطاق منظم.'],
            ['هل يمكن جمع التنظيف مع توريد العمالة؟', 'نعم، يمكن تخطيط فرق التنظيف والتدبير معاً عندما يتطلب النطاق دعماً تشغيلياً للعمالة.'],
            ['ما التفاصيل التي تساعد في التسعير؟', 'اذكر المدينة ونوع الموقع والمساحة وتكرار التنظيف والتوقيت وعدد العمالة والمواد ومدة العقد.'],
        ],
    ],
    [
        'slug' => 'hvac-building-maintenance-services-saudi-arabia',
        'title' => 'HVAC and Building Maintenance Services in Saudi Arabia',
        'title_ar' => 'خدمات صيانة HVAC وصيانة المباني في السعودية',
        'summary' => 'A Saudi maintenance guide covering HVAC, AC, electrical, plumbing, preventive maintenance, corrective maintenance, and building repair planning.',
        'summary_ar' => 'دليل صيانة في السعودية يغطي التكييف والكهرباء والسباكة والصيانة الوقائية والتصحيحية وإصلاحات المباني.',
        'image' => 'technical-maintenance-services-in-saudi-arabia-premium-sa.com.jpg',
        'keywords' => 'HVAC maintenance services Saudi Arabia, building maintenance services Saudi Arabia, facility maintenance company Saudi Arabia, preventive maintenance services KSA',
        'keywords_ar' => 'صيانة HVAC في السعودية, شركة صيانة مباني في السعودية, صيانة كهرباء وسباكة وتكييف',
        'sections' => [
            ['Map critical assets', 'Before quotation, identify HVAC units, electrical panels, plumbing points, pumps, civil repair needs, and high-risk operating areas.'],
            ['Balance preventive and corrective response', 'Preventive routines help reduce disruption, while corrective maintenance handles urgent faults. A useful scope should explain both.'],
            ['Document access and safety needs', 'Maintenance planning should include access permits, working hours, shutdown windows, safety controls, and site contact points.'],
        ],
        'sections_ar' => [
            ['حدد الأصول الحرجة', 'قبل التسعير، حدد وحدات التكييف ولوحات الكهرباء ونقاط السباكة والمضخات واحتياجات الإصلاح المدني والمناطق عالية المخاطر.'],
            ['وازن بين الوقائي والتصحيحي', 'الصيانة الوقائية تقلل التعطل، بينما تعالج الصيانة التصحيحية الأعطال العاجلة. ينبغي توضيح الاثنين في النطاق.'],
            ['وثق الوصول والسلامة', 'يشمل التخطيط التصاريح وساعات العمل ونوافذ الإيقاف وإجراءات السلامة ونقاط التواصل في الموقع.'],
        ],
        'faqs' => [
            ['What is included in building maintenance?', 'Building maintenance may include HVAC, AC, electrical, plumbing, civil repair, preventive checks, and corrective response depending on scope.'],
            ['Why is preventive maintenance important?', 'Preventive maintenance helps reduce unexpected downtime and supports safer, more reliable facility operations.'],
            ['Can PSFM review maintenance enquiries across KSA?', 'Yes, PSFM reviews building maintenance, HVAC, electrical, plumbing, and technical service enquiries across major Saudi cities.'],
        ],
        'faqs_ar' => [
            ['ماذا تشمل صيانة المباني؟', 'قد تشمل صيانة المباني HVAC والتكييف والكهرباء والسباكة والإصلاح المدني والفحوصات الوقائية والاستجابة التصحيحية حسب النطاق.'],
            ['لماذا الصيانة الوقائية مهمة؟', 'تساعد الصيانة الوقائية في تقليل التوقف المفاجئ ودعم تشغيل آمن وموثوق للمرافق.'],
            ['هل تراجع PSFM طلبات الصيانة في السعودية؟', 'نعم، تراجع PSFM طلبات صيانة المباني والتكييف والكهرباء والسباكة والخدمات الفنية في المدن الرئيسية.'],
        ],
    ],
    [
        'slug' => 'hard-soft-facility-management-services-ksa',
        'title' => 'Hard and Soft Facility Management Services in KSA',
        'title_ar' => 'خدمات إدارة المرافق الصلبة والناعمة في السعودية',
        'summary' => 'Understand the difference between hard FM and soft FM services and how Saudi companies can combine both under a practical facility support model.',
        'summary_ar' => 'تعرف على الفرق بين خدمات إدارة المرافق الصلبة والناعمة وكيف يمكن للشركات في السعودية جمعهما ضمن نموذج دعم عملي.',
        'image' => 'manpower-and-facility-services-across-saudi-arabia-premium-sa.com.jpg',
        'keywords' => 'hard and soft facility management services KSA, building facility management services Saudi Arabia, facility support services for companies in KSA',
        'keywords_ar' => 'خدمات إدارة المرافق الصلبة والناعمة في السعودية, دعم مرافق للشركات في المملكة',
        'sections' => [
            ['Hard FM scope', 'Hard FM normally includes HVAC, electrical, plumbing, mechanical, civil repair, building maintenance, and technical response tied to the building asset.'],
            ['Soft FM scope', 'Soft FM normally includes cleaning, housekeeping, reception support, pantry support, waste handling, manpower coordination, and daily user-facing services.'],
            ['Combine both with accountability', 'When one partner coordinates hard and soft FM, procurement teams can align service levels, reporting, response, and workforce planning more clearly.'],
        ],
        'sections_ar' => [
            ['نطاق الخدمات الصلبة', 'تشمل عادة HVAC والكهرباء والسباكة والميكانيكا والإصلاح المدني وصيانة المباني والاستجابة الفنية المرتبطة بالأصول.'],
            ['نطاق الخدمات الناعمة', 'تشمل عادة التنظيف والتدبير ودعم الاستقبال والبانتري والنفايات وتنسيق القوى العاملة والخدمات اليومية.'],
            ['اجمع الخدمات بمسؤولية واضحة', 'عندما ينسق مزود واحد الخدمات الصلبة والناعمة، تصبح مستويات الخدمة والتقارير والاستجابة وتخطيط العمالة أوضح.'],
        ],
        'faqs' => [
            ['What is hard FM?', 'Hard FM covers technical and asset-related services such as HVAC, electrical, plumbing, civil repair, and building maintenance.'],
            ['What is soft FM?', 'Soft FM covers user-facing support such as cleaning, housekeeping, pantry, reception support, waste handling, and manpower coordination.'],
            ['Should companies combine hard and soft FM?', 'Combining both can improve accountability when the site requires technical maintenance and daily operational support together.'],
        ],
        'faqs_ar' => [
            ['ما هي إدارة المرافق الصلبة؟', 'تشمل الخدمات الفنية والمرتبطة بالأصول مثل HVAC والكهرباء والسباكة والإصلاح المدني وصيانة المباني.'],
            ['ما هي إدارة المرافق الناعمة؟', 'تشمل خدمات المستخدمين مثل التنظيف والتدبير والبانتري والاستقبال والنفايات وتنسيق القوى العاملة.'],
            ['هل ينبغي الجمع بينهما؟', 'قد يحسن الجمع بينهما المسؤولية عندما يحتاج الموقع إلى صيانة فنية ودعم تشغيلي يومي معاً.'],
        ],
    ],
    [
        'slug' => 'facility-management-cost-planning-saudi-businesses',
        'title' => 'Facility Management Cost Planning for Saudi Businesses',
        'title_ar' => 'تخطيط تكلفة إدارة المرافق للشركات في السعودية',
        'summary' => 'A practical guide to facility management cost drivers including manpower, site size, working hours, equipment, materials, supervision, and contract duration.',
        'summary_ar' => 'دليل عملي لعوامل تكلفة إدارة المرافق مثل العمالة وحجم الموقع وساعات العمل والمعدات والمواد والإشراف ومدة العقد.',
        'image' => 'future-of-facility-management-services-in-saudi-arabia-premium-sa.com.jpg',
        'keywords' => 'facility management cost Saudi Arabia, outsourced facility management company Saudi Arabia, facility operations and maintenance services Saudi Arabia',
        'keywords_ar' => 'تكلفة إدارة المرافق في السعودية, شركة إدارة مرافق خارجية, تشغيل وصيانة المرافق',
        'sections' => [
            ['Cost depends on scope', 'Facility management cost varies by service mix, manpower count, site size, operating hours, materials, equipment, response expectations, and supervision model.'],
            ['Separate fixed and variable needs', 'Monthly contracts may include fixed manpower and planned routines, while urgent maintenance, additional materials, or project works may be priced separately.'],
            ['Prepare clear enquiry data', 'The more complete the RFQ, BOQ, site photos, and operating details, the easier it is to prepare a practical commercial proposal.'],
        ],
        'sections_ar' => [
            ['التكلفة تعتمد على النطاق', 'تختلف التكلفة حسب مزيج الخدمات وعدد العمالة وحجم الموقع وساعات التشغيل والمواد والمعدات وتوقعات الاستجابة ونموذج الإشراف.'],
            ['افصل الثابت والمتغير', 'قد تشمل العقود الشهرية عمالة ثابتة وروتيناً مخططاً، بينما تسعر الأعطال العاجلة والمواد والأعمال الإضافية منفصلة.'],
            ['جهز بيانات واضحة', 'كلما كان طلب السعر وBOQ والصور وتفاصيل التشغيل أوضح، أصبح إعداد العرض التجاري أكثر عملية.'],
        ],
        'faqs' => [
            ['Can PSFM provide a fixed price online?', 'A reliable quote needs site scope, manpower count, operating hours, city, materials, and contract period. PSFM reviews the details before proposal.'],
            ['What increases FM cost?', 'Larger sites, more shifts, specialized technicians, equipment, materials, urgent response, and wider scope can increase cost.'],
            ['How can clients reduce quotation delays?', 'Send the service scope, city, site type, manpower estimate, start date, contract duration, BOQ, and site photos where available.'],
        ],
        'faqs_ar' => [
            ['هل يمكن تقديم سعر ثابت مباشرة؟', 'يحتاج العرض الموثوق إلى نطاق الموقع وعدد العمالة وساعات التشغيل والمدينة والمواد ومدة العقد. تراجع PSFM التفاصيل قبل العرض.'],
            ['ما الذي يزيد التكلفة؟', 'المواقع الأكبر والورديات الإضافية والفنيون المتخصصون والمعدات والمواد والاستجابة العاجلة والنطاق الأوسع قد تزيد التكلفة.'],
            ['كيف يقلل العميل تأخير العرض؟', 'أرسل نطاق الخدمة والمدينة ونوع الموقع وتقدير العمالة وتاريخ البداية ومدة العقد وBOQ وصور الموقع إن وجدت.'],
        ],
    ],
    [
        'slug' => 'outsourced-facility-support-riyadh-jeddah-dammam',
        'title' => 'Outsourced Facility Support for Companies in Riyadh, Jeddah and Dammam',
        'title_ar' => 'دعم مرافق خارجي للشركات في الرياض وجدة والدمام',
        'summary' => 'How Saudi companies can plan outsourced facility support across Riyadh, Jeddah, Dammam, Khobar, Makkah, Madinah, and other KSA cities.',
        'summary_ar' => 'كيف تخطط الشركات السعودية لدعم مرافق خارجي في الرياض وجدة والدمام والخبر ومكة والمدينة ومدن المملكة الأخرى.',
        'image' => 'facility-management-services-in-riyadh-for-enterprises-premium-sa.com.jpg',
        'keywords' => 'outsourced facility management company Saudi Arabia, facility management company in Riyadh KSA, facility management company in Dammam Saudi Arabia, facility support services for companies in KSA',
        'keywords_ar' => 'شركة إدارة مرافق خارجية في السعودية, خدمات إدارة المرافق في الرياض, شركة إدارة مرافق في الدمام',
        'sections' => [
            ['Use one operating standard', 'Multi-city companies should align service levels, reporting, response expectations, manpower requirements, and escalation across branches.'],
            ['Localize each city scope', 'Jeddah, Riyadh, Dammam, Khobar, Makkah, and Madinah can have different site types, mobilization needs, and operational priorities.'],
            ['Keep procurement central and execution local', 'Central procurement can define standards while local teams coordinate site visits, daily service control, and urgent operational requirements.'],
        ],
        'sections_ar' => [
            ['استخدم معيار تشغيل واحد', 'ينبغي للشركات متعددة المدن توحيد مستويات الخدمة والتقارير والاستجابة والعمالة والتصعيد عبر الفروع.'],
            ['خصص نطاق كل مدينة', 'قد تختلف جدة والرياض والدمام والخبر ومكة والمدينة في نوع الموقع واحتياجات التعبئة وأولويات التشغيل.'],
            ['اجعل المشتريات مركزية والتنفيذ محلياً', 'يمكن للمشتريات تحديد المعايير بينما تنسق الفرق المحلية الزيارات والسيطرة اليومية والاحتياجات العاجلة.'],
        ],
        'faqs' => [
            ['Can outsourced FM support multiple Saudi cities?', 'Yes, multi-city support can be planned when scope, service levels, manpower, and escalation are clearly defined.'],
            ['Which cities should companies prioritize?', 'Jeddah, Riyadh, Dammam, Khobar, Makkah, and Madinah are common priority markets depending on branch and project footprint.'],
            ['How should a multi-city RFQ be prepared?', 'Separate each city by site type, area, manpower, working hours, services required, start date, and contract duration.'],
        ],
        'faqs_ar' => [
            ['هل يمكن للدعم الخارجي تغطية عدة مدن؟', 'نعم، يمكن تخطيط الدعم متعدد المدن عندما تكون النطاقات ومستويات الخدمة والعمالة والتصعيد واضحة.'],
            ['ما المدن ذات الأولوية؟', 'جدة والرياض والدمام والخبر ومكة والمدينة أسواق شائعة حسب فروع العميل ومواقعه.'],
            ['كيف يجهز طلب سعر متعدد المدن؟', 'افصل كل مدينة حسب نوع الموقع والمساحة والعمالة وساعات العمل والخدمات وتاريخ البداية ومدة العقد.'],
        ],
    ],
];

function psfmBlogHtml(array $post, string $locale, array $links): string
{
    $sections = $locale === 'ar' ? $post['sections_ar'] : $post['sections'];
    $faqs = $locale === 'ar' ? $post['faqs_ar'] : $post['faqs'];
    $ctaTitle = $locale === 'ar' ? 'اطلب مراجعة نطاق الخدمة من PSFM' : 'Request a PSFM Scope Review';
    $ctaBody = $locale === 'ar'
        ? 'شارك المدينة ونوع الموقع وعدد العمالة ومدة العقد ودرجة الاستعجال ليتم توجيه الطلب للفريق المناسب.'
        : 'Share the city, site type, manpower count, contract duration, and urgency so the enquiry can be routed to the right PSFM team.';
    $ctaButton = $locale === 'ar' ? 'إرسال طلب عرض سعر' : 'Send Quotation Request';

    $html = '<div class="psfm-authority-article">';

    foreach ($sections as [$heading, $body]) {
        $html .= '<h2>' . e($heading) . '</h2>';
        $html .= '<p>' . e($body) . '</p>';
    }

    $html .= '<h2>' . ($locale === 'ar' ? 'روابط خدمات ذات صلة' : 'Related PSFM Service Routes') . '</h2>';
    $html .= '<ul>';
    $related = [
        [$locale === 'ar' ? 'إدارة المرافق' : 'Facility Management', $links['facility']],
        [$locale === 'ar' ? 'توريد القوى العاملة' : 'Manpower Supply', $links['manpower']],
        [$locale === 'ar' ? 'خدمات التنظيف' : 'Cleaning Services', $links['cleaning']],
        [$locale === 'ar' ? 'صيانة المباني وHVAC' : 'Building Maintenance & HVAC', $links['maintenance']],
        [$locale === 'ar' ? 'إدارة مرافق جدة' : 'Jeddah Facility Management', $links['jeddah']],
    ];

    foreach ($related as [$label, $url]) {
        $html .= '<li><a href="' . e($url) . '">' . e($label) . '</a></li>';
    }

    $html .= '</ul>';
    $html .= '<h2>' . ($locale === 'ar' ? 'أسئلة شائعة' : 'Frequently Asked Questions') . '</h2>';

    foreach ($faqs as [$question, $answer]) {
        $q = e($question);
        $a = e($answer);
        $html .= '<div class="psfm-faq-item" data-psfm-faq-question="' . $q . '" data-psfm-faq-answer="' . $a . '">';
        $html .= '<h3>' . $q . '</h3><p>' . $a . '</p></div>';
    }

    $html .= '<div class="psfm-blog-cta"><h2>' . e($ctaTitle) . '</h2><p>' . e($ctaBody) . '</p><a href="' . e($links['contact']) . '">' . e($ctaButton) . '</a></div>';
    $html .= '</div>';

    return $html;
}

function psfmBlogBackupPayload(): array
{
    return Blog::query()
        ->orderBy('id')
        ->get()
        ->map(fn (Blog $blog) => $blog->only([
            'id',
            'title',
            'title_ar',
            'slug',
            'image',
            'status',
            'categories',
            'meta_title',
            'meta_title_ar',
            'meta_keywords',
            'meta_keywords_ar',
            'meta_description',
            'meta_description_ar',
            'created_at',
            'updated_at',
        ]))
        ->all();
}

$report = [
    'dry_run' => $isDryRun,
    'timestamp' => $timestamp,
    'backup_dir' => $isDryRun ? null : $backupDir,
    'created' => [],
    'updated' => [],
    'unchanged' => [],
];

if (!$isDryRun) {
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    file_put_contents(
        "{$backupDir}/blogs-before-import.json",
        json_encode(psfmBlogBackupPayload(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );
}

$hasArabicColumns = collect([
    'title_ar',
    'sort_description_ar',
    'description_ar',
    'meta_title_ar',
    'meta_keywords_ar',
    'meta_description_ar',
])->every(fn (string $column) => Schema::hasColumn('blogs', $column));

foreach ($posts as $post) {
    $existing = Blog::where('slug', $post['slug'])->first();
    $payload = [
        'title' => $post['title'],
        'slug' => $post['slug'],
        'image' => $post['image'],
        'description' => psfmBlogHtml($post, 'en', $serviceLinks),
        'sort_description' => $post['summary'],
        'categories' => 'SEO Guide',
        'meta_title' => Str::limit($post['title'] . ' | PSFM Saudi Arabia', 68, ''),
        'meta_keywords' => $post['keywords'],
        'meta_description' => Str::limit($post['summary'], 158, ''),
        'status' => 1,
    ];

    if ($hasArabicColumns) {
        $payload = array_merge($payload, [
            'title_ar' => $post['title_ar'],
            'description_ar' => psfmBlogHtml($post, 'ar', $serviceLinks),
            'sort_description_ar' => $post['summary_ar'],
            'meta_title_ar' => Str::limit($post['title_ar'] . ' | PSFM', 68, ''),
            'meta_keywords_ar' => $post['keywords_ar'],
            'meta_description_ar' => Str::limit($post['summary_ar'], 158, ''),
        ]);
    }

    if ($isDryRun) {
        $report[$existing ? 'updated' : 'created'][] = $post['slug'];
        continue;
    }

    if ($existing) {
        $before = $existing->only(array_keys($payload));
        $existing->fill($payload);
        $changed = $existing->isDirty();
        $existing->save();
        $report[$changed ? 'updated' : 'unchanged'][] = $post['slug'];

        file_put_contents(
            "{$backupDir}/{$post['slug']}-before.json",
            json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    } else {
        Blog::create($payload);
        $report['created'][] = $post['slug'];
    }
}

if (!$isDryRun) {
    file_put_contents(
        "{$backupDir}/import-report.json",
        json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );
}

echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
