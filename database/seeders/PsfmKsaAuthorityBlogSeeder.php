<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmKsaAuthorityBlogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ($this->topics() as $topic) {
            $blog = Blog::firstOrNew(['slug' => $topic['slug']]);

            if (!$blog->exists) {
                $blog->created_at = $now;
            }

            $blog->fill([
                'image' => $topic['image'],
                'title' => $topic['title'],
                'title_ar' => $topic['title_ar'],
                'sort_description' => $topic['summary'],
                'sort_description_ar' => $topic['summary_ar'],
                'description' => $this->body($topic),
                'description_ar' => $this->bodyAr($topic),
                'categories' => $topic['category'],
                'status' => 1,
                'meta_title' => Str::limit($topic['meta_title'], 68, ''),
                'meta_title_ar' => Str::limit($topic['meta_title_ar'], 68, ''),
                'meta_keywords' => $topic['keywords'],
                'meta_keywords_ar' => $topic['keywords_ar'],
                'meta_description' => Str::limit($topic['meta_description'], 158, ''),
                'meta_description_ar' => Str::limit($topic['meta_description_ar'], 158, ''),
                'updated_at' => $now,
            ]);

            $blog->save();
        }
    }

    private function topics(): array
    {
        return [
            $this->topic('how-to-choose-facility-management-company-saudi-arabia', 'How to Choose a Facility Management Company in Saudi Arabia', 'كيفية اختيار شركة إدارة مرافق في السعودية', 'Facility Management', 'psfm-facility-management-technical-team.jpg', 'facility management company in Saudi Arabia, facility management KSA, FM service provider Saudi Arabia', 'شركة إدارة مرافق في السعودية، خدمات إدارة مرافق، إدارة المرافق للشركات', 'A practical guide for Saudi businesses comparing facility management providers by scope, supervision, responsiveness, service categories, and quotation readiness.', 'دليل عملي للشركات السعودية عند مقارنة مزودي إدارة المرافق حسب النطاق والإشراف والاستجابة وتجهيز طلب العرض.', '/service/facilities-management', '/locations/facility-management-services-saudi-arabia'),
            $this->topic('facility-management-services-jeddah-business-checklist', 'Facility Management Services in Jeddah: What Businesses Should Check', 'خدمات إدارة المرافق في جدة: ما الذي يجب أن تراجعه الشركات', 'Facility Management', 'psfm-hospitality-front-desk-cleaning.jpg', 'facility management services in Jeddah, facility management company Jeddah, Jeddah FM services', 'خدمات إدارة المرافق في جدة، شركة إدارة مرافق في جدة، دعم مرافق جدة', 'A Jeddah-focused checklist covering site scope, cleaning, manpower, HVAC, MEP, civil works, supervision, and monthly support readiness.', 'قائمة مراجعة للشركات في جدة تشمل نطاق الموقع والتنظيف والعمالة والتكييف وMEP والأعمال المدنية والإشراف.', '/locations/facility-management-company-jeddah', '/contact'),
            $this->topic('manpower-supply-riyadh-workforce-planning-projects', 'Manpower Supply in Riyadh: Workforce Planning for Projects', 'توريد القوى العاملة في الرياض: تخطيط العمالة للمشاريع', 'Manpower Supply', 'psfm-manpower-supply-warehouse-team.jpg', 'manpower supply Riyadh, workforce planning Saudi Arabia, project manpower KSA', 'توريد العمالة في الرياض، تخطيط القوى العاملة، عمالة مشاريع في السعودية', 'How Riyadh companies can prepare manpower quantity, role categories, shifts, supervision, replacement expectations, and mobilization timing.', 'كيف تجهز شركات الرياض عدد العمالة والفئات الوظيفية والورديات والإشراف وتوقيت الحشد.', '/service-area/manpower-supply-company-riyadh', '/service/manpower-supply-services'),
            $this->topic('cleaning-services-commercial-buildings-saudi-arabia', 'Cleaning Services for Commercial Buildings in Saudi Arabia', 'خدمات تنظيف المباني التجارية في السعودية', 'Cleaning & Housekeeping', 'psfm-cleaning-commercial-site.jpg', 'commercial cleaning services Saudi Arabia, office cleaning KSA, cleaning company Saudi Arabia', 'خدمات تنظيف تجاري في السعودية، تنظيف مكاتب، شركة تنظيف في السعودية', 'Guidance for commercial buildings that need daily cleaning routines, hygiene control, public area readiness, and supervised soft service teams.', 'إرشادات للمباني التجارية التي تحتاج إلى روتين تنظيف يومي ونظافة ومساحات عامة جاهزة وفرق خاضعة للإشراف.', '/service/specialized-cleaning-services', '/service-area/soft-fm-services-saudi-arabia'),
            $this->topic('hvac-maintenance-commercial-facilities-jeddah', 'HVAC Maintenance for Commercial Facilities in Jeddah', 'صيانة HVAC للمرافق التجارية في جدة', 'HVAC / MEP Maintenance', 'psfm-mep-electrical-team-preparation.jpg', 'HVAC maintenance Jeddah, AC maintenance company Jeddah, commercial HVAC Saudi Arabia', 'صيانة تكييف في جدة، صيانة HVAC، صيانة تكييف تجاري', 'A practical guide to AC/HVAC service planning for Jeddah commercial facilities, including issue reporting, access timing, and technical coordination.', 'دليل عملي لتخطيط صيانة التكييف في مرافق جدة التجارية بما يشمل الإبلاغ عن الأعطال وتوقيت الدخول والتنسيق الفني.', '/locations/hvac-maintenance-company-jeddah', '/service/maintenance-operation-services'),
            $this->topic('soft-fm-vs-hard-fm-services-saudi-businesses', 'Soft FM vs Hard FM Services: What Saudi Businesses Need to Know', 'الخدمات المساندة Soft FM مقابل الخدمات الفنية Hard FM للشركات في السعودية', 'Facility Management', 'psfm-housekeeping-retail-cleaning.jpg', 'Soft FM Saudi Arabia, Hard FM Saudi Arabia, facility management services KSA', 'خدمات Soft FM، خدمات Hard FM، إدارة مرافق في السعودية', 'A clear comparison of soft FM and hard FM services for procurement teams planning cleaning, housekeeping, HVAC, MEP, manpower, and maintenance support.', 'مقارنة واضحة بين Soft FM وHard FM لفرق المشتريات التي تخطط للتنظيف والتدبير والتكييف وMEP والعمالة والصيانة.', '/service-area/soft-fm-services-saudi-arabia', '/service-area/hard-fm-services-saudi-arabia'),
            $this->topic('monthly-maintenance-contracts-reduce-facility-downtime', 'Why Monthly Maintenance Contracts Help Reduce Facility Downtime', 'لماذا تساعد عقود الصيانة الشهرية في تقليل تعطل المرافق', 'HVAC / MEP Maintenance', 'psfm-maintenance-civil-parking-support.jpg', 'monthly maintenance contract Saudi Arabia, facility maintenance KSA, building maintenance Saudi Arabia', 'عقود صيانة شهرية، صيانة مرافق في السعودية، صيانة مباني', 'How monthly maintenance support helps Saudi facilities plan response, inspection routines, workforce readiness, issue tracking, and operational continuity.', 'كيف تساعد عقود الصيانة الشهرية المرافق السعودية في تخطيط الاستجابة والفحص وجاهزية الفرق واستمرارية التشغيل.', '/service/maintenance-operation-services', '/service-area/hard-fm-services-saudi-arabia'),
            $this->topic('professional-housekeeping-hotels-commercial-facilities-saudi-arabia', 'How Professional Housekeeping Supports Hotels and Commercial Facilities', 'كيف يدعم التدبير المهني الفنادق والمرافق التجارية', 'Cleaning & Housekeeping', 'psfm-hospitality-front-desk-cleaning.jpg', 'housekeeping services Saudi Arabia, hotel housekeeping KSA, commercial housekeeping services', 'خدمات هاوس كيبنج في السعودية، تدبير فندقي، خدمات تدبير تجاري', 'A business guide to housekeeping standards, staff presentation, guest-facing routines, supervision, and soft service continuity for Saudi facilities.', 'دليل أعمال حول معايير التدبير ومظهر العاملين والروتين الخدمي والإشراف واستمرارية الخدمات المساندة في السعودية.', '/service/soft-services-housekeeping', '/service-area/facility-management-hotels-hospitality-saudi-arabia'),
        ];
    }

    private function topic(string $slug, string $title, string $titleAr, string $category, string $image, string $keywords, string $keywordsAr, string $summary, string $summaryAr, string $primaryLink, string $secondaryLink): array
    {
        return [
            'slug' => $slug,
            'title' => $title,
            'title_ar' => $titleAr,
            'category' => $category,
            'image' => $image,
            'keywords' => $keywords,
            'keywords_ar' => $keywordsAr,
            'summary' => $summary,
            'summary_ar' => $summaryAr,
            'primary_link' => $primaryLink,
            'secondary_link' => $secondaryLink,
            'meta_title' => $title . ' | PSFM',
            'meta_title_ar' => $titleAr . ' | PSFM',
            'meta_description' => $summary,
            'meta_description_ar' => $summaryAr,
        ];
    }

    private function body(array $topic): string
    {
        return <<<HTML
<p>{$topic['summary']}</p>
<h2>What Saudi businesses should evaluate</h2>
<p>Saudi procurement and operations teams need service partners that can clarify scope before mobilization. The strongest requests define the city, site type, service category, manpower quantity, working hours, safety requirements, access rules, and expected contract model before a quotation is prepared.</p>
<h2>How PSFM supports this requirement</h2>
<p>Premium Support Facility Management Ltd reviews facility management, manpower supply, cleaning, housekeeping, AC/HVAC, electrical, plumbing, civil works, MEP support, industrial support, warehouse manpower, and contracting requirements across Saudi Arabia. The team focuses on practical coordination, workforce readiness, quality supervision, and monthly or project-based support.</p>
<h2>Planning checklist</h2>
<ul>
    <li>Confirm service scope, site location, operating hours, and access limitations.</li>
    <li>Separate soft FM, hard FM, manpower, contracting, and logistics needs where applicable.</li>
    <li>Share manpower quantity, shift pattern, supervision expectations, and start date.</li>
    <li>Clarify whether the requirement is monthly, short-term, one-time, or project-based.</li>
</ul>
<h2>Related PSFM resources</h2>
<p>Review the primary page for <a href="{$topic['primary_link']}">{$topic['title']}</a>, browse the related PSFM page at <a href="{$topic['secondary_link']}">this service or location resource</a>, or <a href="/contact">contact PSFM for a quotation</a>.</p>
<h2>FAQ</h2>
<div data-psfm-faq-question="Can PSFM review this requirement in Saudi Arabia?" data-psfm-faq-answer="Yes. PSFM reviews requirements based on city, site type, service scope, manpower level, schedule, and contract model."><h3>Can PSFM review this requirement in Saudi Arabia?</h3><p>Yes. PSFM reviews requirements based on city, site type, service scope, manpower level, schedule, and contract model.</p></div>
<div data-psfm-faq-question="Can this be arranged as monthly or project-based support?" data-psfm-faq-answer="Yes. PSFM can review monthly contracts, short-term support, one-time scopes, and project-based service requirements where the scope is suitable."><h3>Can this be arranged as monthly or project-based support?</h3><p>Yes. PSFM can review monthly contracts, short-term support, one-time scopes, and project-based service requirements where the scope is suitable.</p></div>
HTML;
    }

    private function bodyAr(array $topic): string
    {
        return <<<HTML
<p>{$topic['summary_ar']}</p>
<h2>ما الذي يجب أن تراجعه الشركات في السعودية</h2>
<p>تحتاج فرق المشتريات والتشغيل في السعودية إلى شريك خدمة يوضح نطاق العمل قبل الحشد. أفضل طلبات الخدمة تحدد المدينة ونوع الموقع وفئة الخدمة وعدد العمالة وساعات العمل ومتطلبات السلامة والدخول ونوع العقد قبل إعداد عرض السعر.</p>
<h2>كيف تدعم PSFM هذا الاحتياج</h2>
<p>تراجع شركة Premium Support Facility Management Ltd متطلبات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير وصيانة التكييف والكهرباء والسباكة والأعمال المدنية ودعم MEP والدعم الصناعي وعمالة المستودعات والمقاولات في مختلف مدن المملكة. يركز الفريق على التنسيق العملي وجاهزية العمالة والإشراف والجودة والدعم الشهري أو القائم على المشاريع.</p>
<h2>قائمة التخطيط</h2>
<ul>
    <li>تحديد نطاق الخدمة وموقع العمل وساعات التشغيل وقيود الدخول.</li>
    <li>فصل احتياجات Soft FM وHard FM والعمالة والمقاولات واللوجستيات عند الحاجة.</li>
    <li>توضيح عدد العمالة والورديات وتوقعات الإشراف وتاريخ البدء.</li>
    <li>تحديد ما إذا كان الاحتياج شهرياً أو قصير المدى أو لمرة واحدة أو مرتبطاً بمشروع.</li>
</ul>
<h2>روابط PSFM ذات الصلة</h2>
<p>راجع الصفحة الرئيسية لهذا الموضوع عبر <a href="{$topic['primary_link']}">{$topic['title_ar']}</a>، أو استعرض صفحة PSFM ذات الصلة عبر <a href="{$topic['secondary_link']}">هذا المورد الخدمي أو المحلي</a>، أو <a href="/contact">تواصل مع PSFM لطلب عرض سعر</a>.</p>
<h2>الأسئلة الشائعة</h2>
<div data-psfm-faq-question="هل يمكن لـ PSFM مراجعة هذا الاحتياج في السعودية؟" data-psfm-faq-answer="نعم، تراجع PSFM المتطلبات بناءً على المدينة ونوع الموقع ونطاق الخدمة وعدد العمالة والجدول الزمني ونوع العقد."><h3>هل يمكن لـ PSFM مراجعة هذا الاحتياج في السعودية؟</h3><p>نعم، تراجع PSFM المتطلبات بناءً على المدينة ونوع الموقع ونطاق الخدمة وعدد العمالة والجدول الزمني ونوع العقد.</p></div>
<div data-psfm-faq-question="هل يمكن ترتيب الدعم بعقد شهري أو حسب المشروع؟" data-psfm-faq-answer="نعم، يمكن لـ PSFM مراجعة العقود الشهرية والدعم قصير المدى والطلبات لمرة واحدة ومتطلبات المشاريع عندما يكون النطاق مناسباً."><h3>هل يمكن ترتيب الدعم بعقد شهري أو حسب المشروع؟</h3><p>نعم، يمكن لـ PSFM مراجعة العقود الشهرية والدعم قصير المدى والطلبات لمرة واحدة ومتطلبات المشاريع عندما يكون النطاق مناسباً.</p></div>
HTML;
    }
}
