<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmRecruitmentSeoBlogSeeder extends Seeder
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
                'categories' => 'Recruitment & Manpower',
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
                'slug' => 'recruitment-company-saudi-arabia-facility-project-workforce',
                'title' => 'Recruitment Company in Saudi Arabia for Facility Management and Project Workforce',
                'title_ar' => 'شركة توظيف في السعودية لدعم إدارة المرافق وقوى العمل للمشاريع',
                'summary' => 'A practical guide for Saudi employers planning recruitment and manpower support for facility management, cleaning, maintenance, logistics, and project operations.',
                'summary_ar' => 'دليل عملي لأصحاب الأعمال في السعودية عند التخطيط للتوظيف ودعم القوى العاملة لإدارة المرافق والتنظيف والصيانة واللوجستيات والمشاريع.',
                'image' => 'psfm-facility-management-technical-team.jpg',
                'meta_title' => 'Recruitment Company in Saudi Arabia for Facility Workforce | PSFM',
                'meta_title_ar' => 'شركة توظيف في السعودية لدعم قوى العمل | PSFM',
                'meta_description' => 'PSFM explains how Saudi companies can plan recruitment and manpower supply for facility management, cleaning, maintenance, logistics, and projects.',
                'meta_description_ar' => 'توضح PSFM كيف تخطط الشركات السعودية للتوظيف وتوريد العمالة لإدارة المرافق والتنظيف والصيانة واللوجستيات والمشاريع.',
                'keywords' => 'recruitment company in Saudi Arabia, recruitment KSA, manpower supply company in Saudi Arabia, facility management workforce, project manpower Saudi Arabia',
                'keywords_ar' => 'شركة توظيف في السعودية، توظيف في السعودية، شركة توريد عمالة في السعودية، عمالة إدارة مرافق، عمالة مشاريع السعودية',
                'intro' => 'Saudi employers often need practical workforce support for active facilities, construction support, logistics sites, hospitality operations, retail locations, and project mobilization. Choosing a recruitment and manpower partner is not only about finding people. It is about matching job categories, site conditions, supervision needs, work schedules, compliance requirements, and replacement planning.',
                'intro_ar' => 'تحتاج الشركات في السعودية غالباً إلى دعم عملي للقوى العاملة في المرافق العاملة ومواقع المشاريع واللوجستيات والضيافة والتجزئة. اختيار شريك توظيف وتوريد عمالة لا يتعلق فقط بتوفير الأشخاص، بل بمطابقة الفئات الوظيفية مع ظروف الموقع والإشراف والجداول ومتطلبات الالتزام وخطط الاستبدال.',
                'sections' => [
                    ['heading' => 'Start with role clarity', 'body' => 'Before contacting a recruitment company in Saudi Arabia, employers should define the role category, number of workers, preferred experience, work location, shift timing, reporting structure, contract duration, and expected start date. Clear role information helps avoid weak shortlists and improves workforce planning.'],
                    ['heading' => 'Connect recruitment with manpower deployment', 'body' => 'Recruitment becomes more useful when it connects with day-to-day site support. Facility management sites may need cleaners, housekeepers, helpers, technicians, supervisors, MEP assistants, civil support workers, warehouse teams, and project coordinators. PSFM reviews these requirements as part of practical manpower and facility support planning.'],
                    ['heading' => 'Plan supervision and communication early', 'body' => 'For Saudi business operations, workforce continuity depends on attendance, supervisor reporting, replacement handling, safety awareness, and client communication. Employers should discuss how mobilization, site coordination, escalation, and performance follow-up will work before the team starts.'],
                    ['heading' => 'Prepare a quotation-ready enquiry', 'body' => 'A stronger enquiry should include city, site type, manpower count, job categories, shift schedule, accommodation or transport expectations if applicable, preferred contract period, and any required documentation standards. PSFM can then review the request and respond with a clearer service discussion.'],
                ],
                'sections_ar' => [
                    ['heading' => 'ابدأ بتوضيح الأدوار', 'body' => 'قبل التواصل مع شركة توظيف في السعودية، يجب تحديد الفئة الوظيفية وعدد العمالة والخبرة المطلوبة وموقع العمل والوردية وهيكل الإشراف ومدة العقد وتاريخ البدء المتوقع. يساعد وضوح الأدوار على تحسين التخطيط.'],
                    ['heading' => 'اربط التوظيف بالحشد التشغيلي', 'body' => 'يصبح التوظيف أكثر فاعلية عندما يرتبط بدعم الموقع اليومي. قد تحتاج مرافق التشغيل إلى عمال نظافة، تدبير، مساعدين، فنيين، مشرفين، دعم MEP، عمال أعمال مدنية، فرق مستودعات ومنسقي مشاريع.'],
                    ['heading' => 'خطط للإشراف والتواصل مبكراً', 'body' => 'تعتمد استمرارية القوى العاملة في السعودية على الحضور وتقارير المشرفين والاستبدال والوعي بالسلامة والتواصل مع العميل. من المهم توضيح آلية الحشد والتنسيق والتصعيد قبل بدء العمل.'],
                    ['heading' => 'جهز طلباً مناسباً لعرض السعر', 'body' => 'يجب أن يتضمن الطلب المدينة ونوع الموقع وعدد العمالة والفئات المطلوبة والورديات ومدة العقد وأي متطلبات وثائقية. يساعد ذلك PSFM على مراجعة الطلب بوضوح.'],
                ],
                'links' => [
                    ['/service/recruitment', 'Recruitment Support'],
                    ['/service/manpower-supply-services', 'Manpower Supply Services'],
                    ['/service/facilities-management', 'Facility Management Services'],
                    ['/locations/facility-management-services-saudi-arabia', 'Saudi Arabia Service Coverage'],
                    ['/contact', 'Request Recruitment Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM support recruitment and manpower planning in Saudi Arabia?', 'answer' => 'Yes. PSFM reviews recruitment and manpower support requirements for facility management, cleaning, housekeeping, maintenance, logistics, and project-based operations across Saudi Arabia.'],
                    ['question' => 'What should employers prepare before requesting recruitment support?', 'answer' => 'Employers should prepare the job category, number of workers, city, site type, shift timing, contract duration, start date, and any required experience or documentation standards.'],
                    ['question' => 'Does PSFM guarantee visa or government approvals?', 'answer' => 'No. PSFM does not publish guarantees for visas, government approvals, or sponsorship outcomes. Requirements are reviewed based on scope, compliance, and available service capability.'],
                ],
            ],
            [
                'slug' => 'recruitment-company-jeddah-cleaning-housekeeping-maintenance-teams',
                'title' => 'Recruitment Company in Jeddah for Cleaning, Housekeeping and Maintenance Teams',
                'title_ar' => 'شركة توظيف في جدة لفرق التنظيف والهاوس كيبنج والصيانة',
                'summary' => 'How Jeddah employers can prepare recruitment and manpower requests for cleaning staff, housekeeping teams, maintenance helpers, and site support roles.',
                'summary_ar' => 'كيف تجهز الشركات في جدة طلبات التوظيف وتوريد العمالة لعمال التنظيف والهاوس كيبنج ومساعدي الصيانة ودعم المواقع.',
                'image' => 'psfm-commercial-office-cleaning.jpg',
                'meta_title' => 'Recruitment Company in Jeddah for Cleaning & Maintenance Teams',
                'meta_title_ar' => 'شركة توظيف في جدة لفرق التنظيف والصيانة',
                'meta_description' => 'Guide for Jeddah employers seeking cleaning, housekeeping, maintenance, and site support recruitment or manpower supply through PSFM.',
                'meta_description_ar' => 'دليل لشركات جدة التي تبحث عن توظيف أو توريد عمالة للتنظيف والهاوس كيبنج والصيانة ودعم المواقع مع PSFM.',
                'keywords' => 'recruitment company in Jeddah, cleaning staff recruitment Jeddah, housekeeping manpower Jeddah, maintenance manpower Jeddah, manpower supply Jeddah',
                'keywords_ar' => 'شركة توظيف في جدة، توظيف عمال نظافة جدة، عمالة هاوس كيبنج جدة، عمالة صيانة جدة، توريد عمالة جدة',
                'intro' => 'Jeddah is a major business hub for offices, hotels, retail locations, logistics operations, staff accommodation, commercial buildings, and project sites. Many employers need cleaning, housekeeping, maintenance, and support teams that can be coordinated according to site rules, shift schedules, and service expectations.',
                'intro_ar' => 'تعد جدة مركزاً مهماً للمكاتب والفنادق والتجزئة واللوجستيات وسكن العاملين والمباني التجارية ومواقع المشاريع. تحتاج العديد من الشركات إلى فرق تنظيف وهاوس كيبنج وصيانة ودعم تتناسب مع قواعد الموقع والجداول ومتطلبات الخدمة.',
                'sections' => [
                    ['heading' => 'Recruitment should reflect the work environment', 'body' => 'Cleaning and housekeeping roles for offices are different from hotel, mall, warehouse, clinic, or project site requirements. Employers should explain the environment, work pressure, customer-facing expectations, uniform standards, and reporting needs.'],
                    ['heading' => 'Maintenance support requires practical screening', 'body' => 'Maintenance helpers and technicians should be matched to the real work scope, whether it involves general maintenance, AC/HVAC assistance, plumbing support, electrical assistance, civil repair help, or MEP coordination.'],
                    ['heading' => 'Jeddah head office support', 'body' => 'PSFM is headquartered in Al Faisaliyyah, Jeddah. This makes Jeddah a primary local service area for discussions related to recruitment, manpower supply, cleaning, housekeeping, maintenance, and facility support requirements.'],
                    ['heading' => 'Combine recruitment with service supervision', 'body' => 'Employers should not only ask for workers; they should also discuss coordination, replacement, attendance, supervisor follow-up, and service reporting. These points help keep operations stable after deployment.'],
                ],
                'sections_ar' => [
                    ['heading' => 'يجب أن يعكس التوظيف بيئة العمل', 'body' => 'تختلف أدوار التنظيف والهاوس كيبنج للمكاتب عن الفنادق والمولات والمستودعات والعيادات ومواقع المشاريع. يجب شرح بيئة العمل وضغط التشغيل ومتطلبات التعامل مع العملاء والزي والتقارير.'],
                    ['heading' => 'دعم الصيانة يحتاج إلى فرز عملي', 'body' => 'يجب مطابقة مساعدي الصيانة والفنيين مع نطاق العمل الفعلي، سواء كان صيانة عامة أو دعم تكييف أو سباكة أو كهرباء أو إصلاحات مدنية أو تنسيق MEP.'],
                    ['heading' => 'دعم المكتب الرئيسي في جدة', 'body' => 'يقع المكتب الرئيسي لشركة PSFM في حي الفيصلية، جدة. ولذلك تعد جدة منطقة خدمة رئيسية لمتطلبات التوظيف وتوريد العمالة والتنظيف والهاوس كيبنج والصيانة.'],
                    ['heading' => 'اربط التوظيف بالإشراف', 'body' => 'لا يجب أن يطلب أصحاب العمل العمالة فقط، بل يجب توضيح التنسيق والاستبدال والحضور ومتابعة المشرف والتقارير لضمان استقرار التشغيل.'],
                ],
                'links' => [
                    ['/locations/facility-management-company-jeddah', 'Jeddah Facility Management'],
                    ['/service/recruitment', 'Recruitment Services'],
                    ['/service/soft-services-housekeeping', 'Housekeeping Support'],
                    ['/service/maintenance-operation-services', 'Maintenance Support'],
                    ['/contact', 'Contact PSFM in Jeddah'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide recruitment support in Jeddah?', 'answer' => 'Yes. PSFM reviews recruitment and manpower support needs for Jeddah-based cleaning, housekeeping, maintenance, facility, and project operations.'],
                    ['question' => 'Where is PSFM located in Jeddah?', 'answer' => 'Premium Support Facility Management Ltd is headquartered in Al Faisaliyyah, Jeddah, Saudi Arabia.'],
                ],
            ],
            [
                'slug' => 'manpower-recruitment-riyadh-commercial-industrial-operations',
                'title' => 'Manpower Recruitment in Riyadh for Commercial and Industrial Operations',
                'title_ar' => 'توظيف وتوريد العمالة في الرياض للعمليات التجارية والصناعية',
                'summary' => 'A Riyadh-focused guide for companies planning manpower recruitment for offices, warehouses, industrial sites, cleaning teams, and project support.',
                'summary_ar' => 'دليل يركز على الرياض للشركات التي تخطط لتوظيف وتوريد العمالة للمكاتب والمستودعات والمواقع الصناعية وفرق التنظيف ودعم المشاريع.',
                'image' => 'psfm-industrial-container-logistics.jpg',
                'meta_title' => 'Manpower Recruitment in Riyadh for Business Operations | PSFM',
                'meta_title_ar' => 'توظيف وتوريد العمالة في الرياض للأعمال | PSFM',
                'meta_description' => 'PSFM supports Riyadh businesses with manpower recruitment planning for commercial, industrial, logistics, cleaning, and project workforce needs.',
                'meta_description_ar' => 'تدعم PSFM شركات الرياض في تخطيط توظيف وتوريد العمالة للعمليات التجارية والصناعية واللوجستية والتنظيف والمشاريع.',
                'keywords' => 'manpower recruitment Riyadh, manpower supply Riyadh, recruitment KSA, commercial manpower Riyadh, industrial workforce Riyadh',
                'keywords_ar' => 'توظيف عمالة الرياض، توريد عمالة الرياض، توظيف السعودية، عمالة تجارية الرياض، قوى عاملة صناعية الرياض',
                'intro' => 'Riyadh businesses often operate across offices, commercial towers, logistics platforms, retail spaces, industrial support sites, and project environments. Workforce planning should be structured around job category, shift coverage, worksite conditions, supervision, and replacement expectations.',
                'intro_ar' => 'تعمل شركات الرياض غالباً في المكاتب والأبراج التجارية والمنصات اللوجستية ومتاجر التجزئة والمواقع الصناعية والمشاريع. يجب أن يبنى تخطيط القوى العاملة على الفئات الوظيفية والورديات وظروف الموقع والإشراف والاستبدال.',
                'sections' => [
                    ['heading' => 'Commercial operations need dependable support teams', 'body' => 'Offices, malls, retail units, and commercial properties may need cleaning staff, helpers, reception support, maintenance assistance, and facility support workers. Recruitment planning should reflect opening hours, customer-facing standards, and supervisor reporting.'],
                    ['heading' => 'Industrial and logistics sites need site-ready manpower', 'body' => 'Warehouses, distribution sites, workshops, and industrial facilities may need loading and unloading labour, helpers, cleaners, maintenance support, and supervisors who understand site discipline and safety communication.'],
                    ['heading' => 'Riyadh is service coverage, not a branch claim', 'body' => 'PSFM is headquartered in Al Faisaliyyah, Jeddah, and provides service coverage for Riyadh-based clients based on project scope, manpower requirements, schedule, and operational readiness.'],
                    ['heading' => 'Plan mobilization before the start date', 'body' => 'A practical manpower plan should include candidate profile, number of workers, deployment date, site induction, access requirements, uniforms, shift timing, and communication channel.'],
                ],
                'sections_ar' => [
                    ['heading' => 'العمليات التجارية تحتاج فرق دعم موثوقة', 'body' => 'قد تحتاج المكاتب والمولات والمتاجر والمباني التجارية إلى عمال تنظيف ومساعدين ودعم استقبال ومساندة صيانة وعمال مرافق. يجب أن يعكس التخطيط ساعات العمل ومعايير التعامل والتقارير.'],
                    ['heading' => 'المواقع الصناعية واللوجستية تحتاج عمالة جاهزة', 'body' => 'قد تحتاج المستودعات ومراكز التوزيع والورش والمرافق الصناعية إلى عمال تحميل وتفريغ ومساعدين ومنظفين ودعم صيانة ومشرفين لديهم فهم لانضباط الموقع والسلامة.'],
                    ['heading' => 'الرياض منطقة تغطية خدمة وليست فرعاً', 'body' => 'يقع المكتب الرئيسي لشركة PSFM في حي الفيصلية، جدة، وتقدم الشركة تغطية خدمة لعملاء الرياض حسب نطاق المشروع ومتطلبات العمالة والجدول والجاهزية التشغيلية.'],
                    ['heading' => 'خطط للحشد قبل تاريخ البدء', 'body' => 'يجب أن تتضمن الخطة العملية ملف المرشح وعدد العمالة وتاريخ الحشد وتعريف الموقع ومتطلبات الدخول والزي والوردية وقناة التواصل.'],
                ],
                'links' => [
                    ['/locations/facility-management-company-riyadh', 'Manpower and Facility Support in Riyadh'],
                    ['/service/manpower-supply-services', 'Manpower Supply'],
                    ['/service/warehouse-logistics-manpower', 'Warehouse & Logistics Manpower'],
                    ['/contact', 'Request Riyadh Manpower Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM provide manpower recruitment support in Riyadh?', 'answer' => 'Yes. PSFM provides service coverage for Riyadh-based clients based on project scope, manpower requirements, schedule, and operational readiness.'],
                    ['question' => 'Does PSFM have a Riyadh branch?', 'answer' => 'PSFM’s head office is in Al Faisaliyyah, Jeddah. Riyadh is described as a service coverage area, not a physical branch address.'],
                ],
            ],
            [
                'slug' => 'bangladeshi-manpower-recruitment-saudi-facility-management-projects',
                'title' => 'Bangladeshi Manpower Recruitment for Saudi Facility Management Projects',
                'title_ar' => 'توظيف العمالة البنجلاديشية لمشاريع إدارة المرافق في السعودية',
                'summary' => 'A compliance-aware guide for Saudi employers considering Bangladeshi manpower for cleaning, housekeeping, facility support, logistics, and project workforce needs.',
                'summary_ar' => 'دليل عملي لأصحاب الأعمال في السعودية عند دراسة العمالة البنجلاديشية للتنظيف والهاوس كيبنج ودعم المرافق واللوجستيات والمشاريع.',
                'image' => 'psfm-manpower-supply-warehouse-team.jpg',
                'meta_title' => 'Bangladeshi Manpower Recruitment for Saudi Projects | PSFM',
                'meta_title_ar' => 'توظيف العمالة البنجلاديشية للمشاريع السعودية | PSFM',
                'meta_description' => 'Guide for Saudi employers planning Bangladeshi manpower recruitment for facility management, cleaning, housekeeping, logistics, and project support.',
                'meta_description_ar' => 'دليل لأصحاب الأعمال في السعودية لتخطيط توظيف العمالة البنجلاديشية لإدارة المرافق والتنظيف والهاوس كيبنج واللوجستيات والمشاريع.',
                'keywords' => 'Bangladeshi manpower recruitment Saudi Arabia, Bangladeshi recruitment in KSA, Bangladeshi manpower supply Saudi Arabia, recruitment KSA, facility management manpower',
                'keywords_ar' => 'توظيف العمالة البنجلاديشية في السعودية، عمالة بنجلاديشية في المملكة، توريد عمالة بنجلاديشية السعودية، توظيف السعودية، عمالة إدارة مرافق',
                'intro' => 'Bangladeshi manpower is often considered by Saudi employers for cleaning, housekeeping, facility support, logistics, site assistance, and project workforce needs. A safe recruitment discussion should focus on role clarity, compliance, documentation readiness, realistic timelines, supervision, and site suitability rather than unsupported promises.',
                'intro_ar' => 'تنظر بعض الشركات السعودية إلى العمالة البنجلاديشية لتلبية احتياجات التنظيف والهاوس كيبنج ودعم المرافق واللوجستيات ومساندة المواقع والمشاريع. يجب أن يركز النقاش الآمن على وضوح الدور والالتزام وجاهزية الوثائق والجداول الواقعية والإشراف وملاءمة الموقع بدلاً من الوعود غير المدعومة.',
                'sections' => [
                    ['heading' => 'Define the exact manpower category', 'body' => 'Employers should specify whether they need cleaners, housekeepers, helpers, loading and unloading labour, facility assistants, maintenance helpers, or project support workers. This helps shortlist candidates against the actual work requirement.'],
                    ['heading' => 'Keep compliance and documentation realistic', 'body' => 'Recruitment and manpower planning must respect applicable rules, client requirements, documentation standards, medical fitness expectations, and contract terms. PSFM does not publish guarantees for visas, sponsorship outcomes, or government approvals.'],
                    ['heading' => 'Plan language, supervision, and site induction', 'body' => 'For international workforce support, employers should consider supervisor language, safety briefing, site induction, uniform standards, accommodation or transport expectations where relevant, and daily attendance reporting.'],
                    ['heading' => 'Connect recruitment with facility operations', 'body' => 'Bangladeshi workforce support may be used in cleaning, housekeeping, warehouse support, facility assistance, and project support. PSFM can review how these manpower requirements connect with wider facility management and service operations.'],
                ],
                'sections_ar' => [
                    ['heading' => 'حدد فئة العمالة بدقة', 'body' => 'يجب على أصحاب العمل تحديد ما إذا كانت الحاجة لعمال نظافة أو هاوس كيبنج أو مساعدين أو عمال تحميل وتفريغ أو مساعدين مرافق أو مساعدين صيانة أو عمال دعم مشاريع.'],
                    ['heading' => 'تعامل مع الالتزام والوثائق بواقعية', 'body' => 'يجب أن يراعي تخطيط التوظيف وتوريد العمالة الأنظمة والمتطلبات والوثائق واللياقة الطبية وشروط العقد. لا تنشر PSFM ضمانات للتأشيرات أو الكفالات أو الموافقات الحكومية.'],
                    ['heading' => 'خطط للغة والإشراف وتعريف الموقع', 'body' => 'عند دعم القوى العاملة الدولية، يجب مراعاة لغة المشرف وتوعية السلامة وتعريف الموقع ومعايير الزي ومتطلبات السكن أو النقل عند الحاجة وتقارير الحضور اليومية.'],
                    ['heading' => 'اربط التوظيف بتشغيل المرافق', 'body' => 'يمكن استخدام العمالة البنجلاديشية في التنظيف والهاوس كيبنج ودعم المستودعات ومساندة المرافق والمشاريع. يمكن لـ PSFM مراجعة ارتباط هذه المتطلبات بخدمات إدارة المرافق الأوسع.'],
                ],
                'links' => [
                    ['/service/recruitment', 'Recruitment Support'],
                    ['/service/manpower-supply-services', 'Manpower Supply'],
                    ['/service/facilities-management', 'Facility Management'],
                    ['/locations/facility-management-services-saudi-arabia', 'KSA Service Coverage'],
                    ['/contact', 'Discuss Workforce Requirements'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM discuss Bangladeshi manpower requirements for Saudi projects?', 'answer' => 'Yes. PSFM can review Bangladeshi manpower and workforce support requirements for facility management, cleaning, housekeeping, logistics, and project operations based on scope and compliance readiness.'],
                    ['question' => 'Does PSFM promise visa approvals for overseas recruitment?', 'answer' => 'No. PSFM does not promise visa approvals, sponsorship outcomes, or government approvals. Employers should plan requirements according to applicable rules and documentation standards.'],
                    ['question' => 'Which roles are commonly requested for facility projects?', 'answer' => 'Common roles include cleaners, housekeepers, helpers, loading and unloading labour, facility assistants, maintenance helpers, and project support workers.'],
                ],
            ],
            [
                'slug' => 'overseas-recruitment-support-saudi-employers-preparation-guide',
                'title' => 'Overseas Recruitment Support for Saudi Employers: What Companies Should Prepare',
                'title_ar' => 'دعم التوظيف الخارجي لأصحاب الأعمال في السعودية: ما الذي يجب تجهيزه',
                'summary' => 'A preparation checklist for Saudi employers reviewing overseas recruitment support for manpower, facility services, cleaning, logistics, and project teams.',
                'summary_ar' => 'قائمة تحضير لأصحاب الأعمال في السعودية عند مراجعة دعم التوظيف الخارجي للعمالة وخدمات المرافق والتنظيف واللوجستيات وفرق المشاريع.',
                'image' => 'psfm-container-inspection-supervision.jpg',
                'meta_title' => 'Overseas Recruitment Support for Saudi Employers | PSFM',
                'meta_title_ar' => 'دعم التوظيف الخارجي لأصحاب الأعمال في السعودية | PSFM',
                'meta_description' => 'What Saudi employers should prepare before discussing overseas recruitment support for manpower, cleaning, logistics, maintenance, and project teams.',
                'meta_description_ar' => 'ما الذي يجب على أصحاب الأعمال في السعودية تجهيزه قبل مناقشة دعم التوظيف الخارجي للعمالة والتنظيف واللوجستيات والصيانة والمشاريع.',
                'keywords' => 'overseas recruitment Saudi Arabia, recruitment support KSA, manpower recruitment Saudi employers, project workforce Saudi Arabia, manpower supply company in Saudi Arabia',
                'keywords_ar' => 'التوظيف الخارجي السعودية، دعم التوظيف في المملكة، توظيف العمالة لأصحاب الأعمال، قوى عمل المشاريع السعودية، شركة توريد عمالة في السعودية',
                'intro' => 'Overseas recruitment support requires more preparation than a simple worker count. Saudi employers should define workforce categories, scope, contract expectations, documentation requirements, accommodation or transport assumptions, site induction needs, and realistic mobilization timing.',
                'intro_ar' => 'يتطلب دعم التوظيف الخارجي تحضيراً أكبر من مجرد تحديد عدد العمالة. يجب على أصحاب الأعمال في السعودية تحديد الفئات ونطاق العمل وتوقعات العقد والوثائق والسكن أو النقل وتعريف الموقع والوقت الواقعي للحشد.',
                'sections' => [
                    ['heading' => 'Prepare role descriptions', 'body' => 'Each job category should have a simple description covering tasks, experience, working hours, reporting line, physical requirements, safety expectations, and whether the role is client-facing or site support only.'],
                    ['heading' => 'Clarify compliance expectations', 'body' => 'Employers should prepare documentation standards, medical fitness expectations, contract terms, site access requirements, and any client-specific rules. This keeps discussions practical and avoids unrealistic assumptions.'],
                    ['heading' => 'Build a mobilization timeline', 'body' => 'A manpower plan should not assume immediate availability for every category. Screening, documentation, travel readiness, site onboarding, and client approval steps can affect deployment timing.'],
                    ['heading' => 'Coordinate after arrival or deployment', 'body' => 'Recruitment support should connect with attendance, replacement planning, supervisor communication, uniform requirements, and issue escalation once workers are deployed to the site.'],
                ],
                'sections_ar' => [
                    ['heading' => 'جهز وصف الأدوار', 'body' => 'يجب أن يتضمن وصف كل فئة المهام والخبرة وساعات العمل وخط التقارير والمتطلبات البدنية ومتطلبات السلامة وما إذا كان الدور يتعامل مع العملاء أو يدعم الموقع فقط.'],
                    ['heading' => 'وضح توقعات الالتزام', 'body' => 'يجب تجهيز معايير الوثائق واللياقة الطبية وشروط العقد ومتطلبات دخول الموقع وأي قواعد خاصة بالعميل حتى يبقى النقاش عملياً وواقعياً.'],
                    ['heading' => 'ضع جدول حشد واقعي', 'body' => 'لا يجب افتراض التوفر الفوري لكل الفئات. قد تؤثر عمليات الفرز والوثائق وجاهزية السفر وتعريف الموقع وموافقات العميل على توقيت الحشد.'],
                    ['heading' => 'نسق بعد الوصول أو الحشد', 'body' => 'يجب أن يرتبط دعم التوظيف بالحضور وخطط الاستبدال وتواصل المشرف ومتطلبات الزي وتصعيد الملاحظات بعد نشر العمالة في الموقع.'],
                ],
                'links' => [
                    ['/service/recruitment', 'Overseas Recruitment Support'],
                    ['/service/manpower-supply-services', 'Manpower Supply'],
                    ['/contact', 'Send Recruitment Enquiry'],
                    ['/job-apply', 'Career Opportunities'],
                ],
                'faqs' => [
                    ['question' => 'What information should Saudi employers send for overseas recruitment support?', 'answer' => 'Employers should send role categories, manpower quantity, site location, shift timing, contract period, required experience, documentation expectations, and target mobilization date.'],
                    ['question' => 'Can PSFM promise exact mobilization timing?', 'answer' => 'No fixed promise should be assumed without reviewing scope, availability, documentation, compliance requirements, and client approvals.'],
                ],
            ],
            [
                'slug' => 'blue-collar-workforce-recruitment-ksa-cleaning-logistics-site-support',
                'title' => 'Blue-Collar Workforce Recruitment in KSA for Cleaning, Logistics and Site Support',
                'title_ar' => 'توظيف القوى العاملة الميدانية في السعودية للتنظيف واللوجستيات ودعم المواقع',
                'summary' => 'How Saudi businesses can structure blue-collar workforce recruitment for cleaners, helpers, warehouse teams, loading labour, and facility support roles.',
                'summary_ar' => 'كيف تنظم الشركات السعودية توظيف العمالة الميدانية للمنظفين والمساعدين وفرق المستودعات والتحميل ودعم المرافق.',
                'image' => 'psfm-warehouse-logistics-support.jpg',
                'meta_title' => 'Blue-Collar Workforce Recruitment in KSA | PSFM',
                'meta_title_ar' => 'توظيف العمالة الميدانية في السعودية | PSFM',
                'meta_description' => 'Guide to blue-collar workforce recruitment in KSA for cleaning, logistics, loading labour, helpers, facility support, and project site teams.',
                'meta_description_ar' => 'دليل توظيف العمالة الميدانية في السعودية للتنظيف واللوجستيات والتحميل والمساعدين ودعم المرافق وفرق المشاريع.',
                'keywords' => 'blue-collar workforce recruitment KSA, cleaning labour Saudi Arabia, logistics manpower Saudi Arabia, loading unloading labour KSA, site support manpower',
                'keywords_ar' => 'توظيف العمالة الميدانية السعودية، عمال نظافة السعودية، عمالة لوجستية السعودية، عمال تحميل وتفريغ السعودية، عمالة دعم مواقع',
                'intro' => 'Blue-collar workforce recruitment supports the operational backbone of many Saudi businesses. Cleaning crews, helpers, warehouse workers, loading and unloading labour, facility assistants, and site support teams must be selected and coordinated according to real worksite conditions.',
                'intro_ar' => 'يدعم توظيف العمالة الميدانية العمود التشغيلي لكثير من الشركات في السعودية. يجب اختيار وتنسيق فرق التنظيف والمساعدين وعمال المستودعات والتحميل والتفريغ ومساعدي المرافق ودعم المواقع وفق ظروف العمل الفعلية.',
                'sections' => [
                    ['heading' => 'Separate job categories clearly', 'body' => 'Cleaning labour, warehouse helpers, facility assistants, loading teams, and general site support should not be treated as one generic category. Each role has different physical requirements, supervision needs, and work patterns.'],
                    ['heading' => 'Plan around site conditions', 'body' => 'A warehouse, mall, hotel, office tower, construction support site, and logistics platform all require different induction, safety, uniform, access, and reporting practices.'],
                    ['heading' => 'Build replacement and attendance planning', 'body' => 'Blue-collar operations depend on continuity. Employers should ask how attendance, absences, replacement requests, supervisor communication, and escalation will be coordinated.'],
                    ['heading' => 'Use service-linked workforce support', 'body' => 'Recruitment planning becomes stronger when connected with cleaning, housekeeping, logistics, maintenance, and facility management service expectations.'],
                ],
                'sections_ar' => [
                    ['heading' => 'افصل الفئات الوظيفية بوضوح', 'body' => 'لا يجب التعامل مع عمال التنظيف ومساعدي المستودعات ومساعدي المرافق وفرق التحميل ودعم المواقع كفئة واحدة عامة، فلكل دور متطلبات مختلفة.'],
                    ['heading' => 'خطط حسب ظروف الموقع', 'body' => 'تختلف متطلبات المستودع والمول والفندق وبرج المكاتب وموقع المشروع والمنصة اللوجستية من حيث التعريف والسلامة والزي والدخول والتقارير.'],
                    ['heading' => 'ضع خطة للحضور والاستبدال', 'body' => 'تعتمد العمليات الميدانية على الاستمرارية. يجب توضيح آلية الحضور والغياب والاستبدال وتواصل المشرف والتصعيد.'],
                    ['heading' => 'استخدم دعم عمالة مرتبط بالخدمة', 'body' => 'يصبح التخطيط أقوى عندما يرتبط بالتنظيف والهاوس كيبنج واللوجستيات والصيانة وإدارة المرافق.'],
                ],
                'links' => [
                    ['/service/warehouse-logistics-manpower', 'Warehouse & Logistics Manpower'],
                    ['/service/loading-unloading-labour-ksa', 'Loading & Unloading Labour'],
                    ['/service/specialized-cleaning-services', 'Cleaning Services'],
                    ['/contact', 'Request Blue-Collar Workforce Support'],
                ],
                'faqs' => [
                    ['question' => 'What blue-collar workforce roles can PSFM review?', 'answer' => 'PSFM can review requirements for cleaners, helpers, warehouse workers, loading and unloading labour, facility assistants, maintenance helpers, and project site support teams.'],
                    ['question' => 'Can blue-collar manpower be combined with cleaning or logistics services?', 'answer' => 'Yes. PSFM can review combined cleaning, logistics, site support, manpower, and facility support requirements.'],
                ],
            ],
            [
                'slug' => 'hospitality-housekeeping-recruitment-jeddah-makkah',
                'title' => 'Hospitality and Housekeeping Recruitment Support in Jeddah and Makkah',
                'title_ar' => 'دعم توظيف الضيافة والهاوس كيبنج في جدة ومكة',
                'summary' => 'Recruitment and manpower planning guidance for hotels, serviced apartments, commercial hospitality sites, and housekeeping teams in Jeddah and Makkah.',
                'summary_ar' => 'إرشادات لتخطيط التوظيف وتوريد العمالة للفنادق والشقق المخدومة ومواقع الضيافة التجارية وفرق الهاوس كيبنج في جدة ومكة.',
                'image' => 'psfm-hospitality-front-desk-cleaning.jpg',
                'meta_title' => 'Hospitality & Housekeeping Recruitment in Jeddah and Makkah',
                'meta_title_ar' => 'توظيف الضيافة والهاوس كيبنج في جدة ومكة',
                'meta_description' => 'PSFM explains hospitality and housekeeping recruitment support for Jeddah and Makkah hotels, serviced apartments, commercial sites, and project teams.',
                'meta_description_ar' => 'توضح PSFM دعم توظيف الضيافة والهاوس كيبنج في جدة ومكة للفنادق والشقق المخدومة والمواقع التجارية والمشاريع.',
                'keywords' => 'hospitality recruitment Jeddah, housekeeping recruitment Makkah, hotel housekeeping manpower Saudi Arabia, housekeeping company in Saudi Arabia, cleaning company in Jeddah',
                'keywords_ar' => 'توظيف ضيافة جدة، توظيف هاوس كيبنج مكة، عمالة هاوس كيبنج فنادق السعودية، شركة هاوس كيبنج في السعودية، شركة تنظيف في جدة',
                'intro' => 'Hospitality and housekeeping workforce planning requires attention to presentation, hygiene, shift discipline, supervisor follow-up, guest-facing behavior, and daily routine consistency. Jeddah and Makkah employers should define service expectations clearly before requesting recruitment or manpower support.',
                'intro_ar' => 'يتطلب تخطيط قوى العمل في الضيافة والهاوس كيبنج الاهتمام بالمظهر والنظافة والانضباط ومتابعة المشرف وسلوك التعامل مع الضيوف وثبات الروتين اليومي. يجب على أصحاب الأعمال في جدة ومكة تحديد توقعات الخدمة بوضوح قبل طلب الدعم.',
                'sections' => [
                    ['heading' => 'Housekeeping recruitment needs service standards', 'body' => 'Hotels, serviced apartments, staff accommodation, commercial buildings, and hospitality-linked facilities need housekeeping teams that understand room routines, public area cleaning, linen handling, hygiene checks, and supervisor reporting.'],
                    ['heading' => 'Jeddah and Makkah require flexible planning', 'body' => 'Demand can vary by season, occupancy, event activity, project timing, and guest flow. Employers should share expected shift coverage, peak periods, and any special site restrictions.'],
                    ['heading' => 'Recruitment should connect with training and induction', 'body' => 'A good housekeeping plan includes site induction, role briefing, uniform standards, communication channel, quality checks, and escalation method.'],
                    ['heading' => 'PSFM supports hospitality-related service discussions', 'body' => 'PSFM can review housekeeping, cleaning, manpower, maintenance, and facility support requirements for hospitality and commercial clients in Jeddah, Makkah, and other Saudi service coverage areas.'],
                ],
                'sections_ar' => [
                    ['heading' => 'توظيف الهاوس كيبنج يحتاج معايير خدمة', 'body' => 'تحتاج الفنادق والشقق المخدومة وسكن العاملين والمباني التجارية إلى فرق تفهم روتين الغرف وتنظيف المناطق العامة والمفروشات وفحص النظافة وتقارير المشرف.'],
                    ['heading' => 'جدة ومكة تحتاجان تخطيطاً مرناً', 'body' => 'قد يختلف الطلب حسب الموسم والإشغال والفعاليات وتوقيت المشاريع وحركة الضيوف. يجب توضيح التغطية المطلوبة وفترات الذروة وأي قيود خاصة بالموقع.'],
                    ['heading' => 'اربط التوظيف بالتدريب والتعريف', 'body' => 'تتضمن الخطة الجيدة تعريف الموقع وشرح الدور ومعايير الزي وقناة التواصل وفحوصات الجودة وآلية التصعيد.'],
                    ['heading' => 'PSFM تدعم مناقشة خدمات الضيافة', 'body' => 'يمكن لـ PSFM مراجعة متطلبات الهاوس كيبنج والتنظيف والعمالة والصيانة ودعم المرافق للعملاء في جدة ومكة ومناطق التغطية الأخرى.'],
                ],
                'links' => [
                    ['/service/soft-services-housekeeping', 'Housekeeping Services'],
                    ['/service/specialized-cleaning-services', 'Specialized Cleaning Services'],
                    ['/locations/facility-management-company-jeddah', 'Jeddah Service Coverage'],
                    ['/locations/facility-management-company-makkah', 'Makkah Service Coverage'],
                    ['/contact', 'Request Hospitality Workforce Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM review housekeeping recruitment requirements?', 'answer' => 'Yes. PSFM can review housekeeping, cleaning, hospitality support, and manpower requirements based on site type, city, shift timing, and service scope.'],
                    ['question' => 'Can PSFM support Makkah clients?', 'answer' => 'Yes. Makkah is treated as a service coverage area. PSFM is headquartered in Jeddah and reviews requirements for clients across Saudi Arabia.'],
                ],
            ],
            [
                'slug' => 'industrial-manpower-recruitment-dammam-jubail-eastern-province',
                'title' => 'Industrial Manpower Recruitment for Dammam, Jubail and Eastern Province Projects',
                'title_ar' => 'توظيف العمالة الصناعية لمشاريع الدمام والجبيل والمنطقة الشرقية',
                'summary' => 'A guide for industrial and project clients planning manpower recruitment for Dammam, Jubail, Khobar, and Eastern Province support operations.',
                'summary_ar' => 'دليل للعملاء الصناعيين والمشاريع عند تخطيط توظيف وتوريد العمالة في الدمام والجبيل والخبر والمنطقة الشرقية.',
                'image' => 'psfm-loading-unloading-container-support.jpg',
                'meta_title' => 'Industrial Manpower Recruitment in Dammam and Jubail | PSFM',
                'meta_title_ar' => 'توظيف العمالة الصناعية في الدمام والجبيل | PSFM',
                'meta_description' => 'PSFM explains industrial manpower recruitment planning for Dammam, Jubail, Khobar, and Eastern Province projects and facility support operations.',
                'meta_description_ar' => 'توضح PSFM تخطيط توظيف العمالة الصناعية لمشاريع الدمام والجبيل والخبر والمنطقة الشرقية ودعم المرافق.',
                'keywords' => 'industrial manpower recruitment Dammam, Jubail manpower recruitment, Eastern Province workforce Saudi Arabia, industrial manpower KSA, project manpower Dammam',
                'keywords_ar' => 'توظيف عمالة صناعية الدمام، توظيف عمالة الجبيل، قوى عاملة المنطقة الشرقية السعودية، عمالة صناعية السعودية، عمالة مشاريع الدمام',
                'intro' => 'Dammam, Jubail, Khobar, and the Eastern Province include industrial, logistics, commercial, and project environments where workforce planning must consider safety, access, shift coverage, site discipline, and coordination with technical or facility teams.',
                'intro_ar' => 'تضم الدمام والجبيل والخبر والمنطقة الشرقية بيئات صناعية ولوجستية وتجارية ومشاريع، حيث يجب أن يراعي تخطيط القوى العاملة السلامة والدخول والورديات والانضباط والتنسيق مع الفرق الفنية أو فرق المرافق.',
                'sections' => [
                    ['heading' => 'Industrial sites need precise job matching', 'body' => 'Industrial manpower should be matched to the actual support requirement, such as helpers, cleaners, warehouse labour, loading teams, maintenance assistants, MEP support workers, civil support workers, or site supervisors.'],
                    ['heading' => 'Safety and access should be discussed early', 'body' => 'Employers should explain site induction requirements, PPE expectations, restricted areas, access cards, work permits if applicable, and supervisor communication. These details affect readiness and continuity.'],
                    ['heading' => 'Eastern Province coverage is project-based', 'body' => 'PSFM is headquartered in Al Faisaliyyah, Jeddah, and reviews service coverage requirements for Dammam, Jubail, Khobar, and Eastern Province clients based on project scope and schedule.'],
                    ['heading' => 'Connect manpower with technical support', 'body' => 'Industrial operations may need manpower alongside maintenance, HVAC, electrical, plumbing, civil works, logistics, and facility management support. A combined enquiry helps align the team with the site objective.'],
                ],
                'sections_ar' => [
                    ['heading' => 'المواقع الصناعية تحتاج مطابقة دقيقة للأدوار', 'body' => 'يجب مطابقة العمالة الصناعية مع الاحتياج الفعلي مثل المساعدين والمنظفين وعمال المستودعات وفرق التحميل ومساعدي الصيانة ودعم MEP والأعمال المدنية والمشرفين.'],
                    ['heading' => 'ناقش السلامة والدخول مبكراً', 'body' => 'يجب توضيح متطلبات تعريف الموقع ومعدات الوقاية والمناطق المقيدة وبطاقات الدخول وتصاريح العمل عند الحاجة وتواصل المشرف، لأنها تؤثر على الجاهزية والاستمرارية.'],
                    ['heading' => 'تغطية المنطقة الشرقية حسب المشروع', 'body' => 'يقع المكتب الرئيسي لشركة PSFM في حي الفيصلية، جدة، وتراجع الشركة متطلبات التغطية في الدمام والجبيل والخبر والمنطقة الشرقية حسب نطاق المشروع والجدول.'],
                    ['heading' => 'اربط العمالة بالدعم الفني', 'body' => 'قد تحتاج العمليات الصناعية إلى عمالة بجانب الصيانة والتكييف والكهرباء والسباكة والأعمال المدنية واللوجستيات وإدارة المرافق. يساعد الطلب الموحد على مواءمة الفريق مع هدف الموقع.'],
                ],
                'links' => [
                    ['/locations/facility-management-company-dammam', 'Dammam Service Coverage'],
                    ['/locations/facility-management-company-jubail', 'Jubail Service Coverage'],
                    ['/service/warehouse-logistics-manpower', 'Warehouse & Logistics Manpower'],
                    ['/service/manpower-supply-services', 'Manpower Supply'],
                    ['/contact', 'Request Eastern Province Workforce Support'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM support industrial manpower requirements in Dammam and Jubail?', 'answer' => 'Yes. PSFM reviews industrial manpower and project support requirements for Dammam, Jubail, Khobar, and Eastern Province clients based on scope and schedule.'],
                    ['question' => 'Does PSFM have an Eastern Province branch?', 'answer' => 'PSFM’s real head office is in Al Faisaliyyah, Jeddah. Eastern Province cities are described as service coverage areas only.'],
                ],
            ],
        ];
    }

    private function body(array $post): string
    {
        $sections = collect($post['sections'])->map(function (array $section): string {
            return '<h2>' . e($section['heading']) . '</h2><p>' . e($section['body']) . '</p>';
        })->implode('');

        $links = collect($post['links'])->map(function (array $link): string {
            return '<li><a href="' . e($link[0]) . '">' . e($link[1]) . '</a></li>';
        })->implode('');

        $arabicFaqs = $post['faqs_ar'] ?? [
            [
                'question' => 'هل تقدم PSFM دعم التوظيف وتوريد العمالة في السعودية؟',
                'answer' => 'نعم، تراجع PSFM متطلبات التوظيف وتوريد العمالة لدعم إدارة المرافق والتنظيف والهاوس كيبنج والصيانة واللوجستيات والمشاريع في المملكة العربية السعودية.',
            ],
            [
                'question' => 'ما المعلومات المطلوبة قبل طلب دعم التوظيف؟',
                'answer' => 'يفضل مشاركة الفئة الوظيفية، عدد العمالة، المدينة، نوع الموقع، الورديات، مدة العقد، تاريخ البدء، وأي متطلبات خبرة أو وثائق.',
            ],
            [
                'question' => 'هل تضمن PSFM التأشيرات أو الموافقات الحكومية؟',
                'answer' => 'لا تنشر PSFM أي ضمانات للتأشيرات أو الموافقات الحكومية أو نتائج الكفالة. تتم مراجعة الطلبات حسب النطاق ومتطلبات الالتزام وإمكانية الخدمة.',
            ],
        ];

        $faqs = collect($arabicFaqs)->map(function (array $faq): string {
            $question = e($faq['question']);
            $answer = e($faq['answer']);

            return '<div class="psfm-blog-faq-item" data-psfm-faq-question="' . $question . '" data-psfm-faq-answer="' . $answer . '"><h3>' . $question . '</h3><p>' . $answer . '</p></div>';
        })->implode('');

        return <<<HTML
<p>{$post['intro']}</p>
{$sections}
<h2>Related PSFM recruitment, manpower and service pages</h2>
<p>Use the links below to explore connected PSFM service pages and request a practical discussion for recruitment, manpower supply, facility management, cleaning, maintenance, logistics, or project support across Saudi Arabia.</p>
<ul class="psfm-blog-link-list">{$links}</ul>
<div class="psfm-arabic-support" dir="rtl">
    <h2>دعم عربي مختصر</h2>
    <p>{$post['intro_ar']}</p>
</div>
<h2>Frequently Asked Questions</h2>
<div class="psfm-blog-faq">{$faqs}</div>
<div class="psfm-blog-final-cta">
    <h2>Need recruitment or manpower support in Saudi Arabia?</h2>
    <p>Contact Premium Support Facility Management Ltd for practical recruitment, manpower supply, cleaning, housekeeping, facility management, maintenance, logistics, and project support discussions across KSA.</p>
    <p><a href="tel:+966126969308">Call +966 12 696 9308</a> | <a href="https://wa.me/966510502530">WhatsApp +966 51 050 2530</a> | <a href="/contact">Request a Proposal</a></p>
</div>
HTML;
    }

    private function bodyAr(array $post): string
    {
        $sections = collect($post['sections_ar'])->map(function (array $section): string {
            return '<h2>' . e($section['heading']) . '</h2><p>' . e($section['body']) . '</p>';
        })->implode('');

        $links = collect($post['links'])->map(function (array $link): string {
            return '<li><a href="' . e($link[0]) . '">' . e($link[1]) . '</a></li>';
        })->implode('');

        $faqs = collect($post['faqs'])->map(function (array $faq): string {
            $question = e($faq['question']);
            $answer = e($faq['answer']);

            return '<div class="psfm-blog-faq-item" data-psfm-faq-question="' . $question . '" data-psfm-faq-answer="' . $answer . '"><h3>' . $question . '</h3><p>' . $answer . '</p></div>';
        })->implode('');

        return <<<HTML
<p>{$post['intro_ar']}</p>
{$sections}
<h2>روابط خدمات PSFM ذات الصلة</h2>
<p>استخدم الروابط التالية لاستكشاف خدمات PSFM وطلب مناقشة عملية لمتطلبات التوظيف وتوريد العمالة وإدارة المرافق والتنظيف والصيانة والدعم اللوجستي والمشاريع في السعودية.</p>
<ul class="psfm-blog-link-list">{$links}</ul>
<div class="psfm-english-support" dir="ltr">
    <h2>English support summary</h2>
    <p>{$post['intro']}</p>
</div>
<h2>الأسئلة الشائعة</h2>
<div class="psfm-blog-faq">{$faqs}</div>
<div class="psfm-blog-final-cta">
    <h2>هل تحتاج إلى دعم توظيف أو توريد عمالة في السعودية؟</h2>
    <p>تواصل مع Premium Support Facility Management Ltd لمناقشة متطلبات التوظيف وتوريد العمالة والتنظيف والهاوس كيبنج وإدارة المرافق والصيانة واللوجستيات ودعم المشاريع في المملكة.</p>
    <p><a href="tel:+966126969308">اتصل +966 12 696 9308</a> | <a href="https://wa.me/966510502530">واتساب +966 51 050 2530</a> | <a href="/contact">طلب عرض سعر</a></p>
</div>
HTML;
    }
}
