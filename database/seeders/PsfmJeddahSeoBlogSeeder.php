<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class PsfmJeddahSeoBlogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            $blog = Blog::firstOrNew(['slug' => $post['slug']]);

            if (!$blog->exists) {
                $blog->created_at = now();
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
                'meta_title' => $post['meta_title'],
                'meta_title_ar' => $post['meta_title_ar'],
                'meta_keywords' => $post['keywords'],
                'meta_keywords_ar' => $post['keywords_ar'],
                'meta_description' => $post['meta_description'],
                'meta_description_ar' => $post['meta_description_ar'],
                'updated_at' => now(),
            ]);

            $blog->save();
        }
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'jeddah-facility-management-offices-hotels-checklist',
                'title' => 'Facility Management Checklist for Jeddah Offices and Hotels',
                'title_ar' => 'قائمة فحص إدارة المرافق للمكاتب والفنادق في جدة',
                'summary' => 'A practical PSFM checklist for Jeddah offices and hotels planning facility management, cleaning, manpower, maintenance, supervision, and fast local support.',
                'summary_ar' => 'قائمة عملية من PSFM للمكاتب والفنادق في جدة عند تخطيط إدارة المرافق والتنظيف والقوى العاملة والصيانة والإشراف والدعم المحلي السريع.',
                'category' => 'Facility Management',
                'image' => 'facility-management-services-in-jeddah-premium-sa.com.jpg',
                'meta_title' => 'Facility Management Checklist for Jeddah Offices & Hotels | PSFM',
                'meta_title_ar' => 'قائمة فحص إدارة المرافق في جدة للمكاتب والفنادق | PSFM',
                'meta_description' => 'PSFM explains how Jeddah offices and hotels can plan facility management, cleaning, manpower, maintenance, supervision, and service readiness.',
                'meta_description_ar' => 'توضح PSFM كيفية تخطيط إدارة المرافق للمكاتب والفنادق في جدة مع التنظيف والعمالة والصيانة والإشراف وجاهزية الخدمة.',
                'keywords' => 'facility management checklist Jeddah, facility management company in Jeddah, hotel facility management Jeddah, office facility management Jeddah',
                'keywords_ar' => 'قائمة إدارة المرافق جدة, شركة إدارة مرافق في جدة, إدارة مرافق الفنادق جدة, إدارة مرافق المكاتب جدة',
                'service_url' => '/service/facilities-management',
                'location_url' => '/locations/facility-management-company-jeddah',
                'audience' => 'office managers, hotel operators, procurement teams, and property owners in Jeddah',
                'audience_ar' => 'مديري المكاتب ومشغلي الفنادق وفرق المشتريات وملاك العقارات في جدة',
                'focus' => 'facility management planning for Jeddah offices and hotels',
                'focus_ar' => 'تخطيط إدارة المرافق للمكاتب والفنادق في جدة',
            ],
            [
                'slug' => 'jeddah-commercial-cleaning-schedules-offices-retail',
                'title' => 'Commercial Cleaning Schedules for Jeddah Offices and Retail Facilities',
                'title_ar' => 'جداول التنظيف التجاري للمكاتب ومرافق التجزئة في جدة',
                'summary' => 'A Jeddah-focused cleaning guide for offices, retail facilities, showrooms, and commercial buildings that need reliable teams and quality supervision.',
                'summary_ar' => 'دليل تنظيف يركز على جدة للمكاتب ومرافق التجزئة والمعارض والمباني التجارية التي تحتاج إلى فرق موثوقة وإشراف عالي الجودة.',
                'category' => 'Cleaning Services',
                'image' => 'best-cleaning-services-in-saudi-arabia-premium-sa.com.jpg',
                'meta_title' => 'Commercial Cleaning Schedules in Jeddah | PSFM',
                'meta_title_ar' => 'جداول التنظيف التجاري في جدة | PSFM',
                'meta_description' => 'Plan commercial cleaning schedules in Jeddah for offices, retail spaces, and buildings with PSFM supervision, reliable teams, and clear routines.',
                'meta_description_ar' => 'خطط جداول التنظيف التجاري في جدة للمكاتب ومواقع التجزئة والمباني مع إشراف PSFM وفرق موثوقة وروتين واضح.',
                'keywords' => 'commercial cleaning services Jeddah, office cleaning Jeddah, retail cleaning Jeddah, cleaning company in Jeddah',
                'keywords_ar' => 'خدمات التنظيف التجاري جدة, تنظيف المكاتب جدة, تنظيف مرافق التجزئة جدة, شركة تنظيف في جدة',
                'service_url' => '/service/specialized-cleaning-services',
                'location_url' => '/locations/commercial-cleaning-services-jeddah',
                'audience' => 'office administrators, retail managers, mall operators, and commercial property teams',
                'audience_ar' => 'إداريي المكاتب ومديري التجزئة ومشغلي المراكز التجارية وفرق العقارات التجارية',
                'focus' => 'commercial cleaning schedules for high-use business spaces in Jeddah',
                'focus_ar' => 'جداول التنظيف التجاري للمساحات العملية كثيرة الاستخدام في جدة',
            ],
            [
                'slug' => 'jeddah-hvac-maintenance-planning-commercial-buildings',
                'title' => 'HVAC Maintenance Planning for Jeddah Commercial Buildings',
                'title_ar' => 'تخطيط صيانة التكييف للمباني التجارية في جدة',
                'summary' => 'How Jeddah commercial buildings can plan HVAC maintenance, response routines, inspection timing, and coordination with broader facility support.',
                'summary_ar' => 'كيف يمكن للمباني التجارية في جدة تخطيط صيانة التكييف وروتين الاستجابة ومواعيد الفحص والتنسيق مع دعم المرافق الأوسع.',
                'category' => 'HVAC Maintenance',
                'image' => 'technical-maintenance-services-in-saudi-arabia-premium-sa.com.jpg',
                'meta_title' => 'HVAC Maintenance Planning in Jeddah | PSFM',
                'meta_title_ar' => 'تخطيط صيانة التكييف في جدة | PSFM',
                'meta_description' => 'PSFM explains HVAC maintenance planning for Jeddah commercial buildings, including inspections, response routines, and facility coordination.',
                'meta_description_ar' => 'توضح PSFM تخطيط صيانة التكييف للمباني التجارية في جدة، بما يشمل الفحص وروتين الاستجابة وتنسيق المرافق.',
                'keywords' => 'HVAC maintenance Jeddah, AC maintenance Jeddah, commercial building maintenance Jeddah, MEP support Jeddah',
                'keywords_ar' => 'صيانة التكييف جدة, صيانة HVAC جدة, صيانة المباني التجارية جدة, دعم MEP جدة',
                'service_url' => '/service/maintenance-operation-services',
                'location_url' => '/locations/hvac-maintenance-company-jeddah',
                'audience' => 'facility managers, technical supervisors, building owners, and commercial operators',
                'audience_ar' => 'مديري المرافق والمشرفين الفنيين وملاك المباني ومشغلي المنشآت التجارية',
                'focus' => 'HVAC maintenance planning for active commercial buildings in Jeddah',
                'focus_ar' => 'تخطيط صيانة التكييف للمباني التجارية العاملة في جدة',
            ],
            [
                'slug' => 'jeddah-manpower-mobilization-project-sites',
                'title' => 'Manpower Mobilization for Jeddah Project Sites',
                'title_ar' => 'حشد القوى العاملة لمواقع المشاريع في جدة',
                'summary' => 'A practical guide for Jeddah project teams preparing manpower requests, role lists, mobilization timing, supervision, safety, and daily site coordination.',
                'summary_ar' => 'دليل عملي لفرق المشاريع في جدة عند تجهيز طلبات القوى العاملة وقوائم الأدوار وتوقيت الحشد والإشراف والسلامة والتنسيق اليومي.',
                'category' => 'Manpower Supply',
                'image' => 'best-manpower-supply-services-in-saudi-arabia-premium-sa.com.jpg',
                'meta_title' => 'Manpower Mobilization for Jeddah Project Sites | PSFM',
                'meta_title_ar' => 'حشد القوى العاملة لمواقع المشاريع في جدة | PSFM',
                'meta_description' => 'PSFM guides Jeddah project teams on manpower mobilization, role planning, supervision, safety readiness, and site coordination.',
                'meta_description_ar' => 'تقدم PSFM إرشادات لفرق المشاريع في جدة حول حشد القوى العاملة وتخطيط الأدوار والإشراف وجاهزية السلامة وتنسيق الموقع.',
                'keywords' => 'manpower supply Jeddah, manpower mobilization Jeddah, project manpower Jeddah, site support manpower Jeddah',
                'keywords_ar' => 'توريد قوى عاملة جدة, حشد العمالة جدة, عمالة مشاريع جدة, دعم مواقع المشاريع جدة',
                'service_url' => '/service/manpower-supply-services',
                'location_url' => '/locations/manpower-supply-company-jeddah',
                'audience' => 'project managers, contractors, procurement teams, and site supervisors',
                'audience_ar' => 'مديري المشاريع والمقاولين وفرق المشتريات ومشرفي المواقع',
                'focus' => 'manpower mobilization for Jeddah project and facility sites',
                'focus_ar' => 'حشد القوى العاملة لمواقع المشاريع والمرافق في جدة',
            ],
            [
                'slug' => 'jeddah-building-maintenance-risk-checklist',
                'title' => 'Building Maintenance Risk Checklist for Jeddah Facilities',
                'title_ar' => 'قائمة مخاطر صيانة المباني لمنشآت جدة',
                'summary' => 'A PSFM checklist for Jeddah facilities to review building maintenance risks, plumbing, electrical, HVAC, civil works, safety, and response planning.',
                'summary_ar' => 'قائمة من PSFM لمنشآت جدة لمراجعة مخاطر صيانة المباني والسباكة والكهرباء والتكييف والأعمال المدنية والسلامة وخطة الاستجابة.',
                'category' => 'Building Maintenance',
                'image' => 'best-maintenance-operation-services-in-saudi-arabia-premium-sa.com.jpg',
                'meta_title' => 'Building Maintenance Risk Checklist in Jeddah | PSFM',
                'meta_title_ar' => 'قائمة مخاطر صيانة المباني في جدة | PSFM',
                'meta_description' => 'Use this PSFM checklist to review building maintenance risks in Jeddah facilities, including HVAC, plumbing, electrical, civil works, and safety.',
                'meta_description_ar' => 'استخدم قائمة PSFM لمراجعة مخاطر صيانة المباني في منشآت جدة، بما يشمل التكييف والسباكة والكهرباء والأعمال المدنية والسلامة.',
                'keywords' => 'building maintenance Jeddah, maintenance services Jeddah, electrical plumbing maintenance Jeddah, facility maintenance Jeddah',
                'keywords_ar' => 'صيانة المباني جدة, خدمات الصيانة جدة, صيانة الكهرباء والسباكة جدة, صيانة المرافق جدة',
                'service_url' => '/service/maintenance-operation-services',
                'location_url' => '/locations/building-maintenance-services-jeddah',
                'audience' => 'facility managers, property owners, operations teams, and maintenance supervisors',
                'audience_ar' => 'مديري المرافق وملاك العقارات وفرق التشغيل ومشرفي الصيانة',
                'focus' => 'building maintenance risk review for Jeddah facilities',
                'focus_ar' => 'مراجعة مخاطر صيانة المباني لمنشآت جدة',
            ],
        ];
    }

    private function body(array $post): string
    {
        return <<<HTML
<p>Jeddah is PSFM's head office city and a priority service hub for facility management, manpower supply, cleaning, maintenance, and contracting support. {$post['title']} helps {$post['audience']} prepare clearer service requirements before requesting a quote.</p>
<h2>What to Review Before Requesting Support</h2>
<p>Start with the site location, operating hours, service scope, manpower quantity if required, access rules, safety expectations, current pain points, and the preferred response timeline. This helps PSFM review the requirement professionally and recommend a practical service approach.</p>
<h2>Why Local Jeddah Planning Matters</h2>
<p>For {$post['focus']}, local coordination improves response speed, supervision quality, handover clarity, and continuity of daily operations. PSFM supports offices, hotels, compounds, warehouses, retail facilities, commercial buildings, hospitality sites, and project environments in Jeddah.</p>
<h2>PSFM Service Approach</h2>
<p>PSFM focuses on reliable manpower, quality supervision, safety compliance, clear reporting, and long-term facility support. Each enquiry is reviewed against the client's site conditions, operational urgency, and service expectations.</p>
<h2>Frequently Asked Questions</h2>
<h3>Can PSFM support Jeddah clients quickly?</h3>
<p>Yes. PSFM is headquartered in Jeddah and reviews local client requirements based on scope, manpower availability, schedule, and operational readiness.</p>
<h3>What information should be shared for a quotation?</h3>
<p>Share the service type, site location, required schedule, manpower quantity, start date, contract model, and any safety or access requirements.</p>
<h3>Does PSFM support multi-service requirements?</h3>
<p>Yes. PSFM can review combined requirements covering facility management, cleaning, manpower supply, HVAC, electrical, plumbing, civil works, and building maintenance.</p>
<p><a href="{$post['location_url']}">Explore the related Jeddah service page</a> or <a href="/contact">contact PSFM</a> to request a quotation for your facility or project requirement.</p>
HTML;
    }

    private function bodyAr(array $post): string
    {
        return <<<HTML
<div dir="rtl">
<p>جدة هي مدينة المقر الرئيسي لشركة PSFM ومحور رئيسي لخدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة ودعم المقاولات. يساعد موضوع {$post['title_ar']} {$post['audience_ar']} على تجهيز متطلبات الخدمة بوضوح قبل طلب عرض السعر.</p>
<h2>ما الذي يجب مراجعته قبل طلب الدعم؟</h2>
<p>ابدأ بتحديد موقع المنشأة، ساعات التشغيل، نطاق الخدمة، عدد العمالة عند الحاجة، متطلبات الدخول، توقعات السلامة، نقاط التحدي الحالية، والجدول الزمني المطلوب للاستجابة. يساعد ذلك فريق PSFM على مراجعة الطلب بطريقة مهنية وتقديم تصور عملي للخدمة.</p>
<h2>أهمية التخطيط المحلي في جدة</h2>
<p>في {$post['focus_ar']}، يساهم التنسيق المحلي في تحسين سرعة الاستجابة وجودة الإشراف ووضوح التسليم واستمرارية التشغيل اليومي. تدعم PSFM المكاتب والفنادق والمجمعات والمستودعات ومرافق التجزئة والمباني التجارية ومواقع الضيافة والمشاريع في جدة.</p>
<h2>نهج PSFM في تقديم الخدمة</h2>
<p>تركز PSFM على القوى العاملة الموثوقة، والإشراف عالي الجودة، والالتزام بالسلامة، والتقارير الواضحة، والدعم طويل المدى للمرافق. تتم مراجعة كل طلب وفق ظروف الموقع وأولوية التشغيل وتوقعات العميل.</p>
<h2>أسئلة شائعة</h2>
<h3>هل يمكن لـ PSFM دعم عملاء جدة بسرعة؟</h3>
<p>نعم. يقع المقر الرئيسي لشركة PSFM في جدة، وتتم مراجعة متطلبات العملاء المحليين حسب نطاق الخدمة وتوفر العمالة والجدول الزمني وجاهزية التشغيل.</p>
<h3>ما المعلومات المطلوبة لطلب عرض سعر؟</h3>
<p>يرجى مشاركة نوع الخدمة، موقع المنشأة، الجدول المطلوب، عدد العمالة، تاريخ البدء، نوع العقد، وأي متطلبات خاصة بالسلامة أو الدخول للموقع.</p>
<h3>هل تدعم PSFM المتطلبات متعددة الخدمات؟</h3>
<p>نعم. يمكن لـ PSFM مراجعة المتطلبات التي تجمع بين إدارة المرافق والتنظيف وتوريد القوى العاملة والتكييف والكهرباء والسباكة والأعمال المدنية وصيانة المباني.</p>
<p><a href="{$post['location_url']}?lang=ar">استعرض صفحة الخدمة ذات الصلة في جدة</a> أو <a href="/contact?lang=ar">تواصل مع PSFM</a> لطلب عرض سعر لمنشأتك أو مشروعك.</p>
</div>
HTML;
    }
}
