<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmPremiumSeoBlogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ($this->posts() as $post) {
            $blog = Blog::firstOrNew(['slug' => $post['slug']]);

            if (! $blog->exists) {
                $blog->created_at = $now;
            }

            $blog->fill([
                'image' => $blog->image ?: $post['image'],
                'title' => $post['title'],
                'title_ar' => $post['title_ar'],
                'sort_description' => $post['summary'],
                'sort_description_ar' => $post['summary_ar'],
                'description' => $this->body($post),
                'description_ar' => $this->bodyAr($post),
                'categories' => $post['category'],
                'status' => 1,
                'meta_title' => Str::limit($post['meta_title'], 68, ''),
                'meta_title_ar' => Str::limit($post['meta_title_ar'], 68, ''),
                'meta_keywords' => $post['keywords'],
                'meta_keywords_ar' => $post['keywords_ar'],
                'meta_description' => Str::limit($post['meta_description'], 158, ''),
                'meta_description_ar' => Str::limit($post['meta_description_ar'], 158, ''),
                'updated_at' => $now,
            ]);

            $blog->save();
        }
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'facility-management-company-jeddah-business-guide',
                'title' => 'Facility Management Company in Jeddah: What Businesses Should Look For',
                'title_ar' => 'شركة إدارة مرافق في جدة: ما الذي يجب أن تبحث عنه الشركات',
                'summary' => 'A practical guide for Jeddah businesses comparing facility management partners, service scope, supervision, maintenance, cleaning, manpower, and quotation readiness.',
                'summary_ar' => 'دليل عملي لشركات جدة عند مقارنة شركاء إدارة المرافق ونطاق الخدمة والإشراف والصيانة والتنظيف والعمالة وتجهيز طلب عرض السعر.',
                'category' => 'Facility Management',
                'image' => 'psfm-facility-management-technical-team.jpg',
                'meta_title' => 'How to Choose a Facility Management Partner in Jeddah | PSFM',
                'meta_title_ar' => 'شركة إدارة مرافق في جدة | PSFM السعودية',
                'meta_description' => 'Learn how to choose a facility management company in Jeddah for commercial, hospitality, industrial, and project-based sites with PSFM.',
                'meta_description_ar' => 'تعرف على كيفية اختيار شركة إدارة مرافق في جدة للمواقع التجارية والضيافة والصناعية والمشاريع مع PSFM.',
                'keywords' => 'facility management company in Jeddah, facility management Saudi Arabia, facility management services KSA, building maintenance Jeddah',
                'keywords_ar' => 'شركة إدارة مرافق في جدة، إدارة المرافق في السعودية، خدمات إدارة المرافق في المملكة، صيانة المباني جدة',
                'intro' => 'Jeddah businesses need facility management partners that understand occupied buildings, hospitality sites, offices, retail operations, staff accommodation, and project locations. The right partner should connect cleaning, housekeeping, manpower, maintenance, HVAC, plumbing, electrical, civil works, and contracting support into one practical service plan.',
                'intro_ar' => 'تحتاج الشركات في جدة إلى شريك إدارة مرافق يفهم المباني المشغولة ومواقع الضيافة والمكاتب والتجزئة وسكن العاملين ومواقع المشاريع. يجب أن يربط الشريك المناسب بين التنظيف والتدبير والعمالة والصيانة والتكييف والسباكة والكهرباء والأعمال المدنية والدعم التعاقدي ضمن خطة خدمة عملية.',
                'sections' => [
                    ['heading' => 'Start with a clear service scope', 'body' => 'A strong facility management company in Jeddah should first clarify the site type, operating hours, manpower requirement, service frequency, access rules, safety expectations, and response process. This prevents vague quotations and makes it easier for procurement and facility teams to compare providers fairly.'],
                    ['heading' => 'Check supervision and communication', 'body' => 'Facility services depend on daily coordination. Businesses should ask how attendance, quality, issue escalation, replacement support, and supervisor communication will be handled. PSFM focuses on practical coordination so client teams can request support through call, WhatsApp, email, or the enquiry form.'],
                    ['heading' => 'Look for integrated support', 'body' => 'Many Jeddah facilities need more than cleaning. A commercial site may need housekeeping, planned maintenance, electrical troubleshooting, plumbing repairs, AC/HVAC coordination, civil repair support, and manpower supply. Integrated support helps reduce fragmented vendor management.'],
                    ['heading' => 'Prepare a better quotation request', 'body' => 'Before requesting a proposal, prepare the site location, facility type, required service list, number of workers or technicians, shift timing, preferred start date, and contract type. This helps PSFM review the requirement and respond with a clearer scope.'],
                ],
                'sections_ar' => [
                    ['heading' => 'ابدأ بنطاق خدمة واضح', 'body' => 'يجب أن توضح شركة إدارة المرافق في جدة نوع الموقع وساعات التشغيل واحتياج العمالة وتكرار الخدمة وقواعد الدخول ومتطلبات السلامة وآلية الاستجابة. يساعد ذلك على تجنب عروض الأسعار العامة ويسهل المقارنة بين المزودين.'],
                    ['heading' => 'راجع الإشراف والتواصل', 'body' => 'تعتمد خدمات المرافق على التنسيق اليومي. يجب سؤال المزود عن الحضور والجودة وتصعيد الملاحظات ودعم الاستبدال وتواصل المشرفين. تركز PSFM على التنسيق العملي عبر الاتصال والواتساب والبريد ونموذج الطلب.'],
                    ['heading' => 'ابحث عن دعم متكامل', 'body' => 'تحتاج كثير من مرافق جدة إلى أكثر من التنظيف. فقد يحتاج الموقع التجاري إلى تدبير وصيانة مخططة وكهرباء وسباكة وتكييف وأعمال مدنية وتوريد عمالة. الدعم المتكامل يقلل إدارة مزودين متعددين.'],
                    ['heading' => 'جهز طلب عرض سعر أفضل', 'body' => 'قبل طلب العرض، جهز موقع العمل ونوع المنشأة وقائمة الخدمات وعدد العمالة أو الفنيين وتوقيت الورديات وتاريخ البدء ونوع العقد. يساعد ذلك PSFM على مراجعة الطلب بسرعة ووضوح.'],
                ],
                'links' => [
                    ['/service/facilities-management', 'Facility Management'],
                    ['/service/maintenance-operation-services', 'Building Maintenance'],
                    ['/locations/facility-management-company-jeddah', 'Jeddah Facility Management'],
                    ['/contact', 'Request a Proposal'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide facility management in Jeddah?', 'answer' => 'Yes. PSFM supports facility management, cleaning, housekeeping, maintenance, manpower, HVAC, electrical, plumbing, and civil works requirements in Jeddah and across Saudi Arabia.'],
                    ['question' => 'Can PSFM support monthly contracts?', 'answer' => 'Yes. PSFM can review monthly, annual, one-time, and project-based requirements based on scope, site type, and manpower needs.'],
                ],
            ],
            [
                'slug' => 'professional-cleaning-housekeeping-services-saudi-businesses',
                'title' => 'Why Professional Cleaning and Housekeeping Services Matter for Saudi Businesses',
                'title_ar' => 'لماذا تهم خدمات التنظيف والتدبير المهنية للشركات في السعودية',
                'summary' => 'A Saudi business guide to commercial cleaning, housekeeping standards, hygiene routines, workforce presentation, and outsourced soft service support.',
                'summary_ar' => 'دليل للشركات في السعودية حول التنظيف التجاري ومعايير التدبير وروتين النظافة ومظهر القوى العاملة ودعم الخدمات المساندة.',
                'category' => 'Cleaning & Housekeeping',
                'image' => 'psfm-cleaning-commercial-site.jpg',
                'meta_title' => 'Cleaning & Housekeeping Services in Saudi Arabia | PSFM',
                'meta_title_ar' => 'خدمات التنظيف والتدبير في السعودية | PSFM',
                'meta_description' => 'Why Saudi businesses use professional cleaning and housekeeping services for offices, hotels, retail sites, warehouses, and commercial facilities.',
                'meta_description_ar' => 'لماذا تعتمد الشركات في السعودية على خدمات التنظيف والتدبير للمكاتب والفنادق والمتاجر والمستودعات والمنشآت التجارية.',
                'keywords' => 'cleaning company in Jeddah, housekeeping company in Saudi Arabia, commercial cleaning services KSA, office cleaning Saudi Arabia',
                'keywords_ar' => 'شركة تنظيف في جدة، شركة تدبير في السعودية، خدمات تنظيف تجاري في المملكة، تنظيف مكاتب السعودية',
                'intro' => 'Professional cleaning and housekeeping are not only appearance services. They affect hygiene, staff productivity, customer confidence, guest experience, asset care, and day-to-day operational discipline. Saudi businesses increasingly need soft service teams that are trained, supervised, and aligned with the working rhythm of active facilities.',
                'intro_ar' => 'لا تعد خدمات التنظيف والتدبير المهنية خدمات مظهر فقط، بل تؤثر على النظافة والإنتاجية وثقة العملاء وتجربة الضيوف والعناية بالأصول والانضباط التشغيلي اليومي. تحتاج الشركات في السعودية إلى فرق خدمات مساندة مدربة وتحت إشراف وتناسب إيقاع المرافق العاملة.',
                'sections' => [
                    ['heading' => 'Cleaning standards affect business confidence', 'body' => 'Offices, hotels, clinics, retail sites, warehouses, and project facilities are judged by cleanliness and order. A structured cleaning routine helps companies maintain a reliable working environment and reduce hygiene-related complaints.'],
                    ['heading' => 'Housekeeping supports presentation and service flow', 'body' => 'Housekeeping teams help maintain guest-facing and staff-facing areas. In hospitality and commercial buildings, presentation, uniform standards, consumable checks, washroom routines, and supervisor follow-up are important parts of service delivery.'],
                    ['heading' => 'Outsourcing can improve continuity', 'body' => 'A reliable soft service partner can help with attendance control, replacement support, schedule planning, and scope changes. This is valuable for companies that do not want to manage cleaning recruitment and supervision internally.'],
                    ['heading' => 'Combine cleaning with broader facility support', 'body' => 'Cleaning requirements often connect with maintenance, manpower, and facility management. PSFM can review combined requests for cleaning, housekeeping, manpower supply, maintenance, and technical support under one coordinated enquiry.'],
                ],
                'sections_ar' => [
                    ['heading' => 'معايير التنظيف تؤثر على ثقة العملاء', 'body' => 'يتم تقييم المكاتب والفنادق والعيادات والمتاجر والمستودعات ومواقع المشاريع من خلال مستوى النظافة والنظام. يساعد روتين التنظيف المنظم على الحفاظ على بيئة عمل موثوقة وتقليل الملاحظات المرتبطة بالنظافة.'],
                    ['heading' => 'التدبير يدعم المظهر وسير الخدمة', 'body' => 'تساعد فرق التدبير في الحفاظ على المناطق التي يراها العملاء والموظفون. في الفنادق والمباني التجارية، تعد معايير المظهر والزي والمواد الاستهلاكية ودورات دورات المياه ومتابعة المشرف جزءاً أساسياً.'],
                    ['heading' => 'الاستعانة بمزود خارجي تحسن الاستمرارية', 'body' => 'يمكن لشريك الخدمات المساندة أن يساعد في ضبط الحضور ودعم الاستبدال وتخطيط الجداول وتغييرات النطاق، وهذا مهم للشركات التي لا تريد إدارة التوظيف والإشراف داخلياً.'],
                    ['heading' => 'اربط التنظيف بدعم المرافق', 'body' => 'غالباً ما ترتبط متطلبات التنظيف بالصيانة والعمالة وإدارة المرافق. يمكن لـ PSFM مراجعة طلبات تشمل التنظيف والتدبير والعمالة والصيانة والدعم الفني بتنسيق واحد.'],
                ],
                'links' => [
                    ['/service/specialized-cleaning-services', 'Cleaning Services'],
                    ['/service/soft-services-housekeeping', 'Housekeeping Services'],
                    ['/locations/cleaning-services-jeddah', 'Cleaning Services in Jeddah'],
                    ['/contact', 'Request Cleaning Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide commercial cleaning in Saudi Arabia?', 'answer' => 'Yes. PSFM provides commercial cleaning, office cleaning, housekeeping, deep cleaning, and soft service support for Saudi business clients.'],
                    ['question' => 'Can cleaning be combined with manpower supply?', 'answer' => 'Yes. PSFM can review combined cleaning, housekeeping, manpower, maintenance, and facility management requirements.'],
                ],
            ],
            [
                'slug' => 'manpower-supply-saudi-arabia-reliable-workforce-partner',
                'title' => 'Manpower Supply in Saudi Arabia: Choosing a Reliable Workforce Partner',
                'title_ar' => 'توريد القوى العاملة في السعودية: اختيار شريك موثوق للعمالة',
                'summary' => 'How Saudi companies can evaluate manpower supply partners for cleaners, helpers, technicians, supervisors, logistics support, and project workforce needs.',
                'summary_ar' => 'كيف تقيم الشركات السعودية شركاء توريد العمالة للمنظفين والعمال والفنيين والمشرفين والدعم اللوجستي واحتياجات المشاريع.',
                'category' => 'Manpower Supply',
                'image' => 'psfm-manpower-supply-warehouse-team.jpg',
                'meta_title' => 'Saudi Manpower Supply Partner Selection Guide | PSFM',
                'meta_title_ar' => 'شركة توريد قوى عاملة في السعودية | PSFM',
                'meta_description' => 'A guide to choosing manpower supply in Saudi Arabia for facility operations, cleaning, maintenance, logistics, and project support.',
                'meta_description_ar' => 'دليل لاختيار توريد القوى العاملة في السعودية للتشغيل والتنظيف والصيانة واللوجستيات ودعم المشاريع.',
                'keywords' => 'manpower supply company in Saudi Arabia, manpower supply Jeddah, workforce outsourcing KSA, project manpower Saudi Arabia',
                'keywords_ar' => 'شركة توريد قوى عاملة في السعودية، توريد عمالة جدة، تعهيد القوى العاملة في المملكة، عمالة مشاريع السعودية',
                'intro' => 'Manpower supply is a critical requirement for many Saudi companies. Facilities, warehouses, hospitality properties, retail operations, industrial sites, and project teams often need cleaners, helpers, technicians, supervisors, coordinators, and support staff without building every role internally.',
                'intro_ar' => 'يعد توريد القوى العاملة مطلباً أساسياً لكثير من الشركات في السعودية. تحتاج المرافق والمستودعات والفنادق والمتاجر والمواقع الصناعية وفرق المشاريع إلى عمال وفنيين ومشرفين ومنسقين ودعم تشغيلي دون بناء كل الوظائف داخلياً.',
                'sections' => [
                    ['heading' => 'Match manpower to the actual site requirement', 'body' => 'A reliable workforce partner should ask about job category, quantity, shift schedule, site access, contract period, supervision needs, and replacement expectations. Clear scope reduces deployment confusion.'],
                    ['heading' => 'Review workforce supervision', 'body' => 'Manpower supply should not stop at headcount. Attendance, communication, safety awareness, site discipline, and supervisor coordination are important for long-term reliability.'],
                    ['heading' => 'Use manpower for multi-service operations', 'body' => 'Manpower supply is often connected to cleaning, housekeeping, warehouse support, loading and unloading, maintenance, and facility support. PSFM can connect manpower requirements with broader operational service planning.'],
                    ['heading' => 'Prepare practical request details', 'body' => 'For a stronger response, include city, site location, role category, number of personnel, working hours, start date, contract type, and any required experience level.'],
                ],
                'sections_ar' => [
                    ['heading' => 'طابق العمالة مع احتياج الموقع الفعلي', 'body' => 'يجب أن يسأل شريك العمالة عن الفئة الوظيفية والعدد والوردية ودخول الموقع ومدة العقد واحتياج الإشراف وتوقعات الاستبدال. وضوح النطاق يقلل الارتباك عند الحشد.'],
                    ['heading' => 'راجع الإشراف على القوى العاملة', 'body' => 'لا يجب أن يتوقف توريد العمالة عند العدد فقط. فالحضور والتواصل والوعي بالسلامة والانضباط في الموقع وتنسيق المشرف عناصر مهمة للاستمرارية.'],
                    ['heading' => 'استخدم العمالة للعمليات متعددة الخدمات', 'body' => 'يرتبط توريد العمالة غالباً بالتنظيف والتدبير ودعم المستودعات والتحميل والتفريغ والصيانة ودعم المرافق. تستطيع PSFM ربط متطلبات العمالة بخطة تشغيل أوسع.'],
                    ['heading' => 'جهز تفاصيل طلب عملية', 'body' => 'للحصول على استجابة أفضل، اذكر المدينة وموقع العمل وفئة الدور والعدد وساعات العمل وتاريخ البدء ونوع العقد ومستوى الخبرة المطلوب.'],
                ],
                'links' => [
                    ['/service/manpower-supply-services', 'Manpower Supply'],
                    ['/service/warehouse-logistics-manpower', 'Warehouse Manpower'],
                    ['/locations/manpower-supply-company-riyadh', 'Manpower Supply in Riyadh'],
                    ['/contact', 'Request Workforce Support'],
                ],
                'faqs' => [
                    ['question' => 'What manpower categories can PSFM support?', 'answer' => 'PSFM can review requirements for cleaners, helpers, housekeepers, technicians, supervisors, site coordinators, warehouse support, logistics support, and project-based workforce needs.'],
                    ['question' => 'Can manpower be arranged for projects?', 'answer' => 'Yes. PSFM can review project-based manpower requirements based on scope, timeline, location, and required support roles.'],
                ],
            ],
            [
                'slug' => 'building-maintenance-services-saudi-arabia-hvac-electrical-plumbing-civil',
                'title' => 'Building Maintenance Services in Saudi Arabia: HVAC, Electrical, Plumbing and Civil Works',
                'title_ar' => 'خدمات صيانة المباني في السعودية: التكييف والكهرباء والسباكة والأعمال المدنية',
                'summary' => 'A business-focused guide to planned and reactive building maintenance, HVAC support, electrical troubleshooting, plumbing repair, and civil works in KSA.',
                'summary_ar' => 'دليل للشركات حول الصيانة المخططة والعاجلة للمباني ودعم التكييف والكهرباء والسباكة والأعمال المدنية في المملكة.',
                'category' => 'Building Maintenance',
                'image' => 'psfm-mep-electrical-team-preparation.jpg',
                'meta_title' => 'Building Maintenance Company in KSA | HVAC Electrical Plumbing',
                'meta_title_ar' => 'شركة صيانة مباني في السعودية | تكييف كهرباء سباكة',
                'meta_description' => 'PSFM explains building maintenance in Saudi Arabia across HVAC, AC, electrical, plumbing, civil works, and facility support.',
                'meta_description_ar' => 'توضح PSFM صيانة المباني في السعودية عبر التكييف والكهرباء والسباكة والأعمال المدنية ودعم المرافق.',
                'keywords' => 'building maintenance company in KSA, HVAC maintenance Saudi Arabia, electrical maintenance Saudi Arabia, plumbing maintenance Saudi Arabia, civil works KSA',
                'keywords_ar' => 'شركة صيانة مباني في السعودية، صيانة تكييف السعودية، صيانة كهرباء السعودية، صيانة سباكة السعودية، أعمال مدنية المملكة',
                'intro' => 'Building maintenance protects business continuity. AC/HVAC faults, electrical issues, plumbing leaks, civil repairs, and general maintenance gaps can affect staff productivity, customer experience, safety, and operating cost. Saudi businesses need maintenance support that is planned, responsive, and coordinated.',
                'intro_ar' => 'تحمي صيانة المباني استمرارية الأعمال. أعطال التكييف والكهرباء وتسربات السباكة والإصلاحات المدنية وفجوات الصيانة تؤثر على الإنتاجية وتجربة العملاء والسلامة والتكلفة التشغيلية. تحتاج الشركات السعودية إلى دعم صيانة مخطط وسريع ومنظم.',
                'sections' => [
                    ['heading' => 'Planned maintenance reduces disruption', 'body' => 'Routine checks help identify issues before they become urgent. Planned maintenance can cover AC servicing, electrical checks, plumbing inspection, minor repairs, and general site condition follow-up.'],
                    ['heading' => 'Reactive support still needs structure', 'body' => 'Urgent maintenance should be handled through clear communication, priority classification, access coordination, and practical reporting. This reduces downtime and avoids repeated unresolved issues.'],
                    ['heading' => 'Technical work connects with facility operations', 'body' => 'Maintenance is part of the wider facility ecosystem. Cleaning teams, supervisors, security access, tenants, guests, and site operations may all be affected by maintenance activity.'],
                    ['heading' => 'Define the scope before quotation', 'body' => 'Share the system type, issue history, site location, preferred timing, photos if available, and whether the work is one-time or part of a recurring contract.'],
                ],
                'sections_ar' => [
                    ['heading' => 'الصيانة المخططة تقلل التعطيل', 'body' => 'تساعد الفحوصات الدورية على اكتشاف المشكلات قبل أن تصبح عاجلة. يمكن أن تشمل الصيانة المخططة خدمة التكييف وفحص الكهرباء والسباكة والإصلاحات البسيطة ومتابعة حالة الموقع.'],
                    ['heading' => 'الدعم العاجل يحتاج إلى تنظيم', 'body' => 'يجب التعامل مع الصيانة العاجلة عبر تواصل واضح وتصنيف الأولوية وتنسيق الدخول والتقارير العملية، مما يقلل التوقف وتكرار المشكلات غير المحلولة.'],
                    ['heading' => 'الأعمال الفنية مرتبطة بتشغيل المرافق', 'body' => 'الصيانة جزء من منظومة المرفق. قد تتأثر فرق التنظيف والمشرفون ودخول الموقع والمستأجرون والضيوف والعمليات اليومية بأعمال الصيانة.'],
                    ['heading' => 'حدد النطاق قبل العرض', 'body' => 'شارك نوع النظام وتاريخ المشكلة وموقع العمل والتوقيت المناسب والصور إن وجدت وهل العمل لمرة واحدة أو ضمن عقد متكرر.'],
                ],
                'links' => [
                    ['/service/maintenance-operation-services', 'Maintenance Services'],
                    ['/service/mep-contracting', 'MEP Support'],
                    ['/service/civil-construction', 'Civil Works'],
                    ['/locations/hvac-maintenance-company-jeddah', 'HVAC Maintenance in Jeddah'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide HVAC maintenance in Saudi Arabia?', 'answer' => 'Yes. PSFM can review AC/HVAC support, maintenance, troubleshooting, and technical coordination needs across Saudi Arabia.'],
                    ['question' => 'Can PSFM support electrical, plumbing, and civil works?', 'answer' => 'Yes. PSFM can review electrical, plumbing, civil repair, and building maintenance requirements based on site scope and location.'],
                ],
            ],
            [
                'slug' => 'complete-facility-management-commercial-industrial-clients-ksa',
                'title' => 'Complete Facility Management Solutions for Commercial and Industrial Clients in KSA',
                'title_ar' => 'حلول إدارة مرافق متكاملة للعملاء التجاريين والصناعيين في السعودية',
                'summary' => 'How commercial and industrial clients in KSA can combine facility management, manpower, cleaning, maintenance, logistics support, and contracting services.',
                'summary_ar' => 'كيف يمكن للعملاء التجاريين والصناعيين في السعودية الجمع بين إدارة المرافق والعمالة والتنظيف والصيانة والدعم اللوجستي والتعاقدي.',
                'category' => 'Facility Management',
                'image' => 'psfm-industrial-container-logistics.jpg',
                'meta_title' => 'Complete Facility Management Solutions in KSA | PSFM',
                'meta_title_ar' => 'حلول إدارة مرافق متكاملة في السعودية | PSFM',
                'meta_description' => 'Complete facility management solutions in KSA for commercial and industrial clients needing manpower, cleaning, maintenance, HVAC, and contracting support.',
                'meta_description_ar' => 'حلول إدارة مرافق متكاملة في السعودية للعملاء التجاريين والصناعيين الذين يحتاجون عمالة وتنظيف وصيانة وتكييف ودعم تعاقدي.',
                'keywords' => 'facility management company in Saudi Arabia, industrial facility management KSA, commercial facility management Saudi Arabia, facility support KSA',
                'keywords_ar' => 'شركة إدارة مرافق في السعودية، إدارة مرافق صناعية في المملكة، إدارة مرافق تجارية في السعودية، دعم مرافق في المملكة',
                'intro' => 'Commercial and industrial clients often need multiple service lines at the same time. A warehouse may need manpower, loading support, cleaning, maintenance, and HVAC coordination. A commercial building may need housekeeping, technical support, civil repairs, and planned maintenance. A complete facility management approach helps connect these requirements.',
                'intro_ar' => 'غالباً ما يحتاج العملاء التجاريون والصناعيون إلى أكثر من خط خدمة في الوقت نفسه. قد يحتاج المستودع إلى عمالة ودعم تحميل وتنظيف وصيانة وتكييف، بينما يحتاج المبنى التجاري إلى تدبير ودعم فني وإصلاحات مدنية وصيانة مخططة. النهج المتكامل يربط هذه المتطلبات.',
                'sections' => [
                    ['heading' => 'Integrated scope improves accountability', 'body' => 'When services are planned together, clients can clarify responsibility, escalation, site reporting, and manpower allocation more easily. This is useful for multi-shift, multi-zone, and project-based environments.'],
                    ['heading' => 'Commercial clients need presentation and uptime', 'body' => 'Offices, retail locations, hospitality facilities, and mixed-use buildings need clean spaces, functioning systems, reliable manpower, and responsive maintenance. Service continuity affects the client experience.'],
                    ['heading' => 'Industrial sites need operational coordination', 'body' => 'Industrial and logistics environments require practical planning around access, safety, manpower movement, warehouse routines, loading requirements, equipment support, and technical response.'],
                    ['heading' => 'One enquiry can cover multiple services', 'body' => 'PSFM can review combined requests for facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, and contracting support across KSA.'],
                ],
                'sections_ar' => [
                    ['heading' => 'النطاق المتكامل يحسن المسؤولية', 'body' => 'عند تخطيط الخدمات معاً، يسهل على العميل توضيح المسؤوليات والتصعيد والتقارير وتوزيع العمالة، وهذا مهم للبيئات متعددة الورديات والمناطق والمشاريع.'],
                    ['heading' => 'العملاء التجاريون يحتاجون إلى المظهر والاستمرارية', 'body' => 'تحتاج المكاتب والمتاجر والفنادق والمباني متعددة الاستخدام إلى مساحات نظيفة وأنظمة عاملة وعمّال موثوقين وصيانة سريعة. تؤثر الاستمرارية على تجربة العميل.'],
                    ['heading' => 'المواقع الصناعية تحتاج تنسيقاً تشغيلياً', 'body' => 'تتطلب البيئات الصناعية واللوجستية تخطيطاً عملياً للدخول والسلامة وحركة العمالة وروتين المستودع والتحميل ودعم المعدات والاستجابة الفنية.'],
                    ['heading' => 'طلب واحد يمكن أن يغطي عدة خدمات', 'body' => 'يمكن لـ PSFM مراجعة طلبات تشمل إدارة المرافق وتوريد العمالة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية والدعم التعاقدي في السعودية.'],
                ],
                'links' => [
                    ['/service', 'All PSFM Services'],
                    ['/service/industrial-services', 'Industrial Support'],
                    ['/locations/facility-management-services-saudi-arabia', 'Saudi Arabia Coverage'],
                    ['/contact', 'Discuss Multi-Service Support'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM combine multiple services in one proposal?', 'answer' => 'Yes. PSFM can review multi-service requirements that include facility management, manpower, cleaning, maintenance, HVAC, electrical, plumbing, civil works, and contracting support.'],
                    ['question' => 'Does PSFM support industrial clients?', 'answer' => 'Yes. PSFM can review support requirements for industrial, warehouse, logistics, plant, and project-based environments across KSA.'],
                ],
            ],
            [
                'slug' => 'psfm-reliable-facility-management-partner-saudi-arabia',
                'title' => 'Why PSFM is a Reliable Facility Management Partner for Businesses Across Saudi Arabia',
                'title_ar' => 'لماذا تعد PSFM شريكاً موثوقاً لإدارة المرافق للشركات في السعودية',
                'summary' => 'Learn how Premium Support Facility Management Ltd supports Saudi businesses with service coordination, manpower, cleaning, maintenance, and contracting support.',
                'summary_ar' => 'تعرف كيف تدعم Premium Support Facility Management Ltd الشركات في السعودية عبر التنسيق والعمالة والتنظيف والصيانة والدعم التعاقدي.',
                'category' => 'PSFM Company Guide',
                'image' => 'psfm-facility-management-technical-team.jpg',
                'meta_title' => 'PSFM Facility Management Partner in Saudi Arabia',
                'meta_title_ar' => 'PSFM شريك إدارة مرافق في السعودية',
                'meta_description' => 'Why Premium Support Facility Management Ltd is a reliable PSFM partner for facility management, manpower supply, cleaning, maintenance, and contracting support in Saudi Arabia.',
                'meta_description_ar' => 'لماذا تعد Premium Support Facility Management Ltd شريكاً موثوقاً لإدارة المرافق والعمالة والتنظيف والصيانة والدعم التعاقدي في السعودية.',
                'keywords' => 'Premium Support Facility Management Ltd, PSFM Saudi Arabia, facility management company Saudi Arabia, PSFM facility services',
                'keywords_ar' => 'Premium Support Facility Management Ltd، PSFM السعودية، شركة إدارة مرافق السعودية، خدمات PSFM للمرافق',
                'intro' => 'Premium Support Facility Management Ltd (PSFM) supports Saudi business clients that need practical, responsive, and professionally coordinated facility services. The company focuses on facility management, manpower supply, housekeeping, cleaning, maintenance, civil works, plumbing, electrical works, AC/HVAC support, and contracting services across KSA.',
                'intro_ar' => 'تدعم Premium Support Facility Management Ltd (PSFM) عملاء الأعمال في السعودية الذين يحتاجون خدمات مرافق عملية وسريعة ومنظمة مهنياً. تركز الشركة على إدارة المرافق وتوريد العمالة والتدبير والتنظيف والصيانة والأعمال المدنية والسباكة والكهرباء والتكييف والدعم التعاقدي في المملكة.',
                'sections' => [
                    ['heading' => 'Saudi business focus', 'body' => 'PSFM positions its services around real operating needs in Saudi Arabia, including Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, and wider KSA service enquiries.'],
                    ['heading' => 'Clear communication channels', 'body' => 'Clients can reach PSFM by phone, WhatsApp, email, or the website enquiry form. Clear communication helps support quotation requests, scope review, and urgent coordination needs.'],
                    ['heading' => 'Practical multi-service capability', 'body' => 'Businesses often need several facility services at once. PSFM can review combined requirements for manpower, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, and operational support.'],
                    ['heading' => 'Responsible trust presentation', 'body' => 'PSFM uses professional trust content without adding fake reviews, fake ratings, or unverifiable client names. Public reputation signals should be confirmed through approved client feedback and the official Google Business Profile.'],
                ],
                'sections_ar' => [
                    ['heading' => 'تركيز على سوق الأعمال السعودي', 'body' => 'تضع PSFM خدماتها حول الاحتياجات التشغيلية في السعودية، بما في ذلك جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع ومناطق أخرى داخل المملكة.'],
                    ['heading' => 'قنوات تواصل واضحة', 'body' => 'يمكن للعملاء التواصل مع PSFM عبر الهاتف أو الواتساب أو البريد أو نموذج الموقع. يساعد التواصل الواضح في طلبات العروض ومراجعة النطاق والتنسيق العاجل.'],
                    ['heading' => 'قدرة عملية متعددة الخدمات', 'body' => 'غالباً ما تحتاج الشركات إلى عدة خدمات مرافق في وقت واحد. يمكن لـ PSFM مراجعة متطلبات العمالة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية والدعم التشغيلي.'],
                    ['heading' => 'عرض الثقة بمسؤولية', 'body' => 'تعرض PSFM محتوى الثقة بشكل مهني دون مراجعات أو تقييمات أو أسماء عملاء غير مؤكدة. يجب تأكيد إشارات السمعة العامة عبر ملاحظات العملاء المعتمدة وملف Google Business الرسمي.'],
                ],
                'links' => [
                    ['/about', 'About PSFM'],
                    ['/service', 'PSFM Services'],
                    ['/locations', 'KSA Service Coverage'],
                    ['/contact', 'Contact PSFM'],
                ],
                'faqs' => [
                    ['question' => 'What does PSFM provide?', 'answer' => 'PSFM provides facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, industrial support, and contracting services across Saudi Arabia.'],
                    ['question' => 'How can businesses contact PSFM?', 'answer' => 'Businesses can call +966 12 696 9308, WhatsApp +966 51 050 2530, email info@premium-sa.com, or submit an enquiry through the contact page.'],
                ],
            ],
            [
                'slug' => 'facility-management-manpower-support-major-cities-saudi-arabia',
                'title' => 'Facility Management and Manpower Support Across Major Cities in Saudi Arabia',
                'title_ar' => 'إدارة المرافق وتوريد العمالة عبر المدن الرئيسية في السعودية',
                'summary' => 'A Saudi city coverage guide explaining how PSFM supports facility management, manpower, cleaning, housekeeping, maintenance, HVAC, and contracting enquiries across major KSA markets.',
                'summary_ar' => 'دليل لتغطية المدن السعودية يوضح كيف تدعم PSFM طلبات إدارة المرافق والعمالة والتنظيف والتدبير والصيانة والتكييف والمقاولات في المدن الرئيسية.',
                'category' => 'Saudi City Coverage',
                'image' => 'psfm-container-inspection-supervision.jpg',
                'meta_title' => 'Facility Management Across Major Saudi Cities | PSFM',
                'meta_title_ar' => 'إدارة المرافق عبر مدن السعودية | PSFM',
                'meta_description' => 'PSFM supports facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, and contracting enquiries across major Saudi cities.',
                'meta_description_ar' => 'تدعم PSFM طلبات إدارة المرافق وتوريد العمالة والتنظيف والصيانة والتكييف والمقاولات عبر المدن السعودية الرئيسية.',
                'keywords' => 'facility management company in Saudi Arabia, manpower supply company in Saudi Arabia, facility management services across KSA, Saudi city facility support',
                'keywords_ar' => 'شركة إدارة مرافق في السعودية، شركة توريد عمالة في السعودية، خدمات إدارة المرافق في مدن المملكة، دعم مرافق في السعودية',
                'intro' => 'Saudi companies often operate across more than one city. Procurement teams, project managers, facility supervisors, hotel operators, retailers, logistics teams, and industrial clients need partners who can understand city-specific operating conditions while keeping communication and quotation review consistent.',
                'intro_ar' => 'تعمل كثير من الشركات السعودية في أكثر من مدينة. تحتاج فرق المشتريات ومديرو المشاريع ومشرفو المرافق ومشغلو الفنادق والتجزئة واللوجستيات والعملاء الصناعيون إلى شريك يفهم ظروف كل مدينة مع الحفاظ على تنسيق واضح ومراجعة عروض الأسعار بشكل منظم.',
                'sections' => [
                    ['heading' => 'City coverage should be practical, not misleading', 'body' => 'A professional service provider should be clear about its real office location and service coverage. PSFM is headquartered in Al Faisaliyyah, Jeddah and reviews service requirements for other Saudi cities as coverage areas, not fake branches.'],
                    ['heading' => 'Core services remain consistent across KSA', 'body' => 'Facility management, manpower supply, cleaning, housekeeping, building maintenance, AC/HVAC, electrical, plumbing, civil works, and contracting support can be reviewed based on city, site type, manpower need, access timing, and project schedule.'],
                    ['heading' => 'Jeddah remains the head office market', 'body' => 'Jeddah is the primary verified head office location for PSFM. Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Taif, Tabuk, Abha, Khamis Mushait, Al Ahsa, Qassim, and other cities are described as service coverage areas.'],
                    ['heading' => 'How to request city-specific support', 'body' => 'Share the city, exact site area, facility type, service category, manpower quantity if applicable, start date, access schedule, and expected contract duration. This helps PSFM prepare a more relevant response.'],
                ],
                'sections_ar' => [
                    ['heading' => 'تغطية المدن يجب أن تكون واضحة وليست مضللة', 'body' => 'يجب أن توضح الشركة موقع مكتبها الحقيقي ونطاق تغطية الخدمة. يقع المكتب الرئيسي لـ PSFM في حي الفيصلية، جدة، وتراجع متطلبات الخدمة للمدن الأخرى كمناطق تغطية وليس كفروع وهمية.'],
                    ['heading' => 'الخدمات الأساسية تبقى متسقة في المملكة', 'body' => 'يمكن مراجعة إدارة المرافق وتوريد العمالة والتنظيف والتدبير وصيانة المباني والتكييف والكهرباء والسباكة والأعمال المدنية والمقاولات حسب المدينة ونوع الموقع واحتياج العمالة وجدول المشروع.'],
                    ['heading' => 'جدة هي سوق المكتب الرئيسي', 'body' => 'جدة هي موقع المكتب الرئيسي الموثق لـ PSFM. أما الرياض ومكة والمدينة والدمام والخبر والجبيل وينبع والطائف وتبوك وأبها وخميس مشيط والأحساء والقصيم ومدن أخرى فتُعرض كمناطق تغطية خدمة.'],
                    ['heading' => 'طريقة طلب دعم حسب المدينة', 'body' => 'شارك المدينة ومنطقة الموقع ونوع المنشأة وفئة الخدمة وعدد العمالة إن وجد وتاريخ البدء وجدول الدخول ومدة العقد المتوقعة. يساعد ذلك PSFM في إعداد استجابة مناسبة.'],
                ],
                'links' => [
                    ['/locations/facility-management-company-jeddah', 'Facility Management Company in Jeddah'],
                    ['/locations/facility-management-company-riyadh', 'Facility Management Company in Riyadh'],
                    ['/locations/facility-management-company-dammam', 'Facility Management Company in Dammam'],
                    ['/locations/facility-management-services-saudi-arabia', 'Saudi Arabia Coverage'],
                    ['/contact', 'Request City-Specific Support'],
                ],
                'faqs' => [
                    ['question' => 'Which Saudi cities does PSFM mention for service coverage?', 'answer' => 'PSFM mentions Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Taif, Tabuk, Abha, Khamis Mushait, Al Ahsa, Qassim, and other Saudi locations as service coverage areas.'],
                    ['question' => 'Does PSFM list non-Jeddah cities as branches?', 'answer' => 'No. PSFM lists Al Faisaliyyah, Jeddah as the real head office and describes other Saudi cities as service coverage areas based on project requirements.'],
                ],
            ],
            [
                'slug' => 'cleaning-housekeeping-maintenance-commercial-facilities-jeddah',
                'title' => 'Cleaning, Housekeeping and Maintenance Services for Commercial Facilities in Jeddah',
                'title_ar' => 'خدمات التنظيف والتدبير والصيانة للمنشآت التجارية في جدة',
                'summary' => 'A Jeddah-focused guide for commercial facilities needing cleaning, housekeeping, building maintenance, AC/HVAC, electrical, plumbing, civil works, and coordinated support.',
                'summary_ar' => 'دليل مخصص لجدة للمنشآت التجارية التي تحتاج التنظيف والتدبير وصيانة المباني والتكييف والكهرباء والسباكة والأعمال المدنية والدعم المنسق.',
                'category' => 'Cleaning & Maintenance',
                'image' => 'psfm-commercial-office-cleaning.jpg',
                'meta_title' => 'Cleaning, Housekeeping & Maintenance in Jeddah | PSFM',
                'meta_title_ar' => 'تنظيف وتدبير وصيانة في جدة | PSFM',
                'meta_description' => 'PSFM supports Jeddah commercial facilities with cleaning, housekeeping, maintenance, AC/HVAC, electrical, plumbing, civil works, and manpower coordination.',
                'meta_description_ar' => 'تدعم PSFM المنشآت التجارية في جدة بخدمات التنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية والعمالة.',
                'keywords' => 'cleaning company in Jeddah, housekeeping services in Jeddah, maintenance company in Jeddah, commercial cleaning Jeddah',
                'keywords_ar' => 'شركة تنظيف في جدة، خدمات تدبير في جدة، شركة صيانة في جدة، تنظيف تجاري جدة',
                'intro' => 'Commercial facilities in Jeddah need a clean, safe, and operationally ready environment every day. Offices, retail spaces, hospitality properties, clinics, warehouses, and mixed-use buildings often require cleaning, housekeeping, maintenance, AC/HVAC, electrical, plumbing, civil repair, and manpower support at the same time.',
                'intro_ar' => 'تحتاج المنشآت التجارية في جدة إلى بيئة نظيفة وآمنة وجاهزة للتشغيل يومياً. غالباً ما تحتاج المكاتب والمتاجر والفنادق والعيادات والمستودعات والمباني متعددة الاستخدام إلى التنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والإصلاحات المدنية والعمالة في الوقت نفسه.',
                'sections' => [
                    ['heading' => 'Cleaning and housekeeping protect the client experience', 'body' => 'Daily cleaning, washroom routines, waste handling, surface care, housekeeping presentation, and supervisor follow-up affect how staff, visitors, tenants, and customers judge a commercial facility.'],
                    ['heading' => 'Maintenance supports uptime and safety', 'body' => 'Commercial sites need practical building maintenance support for AC/HVAC comfort, electrical readiness, plumbing issues, minor civil repairs, and general operational continuity.'],
                    ['heading' => 'A combined scope reduces vendor fragmentation', 'body' => 'When cleaning, housekeeping, manpower, and maintenance are reviewed together, the client can set clearer responsibility, escalation, attendance, reporting, and quality expectations.'],
                    ['heading' => 'Jeddah head office support', 'body' => 'PSFM is headquartered in Al Faisaliyyah, Jeddah, making Jeddah a priority local market for facility service discussions, quotation review, and service coordination.'],
                ],
                'sections_ar' => [
                    ['heading' => 'التنظيف والتدبير يحميان تجربة العميل', 'body' => 'تؤثر النظافة اليومية وروتين دورات المياه والتخلص من النفايات والعناية بالأسطح ومظهر التدبير ومتابعة المشرفين على تقييم الموظفين والزوار والمستأجرين والعملاء للمنشأة التجارية.'],
                    ['heading' => 'الصيانة تدعم الاستمرارية والسلامة', 'body' => 'تحتاج المواقع التجارية إلى صيانة مباني عملية تشمل راحة التكييف وجاهزية الكهرباء ومعالجة مشاكل السباكة والإصلاحات المدنية البسيطة واستمرارية التشغيل.'],
                    ['heading' => 'النطاق المشترك يقلل تعدد المزودين', 'body' => 'عند مراجعة التنظيف والتدبير والعمالة والصيانة معاً، يستطيع العميل تحديد المسؤوليات والتصعيد والحضور والتقارير ومعايير الجودة بشكل أوضح.'],
                    ['heading' => 'دعم المكتب الرئيسي في جدة', 'body' => 'يقع المكتب الرئيسي لـ PSFM في حي الفيصلية، جدة، مما يجعل جدة سوقاً محلياً رئيسياً لمناقشة خدمات المرافق ومراجعة عروض الأسعار والتنسيق التشغيلي.'],
                ],
                'links' => [
                    ['/service/specialized-cleaning-services', 'Cleaning Services'],
                    ['/service/soft-services-housekeeping', 'Housekeeping Services'],
                    ['/service/maintenance-operation-services', 'Building Maintenance'],
                    ['/locations/facility-management-company-jeddah', 'Jeddah Facility Management'],
                    ['/contact', 'Request Jeddah Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide cleaning and housekeeping in Jeddah?', 'answer' => 'Yes. PSFM supports cleaning, housekeeping, soft services, manpower, and facility management requirements for Jeddah commercial facilities.'],
                    ['question' => 'Can PSFM combine cleaning with maintenance in Jeddah?', 'answer' => 'Yes. PSFM can review combined cleaning, housekeeping, building maintenance, AC/HVAC, electrical, plumbing, civil works, and manpower support requirements in Jeddah.'],
                ],
            ],
            [
                'slug' => 'bangladeshi-recruitment-manpower-supply-ksa-guide',
                'title' => 'Bangladeshi Recruitment and Manpower Supply Support for Saudi Businesses',
                'title_ar' => 'دعم التوظيف وتوريد العمالة البنغلاديشية للشركات في السعودية',
                'summary' => 'A practical guide for Saudi businesses reviewing Bangladeshi recruitment, manpower supply planning, workforce categories, compliance-aware coordination, and project staffing support with PSFM.',
                'summary_ar' => 'دليل عملي للشركات في السعودية عند مراجعة احتياجات التوظيف والعمالة البنغلاديشية وتخطيط القوى العاملة والتنسيق المهني ودعم فرق المشاريع مع PSFM.',
                'category' => 'Recruitment & Manpower',
                'image' => 'psfm-manpower-supply-warehouse-team.jpg',
                'meta_title' => 'Bangladeshi Recruitment & Manpower Supply in KSA | PSFM',
                'meta_title_ar' => 'توظيف وتوريد عمالة بنغلاديشية في السعودية | PSFM',
                'meta_description' => 'PSFM supports Saudi businesses with Bangladeshi recruitment planning, manpower supply coordination, workforce categories, and project staffing support across KSA.',
                'meta_description_ar' => 'تدعم PSFM الشركات في السعودية بتخطيط التوظيف وتوريد العمالة البنغلاديشية وتنسيق القوى العاملة وفرق المشاريع في المملكة.',
                'keywords' => 'Bangladeshi recruitment KSA, Bangladeshi manpower supply Saudi Arabia, recruitment KSA, manpower supply company in Saudi Arabia, workforce support Saudi Arabia',
                'keywords_ar' => 'توظيف عمالة بنغلاديشية في السعودية، توريد عمالة بنغلاديشية السعودية، شركة توريد عمالة في السعودية، دعم القوى العاملة في السعودية',
                'intro' => 'Saudi businesses often need dependable manpower for facility management, cleaning, housekeeping, maintenance support, logistics, hospitality, industrial sites, and project-based operations. When Bangladeshi recruitment or workforce supply is part of the requirement, the process should be handled with clear scope, compliant coordination, realistic timelines, and proper supervision expectations.',
                'intro_ar' => 'تحتاج الشركات في السعودية غالباً إلى قوى عاملة يمكن الاعتماد عليها لإدارة المرافق والتنظيف والتدبير ودعم الصيانة واللوجستيات والضيافة والمواقع الصناعية والمشاريع. عندما يكون التوظيف أو توريد العمالة البنغلاديشية جزءاً من المتطلبات، يجب التعامل معه من خلال نطاق واضح وتنسيق ملتزم وجداول زمنية واقعية وتوقعات إشراف مناسبة.',
                'sections' => [
                    ['heading' => 'Start with the required workforce category', 'body' => 'Before requesting Bangladeshi manpower supply in Saudi Arabia, define the required roles clearly. Common requirements may include cleaners, helpers, housekeepers, general workers, facility support staff, technicians, maintenance helpers, warehouse support, hospitality support, and project manpower. Clear job categories help avoid unsuitable profiles and unrealistic quotations.'],
                    ['heading' => 'Use compliant recruitment and mobilization language', 'body' => 'Recruitment support should never be treated as a shortcut or guarantee. Saudi employers should review documentation, employment terms, mobilization timelines, accommodation expectations, safety requirements, and site rules through the correct legal and operational channels. PSFM positions workforce support as coordination and planning, not a promise of visa or government approval outcomes.'],
                    ['heading' => 'Match manpower to site operations', 'body' => 'Bangladeshi workforce planning can support cleaning, housekeeping, facility management, logistics, civil support, maintenance assistance, and other operational scopes when the client defines the site environment, shift pattern, supervisor needs, language requirements, and performance expectations. This improves continuity after mobilization.'],
                    ['heading' => 'How PSFM reviews manpower enquiries', 'body' => 'PSFM reviews manpower and recruitment-related enquiries based on city, work location, role category, number of workers, contract duration, mobilization timeline, accommodation or transport notes, supervision requirements, and service scope. This helps the team respond with a practical coordination path for Saudi business clients.'],
                ],
                'sections_ar' => [
                    ['heading' => 'ابدأ بتحديد فئة القوى العاملة المطلوبة', 'body' => 'قبل طلب توريد عمالة بنغلاديشية في السعودية، يجب تحديد الأدوار المطلوبة بوضوح. قد تشمل المتطلبات عمال النظافة والمساعدين وموظفي التدبير والعمالة العامة وفرق دعم المرافق والفنيين ومساعدي الصيانة ودعم المستودعات والضيافة وفرق المشاريع. يساعد وضوح الفئات على تجنب الترشيحات غير المناسبة والعروض غير الواقعية.'],
                    ['heading' => 'استخدم لغة توظيف وحشد ملتزمة', 'body' => 'لا يجب التعامل مع دعم التوظيف كاختصار أو ضمان. ينبغي على أصحاب العمل في السعودية مراجعة الوثائق وشروط العمل وجداول الحشد ومتطلبات السكن والسلامة وقواعد الموقع عبر القنوات النظامية والتشغيلية الصحيحة. تعرض PSFM دعم القوى العاملة كتخطيط وتنسيق وليس كوعد بنتائج تأشيرات أو موافقات حكومية.'],
                    ['heading' => 'طابق العمالة مع عمليات الموقع', 'body' => 'يمكن أن يدعم تخطيط العمالة البنغلاديشية نطاقات التنظيف والتدبير وإدارة المرافق واللوجستيات والدعم المدني ومساعدة الصيانة وغيرها من المتطلبات التشغيلية عندما يحدد العميل بيئة الموقع ونمط الورديات واحتياجات الإشراف ومتطلبات اللغة وتوقعات الأداء.'],
                    ['heading' => 'كيف تراجع PSFM طلبات العمالة', 'body' => 'تراجع PSFM طلبات العمالة والتوظيف بناءً على المدينة وموقع العمل وفئة الدور وعدد العمال ومدة العقد وجدول الحشد وملاحظات السكن أو النقل ومتطلبات الإشراف ونطاق الخدمة. يساعد ذلك على تقديم مسار تنسيق عملي لعملاء الشركات في السعودية.'],
                ],
                'links' => [
                    ['/service/recruitment', 'Recruitment & Workforce Supply Services'],
                    ['/service/manpower-supply-services', 'Manpower Supply Services'],
                    ['/service/facilities-management', 'Facility Management'],
                    ['/locations/facility-management-services-saudi-arabia', 'Saudi Arabia Service Coverage'],
                    ['/contact', 'Discuss Manpower Requirements'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM support Bangladeshi manpower supply requirements in Saudi Arabia?', 'answer' => 'PSFM can review Bangladeshi manpower supply and recruitment-support enquiries as part of workforce planning, manpower coordination, and project staffing discussions for Saudi business clients.'],
                    ['question' => 'Does PSFM guarantee visa approvals or government processing timelines?', 'answer' => 'No. PSFM does not present recruitment support as a visa guarantee or government approval promise. Requirements should be reviewed through proper legal, documentation, and operational channels.'],
                    ['question' => 'Which roles can be discussed for manpower supply?', 'answer' => 'Clients can discuss cleaners, helpers, housekeepers, general workers, facility support staff, maintenance helpers, technicians, hospitality support, warehouse support, and project manpower needs.'],
                ],
            ],
        ];
    }

    private function body(array $post): string
    {
        $sections = collect($post['sections'])
            ->map(fn (array $section) => "<h2>{$section['heading']}</h2>\n<p>{$section['body']}</p>")
            ->implode("\n\n");

        $links = collect($post['links'])
            ->map(fn (array $link) => '<li><a href="' . $link[0] . '">' . $link[1] . '</a></li>')
            ->implode("\n");

        $faqs = collect($post['faqs'])
            ->map(fn (array $faq) => "<h3>{$faq['question']}</h3>\n<p>{$faq['answer']}</p>")
            ->implode("\n");

        return <<<HTML
<p>{$post['intro']}</p>

{$sections}

<h2>Helpful PSFM service and location links</h2>
<p>Use these related pages to compare service scope, city coverage, and quotation paths before contacting PSFM.</p>
<ul>
{$links}
</ul>

<h2>Frequently asked questions</h2>
{$faqs}

<h2>Request PSFM support</h2>
<p>Need reliable facility management, manpower supply, cleaning, or maintenance support in Saudi Arabia? Contact Premium Support Facility Management Ltd for professional service coordination across KSA.</p>
<p><a href="/contact">Request a proposal</a>, call <a href="tel:+966126969308">+966 12 696 9308</a>, or message PSFM on <a href="https://wa.me/966510502530">WhatsApp +966 51 050 2530</a>.</p>
HTML;
    }

    private function bodyAr(array $post): string
    {
        $sections = collect($post['sections_ar'])
            ->map(fn (array $section) => "<h2>{$section['heading']}</h2>\n<p>{$section['body']}</p>")
            ->implode("\n\n");

        $links = collect($post['links'])
            ->map(fn (array $link) => '<li><a href="' . $link[0] . '">' . $link[1] . '</a></li>')
            ->implode("\n");

        $faqs = collect([
            [
                'question' => 'هل تدعم PSFM هذه المتطلبات في السعودية؟',
                'answer' => 'نعم. تراجع PSFM متطلبات إدارة المرافق والعمالة والتنظيف والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية حسب المدينة ونطاق العمل واحتياج الموقع.',
            ],
            [
                'question' => 'كيف يمكن طلب عرض سعر من PSFM؟',
                'answer' => 'يمكن التواصل عبر الاتصال أو الواتساب أو البريد الإلكتروني أو نموذج التواصل مع ذكر المدينة وموقع العمل ونوع الخدمة والمدة المطلوبة وأي تفاصيل تشغيلية مهمة.',
            ],
        ])
            ->map(fn (array $faq) => "<h3>{$faq['question']}</h3>\n<p>{$faq['answer']}</p>")
            ->implode("\n");

        return <<<HTML
<p>{$post['intro_ar']}</p>

{$sections}

<h2>روابط خدمات ومناطق مفيدة من PSFM</h2>
<p>استخدم هذه الصفحات المرتبطة لمقارنة نطاق الخدمة وتغطية المدن ومسار طلب عرض السعر قبل التواصل مع PSFM.</p>
<ul>
{$links}
</ul>

<h2>أسئلة شائعة</h2>
{$faqs}

<h2>طلب دعم PSFM</h2>
<p>هل تحتاج إلى إدارة مرافق أو توريد قوى عاملة أو تنظيف أو صيانة في السعودية؟ تواصل مع Premium Support Facility Management Ltd لتنسيق خدمات مهنية في أنحاء المملكة.</p>
<p><a href="/contact">اطلب عرضاً</a> أو اتصل على <a href="tel:+966126969308">+966 12 696 9308</a> أو راسل PSFM عبر <a href="https://wa.me/966510502530">واتساب +966 51 050 2530</a>.</p>
HTML;
    }
}
