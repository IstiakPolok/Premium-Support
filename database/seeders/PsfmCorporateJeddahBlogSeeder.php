<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class PsfmCorporateJeddahBlogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            $blog = Blog::firstOrNew(['slug' => $post['slug']]);

            if (! $blog->exists) {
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
                'slug' => 'jeddah-office-facility-management-scope-checklist',
                'title' => 'Facility Management Scope Checklist for Jeddah Offices',
                'title_ar' => 'قائمة نطاق إدارة المرافق للمكاتب في جدة',
                'summary' => 'A procurement-ready checklist for Jeddah offices reviewing facility management scope, cleaning, manpower, supervision, safety, and response expectations.',
                'summary_ar' => 'قائمة جاهزة للمشتريات للمكاتب في جدة عند مراجعة نطاق إدارة المرافق والتنظيف والقوى العاملة والإشراف والسلامة وتوقعات الاستجابة.',
                'category' => 'Facility Management',
                'image' => 'psfm-worker-blog-jeddah-fm-checklist-20260505.jpg',
                'meta_title' => 'Jeddah Office Facility Management Scope Checklist | PSFM',
                'meta_title_ar' => 'قائمة نطاق إدارة مرافق المكاتب في جدة | PSFM',
                'meta_description' => 'Use this PSFM checklist to prepare Jeddah office facility management scope, manpower, supervision, safety, response, and quotation requirements.',
                'meta_description_ar' => 'استخدم قائمة PSFM لتجهيز نطاق إدارة مرافق المكاتب في جدة والقوى العاملة والإشراف والسلامة والاستجابة ومتطلبات عرض السعر.',
                'keywords' => 'Jeddah office facility management, facility management scope checklist Jeddah, office FM Jeddah, PSFM Jeddah',
                'keywords_ar' => 'إدارة مرافق المكاتب جدة, قائمة نطاق إدارة المرافق جدة, إدارة المكاتب جدة, PSFM جدة',
                'service_url' => '/service/facilities-management',
                'location_url' => '/locations/office-facility-management-services-jeddah',
                'contact_url' => '/contact?service=Office%20Facility%20Management&location=Jeddah',
                'audience' => 'office managers, procurement teams, property teams, and operations leaders in Jeddah',
                'audience_ar' => 'مديري المكاتب وفرق المشتريات وإدارة العقارات وقادة التشغيل في جدة',
                'focus' => 'office facility management scope planning in Jeddah',
                'focus_ar' => 'تخطيط نطاق إدارة مرافق المكاتب في جدة',
            ],
            [
                'slug' => 'jeddah-hotel-cleaning-housekeeping-plan',
                'title' => 'Cleaning and Housekeeping Plan for Jeddah Hotels',
                'title_ar' => 'خطة التنظيف والتدبير الفندقي لفنادق جدة',
                'summary' => 'A practical guide for Jeddah hotels planning cleaning routines, housekeeping manpower, supervision, guest-area standards, and service continuity.',
                'summary_ar' => 'دليل عملي لفنادق جدة عند تخطيط روتين التنظيف وقوى التدبير الفندقي والإشراف ومعايير مناطق الضيوف واستمرارية الخدمة.',
                'category' => 'Cleaning Services',
                'image' => 'psfm-worker-blog-jeddah-hotel-housekeeping-20260505.jpg',
                'meta_title' => 'Jeddah Hotel Cleaning & Housekeeping Plan | PSFM',
                'meta_title_ar' => 'خطة تنظيف وتدبير فنادق جدة | PSFM',
                'meta_description' => 'PSFM explains how Jeddah hotels can plan cleaning, housekeeping manpower, supervision, guest-area standards, and reliable service coverage.',
                'meta_description_ar' => 'توضح PSFM كيف يمكن لفنادق جدة تخطيط التنظيف والتدبير والقوى العاملة والإشراف ومعايير مناطق الضيوف وتغطية الخدمة.',
                'keywords' => 'hotel cleaning Jeddah, housekeeping services Jeddah, hotel facility management Jeddah, hospitality cleaning Jeddah',
                'keywords_ar' => 'تنظيف الفنادق جدة, خدمات التدبير الفندقي جدة, إدارة مرافق الفنادق جدة, تنظيف الضيافة جدة',
                'service_url' => '/service/soft-services-housekeeping',
                'location_url' => '/locations/hotel-facility-management-services-jeddah',
                'contact_url' => '/contact?service=Hotel%20Cleaning%20and%20Housekeeping&location=Jeddah',
                'audience' => 'hotel owners, hospitality operators, executive housekeepers, and procurement teams',
                'audience_ar' => 'ملاك الفنادق ومشغلي الضيافة ومديري التدبير التنفيذي وفرق المشتريات',
                'focus' => 'cleaning and housekeeping planning for hotels in Jeddah',
                'focus_ar' => 'تخطيط التنظيف والتدبير الفندقي لفنادق جدة',
            ],
            [
                'slug' => 'jeddah-commercial-building-hvac-readiness',
                'title' => 'HVAC Maintenance Readiness for Jeddah Commercial Buildings',
                'title_ar' => 'جاهزية صيانة التكييف للمباني التجارية في جدة',
                'summary' => 'A Jeddah-focused HVAC readiness guide covering inspections, response planning, tenant comfort, MEP coordination, and facility continuity.',
                'summary_ar' => 'دليل جاهزية للتكييف في جدة يغطي الفحص وتخطيط الاستجابة وراحة المستأجرين وتنسيق MEP واستمرارية المرافق.',
                'category' => 'HVAC Maintenance',
                'image' => 'psfm-worker-blog-jeddah-summer-hvac-20260505.jpg',
                'meta_title' => 'HVAC Maintenance Readiness in Jeddah | PSFM',
                'meta_title_ar' => 'جاهزية صيانة التكييف في جدة | PSFM',
                'meta_description' => 'Prepare Jeddah commercial buildings for HVAC maintenance with PSFM guidance on inspections, response, comfort, MEP coordination, and continuity.',
                'meta_description_ar' => 'جهز المباني التجارية في جدة لصيانة التكييف مع إرشادات PSFM للفحص والاستجابة والراحة وتنسيق MEP والاستمرارية.',
                'keywords' => 'HVAC maintenance Jeddah, AC maintenance Jeddah commercial buildings, MEP support Jeddah, building maintenance Jeddah',
                'keywords_ar' => 'صيانة التكييف جدة, صيانة المكيفات للمباني التجارية جدة, دعم MEP جدة, صيانة المباني جدة',
                'service_url' => '/service/maintenance-operation-services',
                'location_url' => '/locations/hvac-maintenance-company-jeddah',
                'contact_url' => '/contact?service=HVAC%20Maintenance&location=Jeddah',
                'audience' => 'facility managers, building owners, technical supervisors, and commercial property teams',
                'audience_ar' => 'مديري المرافق وملاك المباني والمشرفين الفنيين وفرق العقارات التجارية',
                'focus' => 'HVAC readiness for active commercial buildings in Jeddah',
                'focus_ar' => 'جاهزية التكييف للمباني التجارية العاملة في جدة',
            ],
            [
                'slug' => 'jeddah-construction-project-manpower-planning',
                'title' => 'Manpower Planning for Jeddah Construction and Project Sites',
                'title_ar' => 'تخطيط القوى العاملة لمواقع البناء والمشاريع في جدة',
                'summary' => 'A practical PSFM guide for Jeddah project teams planning manpower roles, quantities, mobilization timing, site safety, supervision, and daily coordination.',
                'summary_ar' => 'دليل عملي من PSFM لفرق المشاريع في جدة عند تخطيط أدوار القوى العاملة والعدد وتوقيت الحشد وسلامة الموقع والإشراف والتنسيق اليومي.',
                'category' => 'Manpower Supply',
                'image' => 'psfm-worker-blog-jeddah-manpower-planning-20260505.jpg',
                'meta_title' => 'Jeddah Project Site Manpower Planning | PSFM',
                'meta_title_ar' => 'تخطيط عمالة مواقع المشاريع في جدة | PSFM',
                'meta_description' => 'PSFM explains manpower planning for Jeddah construction and project sites, including roles, quantities, mobilization, supervision, and safety.',
                'meta_description_ar' => 'توضح PSFM تخطيط القوى العاملة لمواقع البناء والمشاريع في جدة، بما يشمل الأدوار والعدد والحشد والإشراف والسلامة.',
                'keywords' => 'manpower planning Jeddah, construction manpower Jeddah, project manpower supply Jeddah, site workforce Jeddah',
                'keywords_ar' => 'تخطيط القوى العاملة جدة, عمالة البناء جدة, توريد عمالة المشاريع جدة, عمالة المواقع جدة',
                'service_url' => '/service/manpower-supply-services',
                'location_url' => '/locations/construction-site-facility-management-services-jeddah',
                'contact_url' => '/contact?service=Project%20Manpower%20Supply&location=Jeddah',
                'audience' => 'contractors, project managers, site supervisors, and procurement teams',
                'audience_ar' => 'المقاولين ومديري المشاريع ومشرفي المواقع وفرق المشتريات',
                'focus' => 'manpower planning for construction and project sites in Jeddah',
                'focus_ar' => 'تخطيط القوى العاملة لمواقع البناء والمشاريع في جدة',
            ],
            [
                'slug' => 'jeddah-facility-building-maintenance-risk-review',
                'title' => 'Jeddah Facility Building Maintenance Risk Review',
                'title_ar' => 'مراجعة مخاطر صيانة المباني لمنشآت جدة',
                'summary' => 'A corporate checklist for Jeddah facilities reviewing building maintenance risks, plumbing, electrical, HVAC, civil works, safety, and response priorities.',
                'summary_ar' => 'قائمة مؤسسية لمنشآت جدة لمراجعة مخاطر صيانة المباني والسباكة والكهرباء والتكييف والأعمال المدنية والسلامة وأولويات الاستجابة.',
                'category' => 'Building Maintenance',
                'image' => 'psfm-worker-blog-jeddah-maintenance-response-20260505.jpg',
                'meta_title' => 'Jeddah Building Maintenance Risk Checklist | PSFM',
                'meta_title_ar' => 'مراجعة مخاطر صيانة منشآت جدة | PSFM',
                'meta_description' => 'Review Jeddah building maintenance risks with PSFM guidance on HVAC, plumbing, electrical, civil works, safety, and response planning.',
                'meta_description_ar' => 'راجع مخاطر صيانة المباني في جدة مع إرشادات PSFM حول التكييف والسباكة والكهرباء والأعمال المدنية والسلامة وتخطيط الاستجابة.',
                'keywords' => 'building maintenance Jeddah, facility maintenance checklist Jeddah, electrical plumbing maintenance Jeddah, maintenance risk review Jeddah',
                'keywords_ar' => 'صيانة المباني جدة, قائمة صيانة المرافق جدة, صيانة الكهرباء والسباكة جدة, مراجعة مخاطر الصيانة جدة',
                'service_url' => '/service/maintenance-operation-services',
                'location_url' => '/locations/building-maintenance-services-jeddah',
                'contact_url' => '/contact?service=Building%20Maintenance&location=Jeddah',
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
<p>PSFM is headquartered in Jeddah, which makes the city a priority hub for facility management, manpower supply, cleaning, housekeeping, HVAC, MEP, civil works, and building maintenance enquiries. This guide helps {$post['audience']} prepare a clearer scope before requesting support.</p>
<h2>Procurement and Operations Checklist</h2>
<p>Before requesting a quote, confirm the site location, facility type, operating hours, required service scope, manpower or technician quantity, start date, contract duration, access rules, safety requirements, and reporting expectations.</p>
<h2>Why This Matters for Jeddah Facilities</h2>
<p>For {$post['focus']}, clear planning improves response speed, manpower readiness, supervision quality, SLA expectations, and daily continuity. Jeddah clients often need coordination across offices, hotels, compounds, warehouses, retail facilities, commercial buildings, construction projects, and industrial sites.</p>
<h2>PSFM Corporate Support Approach</h2>
<p>PSFM reviews each enquiry through scope review, site understanding, manpower planning, supervision needs, quality control, and safety-focused operations. This helps procurement and operations teams compare service options professionally.</p>
<h2>FAQ</h2>
<h3>Can PSFM support Jeddah enquiries directly?</h3>
<p>Yes. PSFM's head office is in Jeddah, and the team reviews qualified local enquiries based on scope, manpower needs, schedule, and operational priority.</p>
<h3>What should be shared for a better quotation?</h3>
<p>Share the service type, exact location, facility type, required schedule, manpower quantity if applicable, expected start date, contract model, and any safety or access requirements.</p>
<h3>Can PSFM combine multiple services?</h3>
<p>Yes. PSFM can review combined requirements covering facility management, manpower supply, cleaning, housekeeping, HVAC, electrical, plumbing, civil works, and building maintenance where the scope requires integrated support.</p>
<p><a href="{$post['location_url']}">Review the related Jeddah service page</a>, compare the main <a href="{$post['service_url']}">PSFM service page</a>, or <a href="{$post['contact_url']}">contact PSFM</a> to request a quotation.</p>
HTML;
    }

    private function bodyAr(array $post): string
    {
        return <<<HTML
<div dir="rtl">
<p>يقع المقر الرئيسي لشركة PSFM في جدة، لذلك تعد جدة مركزاً رئيسياً لطلبات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والتكييف وMEP والأعمال المدنية وصيانة المباني. يساعد هذا الدليل {$post['audience_ar']} على تجهيز نطاق واضح قبل طلب الدعم.</p>
<h2>قائمة مراجعة للمشتريات والتشغيل</h2>
<p>قبل طلب عرض السعر، يرجى تحديد موقع المنشأة، نوع الموقع، ساعات التشغيل، نطاق الخدمة، عدد العمالة أو الفنيين عند الحاجة، تاريخ البدء، مدة العقد، متطلبات الدخول، السلامة، وتوقعات التقارير.</p>
<h2>لماذا هذا مهم لمنشآت جدة؟</h2>
<p>في {$post['focus_ar']}، يساعد التخطيط الواضح على تحسين سرعة الاستجابة، جاهزية القوى العاملة، جودة الإشراف، توقعات مستوى الخدمة، واستمرارية التشغيل اليومي. يحتاج عملاء جدة غالباً إلى تنسيق يخدم المكاتب والفنادق والمجمعات والمستودعات ومرافق التجزئة والمباني التجارية ومواقع البناء والمواقع الصناعية.</p>
<h2>نهج PSFM المؤسسي</h2>
<p>تراجع PSFM كل طلب من خلال فهم نطاق العمل، طبيعة الموقع، تخطيط القوى العاملة، احتياج الإشراف، ضبط الجودة، ومتطلبات السلامة. يساعد ذلك فرق المشتريات والتشغيل على مقارنة خيارات الخدمة بطريقة مهنية.</p>
<h2>أسئلة شائعة</h2>
<h3>هل تدعم PSFM طلبات جدة بشكل مباشر؟</h3>
<p>نعم. يقع مقر PSFM الرئيسي في جدة، وتتم مراجعة الطلبات المحلية المؤهلة حسب النطاق واحتياج القوى العاملة والجدول الزمني وأولوية التشغيل.</p>
<h3>ما المعلومات المطلوبة لتحسين عرض السعر؟</h3>
<p>يرجى مشاركة نوع الخدمة، الموقع الدقيق، نوع المنشأة، الجدول المطلوب، عدد العمالة عند الحاجة، تاريخ البدء المتوقع، نموذج العقد، وأي متطلبات للسلامة أو الدخول.</p>
<h3>هل يمكن لـ PSFM دمج أكثر من خدمة؟</h3>
<p>نعم. يمكن لـ PSFM مراجعة المتطلبات التي تجمع بين إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والتكييف والكهرباء والسباكة والأعمال المدنية وصيانة المباني عندما يتطلب النطاق دعماً متكاملاً.</p>
<p><a href="{$post['location_url']}?lang=ar">استعرض صفحة الخدمة ذات الصلة في جدة</a>، وقارنها مع <a href="{$post['service_url']}?lang=ar">صفحة خدمة PSFM الرئيسية</a>، أو <a href="{$post['contact_url']}&lang=ar">تواصل مع PSFM</a> لطلب عرض سعر.</p>
</div>
HTML;
    }
}
