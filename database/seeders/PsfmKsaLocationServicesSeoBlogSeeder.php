<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmKsaLocationServicesSeoBlogSeeder extends Seeder
{
    public function run(): void
    {
        $slug = 'facility-management-manpower-cleaning-services-saudi-arabia-ksa';

        $blog = Blog::firstOrNew(['slug' => $slug]);
        $now = now();

        if (! $blog->exists) {
            $blog->created_at = $now;
        }

        $title = 'Facility Management, Manpower Supply and Cleaning Services Across Saudi Arabia';
        $titleAr = 'خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف في السعودية';

        $blog->fill([
            'image' => $blog->image ?: 'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam-premium-sa.com.jpg',
            'title' => $title,
            'title_ar' => $titleAr,
            'sort_description' => 'A PSFM guide for Saudi businesses comparing facility management, manpower supply, cleaning, maintenance, HVAC, civil works, and city-based service coverage across KSA.',
            'sort_description_ar' => 'دليل من PSFM للشركات في السعودية حول إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة والتكييف والأعمال المدنية وتغطية المدن داخل المملكة.',
            'description' => $this->body(),
            'description_ar' => $this->bodyAr(),
            'categories' => 'Facility Management',
            'status' => 1,
            'meta_title' => Str::limit($title . ' | PSFM KSA', 68, ''),
            'meta_title_ar' => Str::limit($titleAr . ' | PSFM', 68, ''),
            'meta_keywords' => 'facility management Saudi Arabia, manpower supply KSA, cleaning services Saudi Arabia, maintenance company KSA, HVAC maintenance Saudi Arabia, Jeddah facility management, Riyadh manpower supply, Dammam facility services, Khobar building maintenance',
            'meta_keywords_ar' => 'إدارة المرافق في السعودية، توريد القوى العاملة في السعودية، خدمات التنظيف في السعودية، صيانة المباني في السعودية، صيانة التكييف في السعودية، إدارة المرافق جدة، توريد العمالة الرياض',
            'meta_description' => 'PSFM guide to facility management, manpower supply, cleaning, maintenance, HVAC, civil works, and location-based service coverage across Saudi Arabia.',
            'meta_description_ar' => 'دليل PSFM لخدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة والتكييف والأعمال المدنية وتغطية المدن في السعودية.',
            'updated_at' => $now,
        ]);

        $blog->save();
    }

    private function body(): string
    {
        return <<<'HTML'
<p>Saudi businesses need facility support partners that understand site operations, workforce planning, cleaning standards, maintenance priorities, and city-based service coordination. Premium Support Facility Management Ltd (PSFM) supports commercial, industrial, hospitality, retail, warehouse, and project-based clients across Saudi Arabia with practical facility management, manpower supply, cleaning, housekeeping, HVAC, MEP, civil works, plumbing, electrical, and contracting support.</p>

<h2>Why location-based facility support matters in KSA</h2>
<p>Facility requirements in Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, and Yanbu are not always the same. Commercial buildings may need daily cleaning and planned maintenance, while industrial and logistics sites may need manpower mobilization, loading support, technical teams, and stronger site supervision. A clear local service plan helps procurement teams compare scope, response time, manpower level, contract duration, and service accountability.</p>

<h2>Core PSFM services for Saudi companies</h2>
<ul>
    <li><a href="/service/facilities-management">Facility Management</a> for commercial buildings, managed properties, hospitality sites, retail environments, and project locations.</li>
    <li><a href="/service/manpower-supply-services">Manpower Supply</a> for cleaners, helpers, technicians, supervisors, site support, and operational teams.</li>
    <li><a href="/service/specialized-cleaning-services">Cleaning Services</a> and soft services for offices, hotels, warehouses, commercial facilities, and post-project sites.</li>
    <li><a href="/service/maintenance-operation-services">Maintenance and HVAC Support</a> for planned, reactive, and technical building service requirements.</li>
    <li><a href="/service/civil-construction">Civil Works and Contracting Support</a> for repairs, finishing, renovation support, and project-based site assistance.</li>
</ul>

<h2>Priority cities for service coverage</h2>
<p>PSFM supports client requirements across major Saudi business and project locations. Explore service coverage pages for <a href="/locations/facility-management-company-jeddah">Jeddah facility management</a>, <a href="/locations/facility-management-company-riyadh">Riyadh facility management</a>, <a href="/locations/manpower-supply-company-riyadh">Riyadh manpower supply</a>, <a href="/locations/facility-management-company-dammam">Dammam facility support</a>, <a href="/locations/facility-management-company-khobar">Khobar facility services</a>, <a href="/locations/industrial-manpower-supply-jubail">Jubail industrial manpower</a>, <a href="/locations/cleaning-services-makkah">Makkah cleaning services</a>, and <a href="/locations/hvac-maintenance-company-yanbu">Yanbu HVAC maintenance</a>.</p>

<h2>How to prepare a strong service enquiry</h2>
<p>Before requesting a quotation, prepare the city, site location, service category, estimated manpower quantity, preferred start date, shift timing, contract type, site access notes, and any urgent operational concerns. For multi-service requirements, separate the scope into daily operations, technical maintenance, manpower deployment, and project-based work.</p>

<h2>Saudi SEO service guide for procurement teams</h2>
<p>If your business is searching for a facility management company in Saudi Arabia, manpower supply company in KSA, cleaning company in Jeddah, HVAC maintenance provider in Saudi Arabia, or building maintenance company in KSA, the practical selection criteria should include service scope clarity, supervision model, response process, replacement support, communication channels, and suitability for your site environment.</p>

<h2>Request PSFM support</h2>
<p>Review all <a href="/service">PSFM services</a>, browse <a href="/locations">Saudi service locations</a>, or <a href="/contact">contact PSFM</a> to request a quotation for facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, or contracting support across Saudi Arabia.</p>
HTML;
    }

    private function bodyAr(): string
    {
        return <<<'HTML'
<p>تحتاج الشركات في السعودية إلى شريك دعم مرافق يفهم تشغيل المواقع وتخطيط القوى العاملة ومعايير التنظيف وأولويات الصيانة وتنسيق الخدمات حسب المدينة. تقدم شركة Premium Support Facility Management Ltd (PSFM) دعماً عملياً للعملاء التجاريين والصناعيين وقطاع الضيافة والتجزئة والمستودعات والمشاريع في المملكة من خلال إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة والتكييف وMEP والأعمال المدنية والسباكة والكهرباء والدعم التعاقدي.</p>

<h2>أهمية دعم المرافق حسب المدينة في السعودية</h2>
<p>لا تتشابه متطلبات المرافق في جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع دائماً. فقد تحتاج المباني التجارية إلى تنظيف يومي وصيانة مخططة، بينما تحتاج المواقع الصناعية واللوجستية إلى حشد عمالة ودعم تحميل وفِرق فنية وإشراف أقوى في الموقع. يساعد التخطيط المحلي الواضح فرق المشتريات على مقارنة نطاق العمل ووقت الاستجابة ومستوى العمالة ومدة العقد ومسؤولية الخدمة.</p>

<h2>خدمات PSFM الأساسية للشركات في السعودية</h2>
<ul>
    <li><a href="/service/facilities-management">إدارة المرافق</a> للمباني التجارية والعقارات المدارة ومواقع الضيافة والتجزئة والمشاريع.</li>
    <li><a href="/service/manpower-supply-services">توريد القوى العاملة</a> للمنظفين والعمال والفنيين والمشرفين ودعم المواقع والفرق التشغيلية.</li>
    <li><a href="/service/specialized-cleaning-services">خدمات التنظيف</a> والخدمات المساندة للمكاتب والفنادق والمستودعات والمرافق التجارية ومواقع ما بعد المشاريع.</li>
    <li><a href="/service/maintenance-operation-services">الصيانة ودعم التكييف</a> للمتطلبات المخططة والعاجلة والفنية لخدمات المباني.</li>
    <li><a href="/service/civil-construction">الأعمال المدنية والدعم التعاقدي</a> للإصلاحات والتشطيبات ودعم التجديد والمساعدة في مواقع المشاريع.</li>
</ul>

<h2>أهم المدن ضمن تغطية الخدمة</h2>
<p>تدعم PSFM متطلبات العملاء في مواقع الأعمال والمشاريع الرئيسية داخل السعودية. يمكن مراجعة صفحات التغطية المحلية مثل <a href="/locations/facility-management-company-jeddah">إدارة المرافق في جدة</a>، <a href="/locations/facility-management-company-riyadh">إدارة المرافق في الرياض</a>، <a href="/locations/manpower-supply-company-riyadh">توريد القوى العاملة في الرياض</a>، <a href="/locations/facility-management-company-dammam">دعم المرافق في الدمام</a>، <a href="/locations/facility-management-company-khobar">خدمات المرافق في الخبر</a>، <a href="/locations/industrial-manpower-supply-jubail">العمالة الصناعية في الجبيل</a>، <a href="/locations/cleaning-services-makkah">خدمات التنظيف في مكة</a>، و<a href="/locations/hvac-maintenance-company-yanbu">صيانة التكييف في ينبع</a>.</p>

<h2>كيفية تجهيز طلب خدمة قوي</h2>
<p>قبل طلب عرض السعر، جهز المدينة وموقع العمل وفئة الخدمة والعدد المتوقع للعمالة وتاريخ البدء المفضل وتوقيت الورديات ونوع العقد وملاحظات الدخول للموقع وأي مخاوف تشغيلية عاجلة. إذا كان الطلب يشمل أكثر من خدمة، فمن الأفضل تقسيم النطاق إلى تشغيل يومي وصيانة فنية وحشد عمالة وأعمال مرتبطة بالمشروع.</p>

<h2>دليل SEO محلي لفرق المشتريات</h2>
<p>إذا كانت شركتك تبحث عن شركة إدارة مرافق في السعودية أو شركة توريد قوى عاملة في المملكة أو شركة تنظيف في جدة أو مزود صيانة تكييف في السعودية أو شركة صيانة مباني في المملكة، فيجب أن تشمل معايير الاختيار وضوح نطاق الخدمة ونموذج الإشراف وآلية الاستجابة ودعم الاستبدال وقنوات التواصل وملاءمة الخدمة لطبيعة الموقع.</p>

<h2>طلب دعم PSFM</h2>
<p>استعرض جميع <a href="/service">خدمات PSFM</a>، وتصفح <a href="/locations">مناطق الخدمة في السعودية</a>، أو <a href="/contact">تواصل مع PSFM</a> لطلب عرض سعر لإدارة المرافق أو توريد القوى العاملة أو التنظيف أو التدبير أو الصيانة أو التكييف أو الكهرباء أو السباكة أو الأعمال المدنية أو الدعم التعاقدي في المملكة العربية السعودية.</p>
HTML;
    }
}
