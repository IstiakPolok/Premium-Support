<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class PsfmGrowthSeoRetailFacilityBlogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ($this->posts() as $post) {
            $blog = Blog::firstOrNew(['slug' => $post['slug']]);

            if ($blog->exists && $blog->title !== $post['title']) {
                throw new RuntimeException("SEO blog slug collision detected for {$post['slug']}.");
            }

            if (! $blog->exists) {
                $blog->created_at = $now;
            }

            $blog->fill([
                'image' => $post['image'],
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
            $this->post(
                'retail-store-cleaning-services-saudi-arabia',
                'Retail Store Cleaning Services in Saudi Arabia',
                'خدمات تنظيف المتاجر في السعودية',
                'Retail store cleaning guide for Saudi operators covering sales floors, fitting rooms, counters, display areas, washrooms, supervision, and quotation planning.',
                'دليل تنظيف المتاجر لمشغلي التجزئة في السعودية، يشمل أرضيات البيع وغرف القياس والكاونترات ومناطق العرض ودورات المياه والإشراف وتجهيز عرض السعر.',
                'Retail Cleaning',
                'psfm-retail-showroom-cleaning-saudi-arabia.jpg',
                'retail store cleaning services in Saudi Arabia, retail cleaning company KSA, showroom cleaning Saudi Arabia, PSFM cleaning',
                'خدمات تنظيف المتاجر في السعودية، شركة تنظيف متاجر في المملكة، تنظيف صالات العرض السعودية، PSFM',
                'Retail Cleaning Services in Saudi Arabia | PSFM',
                'خدمات تنظيف المتاجر في السعودية | PSFM',
                'PSFM explains retail store cleaning services in Saudi Arabia, including cleaning scope, staff planning, supervision, hygiene routines, and quotation steps.',
                'توضح PSFM خدمات تنظيف المتاجر في السعودية، بما يشمل نطاق التنظيف وتخطيط العمالة والإشراف وروتين النظافة وخطوات عرض السعر.',
                'commercial retail stores and showroom operators',
                'مشغلي المتاجر وصالات العرض التجارية',
                'Saudi Arabia',
                'السعودية',
                'retail cleaning routines for active sales floors, display areas, counters, stock rooms, fitting rooms, and customer-facing spaces',
                'روتين تنظيف المتاجر لأرضيات البيع ومناطق العرض والكاونترات والمخازن وغرف القياس والمساحات التي يراها العملاء',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'mall-cleaning-showroom-hygiene-checklist-saudi-arabia',
                'Mall Cleaning and Showroom Hygiene Checklist in Saudi Arabia',
                'قائمة تنظيف المولات وصالات العرض في السعودية',
                'A practical checklist for mall, showroom, and retail facility teams planning cleaning routines, manpower, public-area hygiene, and supervisor checks.',
                'قائمة عملية لفرق المولات وصالات العرض والمرافق التجارية عند تخطيط روتين التنظيف والعمالة ونظافة المناطق العامة وفحوصات المشرفين.',
                'Mall Cleaning',
                'psfm-mall-showroom-hygiene-checklist.jpg',
                'mall cleaning Saudi Arabia, showroom hygiene checklist, retail facility cleaning KSA, PSFM',
                'تنظيف المولات في السعودية، قائمة نظافة صالات العرض، تنظيف مرافق التجزئة في المملكة، PSFM',
                'Mall Cleaning and Showroom Hygiene Checklist | PSFM',
                'قائمة تنظيف المولات وصالات العرض | PSFM',
                'Use this PSFM checklist to plan mall and showroom cleaning in Saudi Arabia with hygiene routines, manpower planning, and supervision controls.',
                'استخدم قائمة PSFM لتخطيط تنظيف المولات وصالات العرض في السعودية مع روتين النظافة وتخطيط العمالة وضوابط الإشراف.',
                'mall operators and showroom facility teams',
                'مشغلي المولات وفرق مرافق صالات العرض',
                'Saudi Arabia',
                'السعودية',
                'structured cleaning checklists for high-traffic retail, showroom, and mall environments',
                'قوائم تنظيف منظمة لبيئات التجزئة وصالات العرض والمولات ذات الحركة العالية',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'commercial-deep-cleaning-retail-facilities-saudi-arabia',
                'Commercial Deep Cleaning for Retail Facilities in Saudi Arabia',
                'التنظيف العميق للمرافق التجارية في السعودية',
                'A buyer guide to periodic deep cleaning for retail facilities, including glass, counters, display walls, floors, storage areas, and customer zones.',
                'دليل للمشترين حول التنظيف العميق الدوري للمرافق التجارية، ويشمل الزجاج والكاونترات وجدران العرض والأرضيات ومناطق التخزين ومناطق العملاء.',
                'Deep Cleaning',
                'psfm-commercial-retail-deep-cleaning.jpg',
                'commercial deep cleaning Saudi Arabia, retail facility deep cleaning, showroom deep cleaning KSA, PSFM',
                'تنظيف عميق تجاري في السعودية، تنظيف عميق للمرافق التجارية، تنظيف صالات العرض في المملكة، PSFM',
                'Commercial Deep Cleaning for Retail Facilities | PSFM',
                'التنظيف العميق للمرافق التجارية | PSFM',
                'Plan commercial deep cleaning for Saudi retail facilities with PSFM guidance on scope, timing, manpower, supervision, and quotation readiness.',
                'خطط للتنظيف العميق للمرافق التجارية في السعودية مع إرشادات PSFM حول النطاق والتوقيت والعمالة والإشراف وجاهزية عرض السعر.',
                'retail facility managers and operations teams',
                'مديري مرافق التجزئة وفرق التشغيل',
                'Saudi Arabia',
                'السعودية',
                'periodic deep cleaning for retail facilities that need stronger hygiene recovery, presentation improvement, and operating continuity',
                'التنظيف العميق الدوري للمرافق التجارية التي تحتاج إلى استعادة النظافة وتحسين المظهر واستمرارية التشغيل',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'office-cleaning-standards-saudi-businesses',
                'Office Cleaning Standards for Saudi Businesses',
                'معايير تنظيف المكاتب للشركات في السعودية',
                'PSFM outlines office cleaning standards for reception areas, workstations, meeting rooms, washrooms, pantry areas, waste handling, and daily supervision.',
                'توضح PSFM معايير تنظيف المكاتب لمناطق الاستقبال ومكاتب العمل وغرف الاجتماعات ودورات المياه ومناطق البانتري والتخلص من النفايات والإشراف اليومي.',
                'Office Cleaning',
                'psfm-office-cleaning-standards-saudi-businesses.jpg',
                'office cleaning standards Saudi Arabia, office cleaning company KSA, commercial cleaning offices Saudi Arabia, PSFM',
                'معايير تنظيف المكاتب في السعودية، شركة تنظيف مكاتب في المملكة، تنظيف تجاري للمكاتب السعودية، PSFM',
                'Office Cleaning Standards for Saudi Businesses | PSFM',
                'معايير تنظيف المكاتب للشركات في السعودية | PSFM',
                'Learn practical office cleaning standards for Saudi businesses, including daily routines, manpower planning, hygiene checks, and quotation preparation.',
                'تعرف على معايير عملية لتنظيف المكاتب في السعودية، تشمل الروتين اليومي وتخطيط العمالة وفحوصات النظافة وتجهيز عرض السعر.',
                'office managers and corporate operations teams',
                'مديري المكاتب وفرق العمليات المؤسسية',
                'Saudi Arabia',
                'السعودية',
                'office cleaning standards for reception areas, workstations, meeting rooms, pantry spaces, washrooms, and daily workplace hygiene',
                'معايير تنظيف المكاتب للاستقبال ومكاتب العمل وغرف الاجتماعات والبانتري ودورات المياه ونظافة بيئة العمل اليومية',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'daily-cleaning-vs-periodic-deep-cleaning-commercial-sites',
                'Daily Cleaning vs Periodic Deep Cleaning for Commercial Sites',
                'التنظيف اليومي مقابل التنظيف العميق الدوري للمواقع التجارية',
                'Understand the difference between daily cleaning and periodic deep cleaning for offices, retail stores, hospitality lounges, and managed facilities.',
                'افهم الفرق بين التنظيف اليومي والتنظيف العميق الدوري للمكاتب والمتاجر وصالات الضيافة والمرافق المدارة.',
                'Cleaning Planning',
                'psfm-daily-cleaning-vs-deep-cleaning.jpg',
                'daily cleaning vs deep cleaning, commercial cleaning Saudi Arabia, facility cleaning schedule KSA, PSFM',
                'التنظيف اليومي مقابل التنظيف العميق، تنظيف تجاري في السعودية، جدول تنظيف المرافق في المملكة، PSFM',
                'Daily Cleaning vs Deep Cleaning for Commercial Sites | PSFM',
                'التنظيف اليومي والتنظيف العميق للمواقع التجارية | PSFM',
                'PSFM explains how Saudi businesses can combine daily cleaning and periodic deep cleaning for better facility hygiene and presentation.',
                'توضح PSFM كيف تجمع الشركات السعودية بين التنظيف اليومي والتنظيف العميق الدوري لتحسين النظافة والمظهر.',
                'facility managers and procurement teams',
                'مديري المرافق وفرق المشتريات',
                'Saudi Arabia',
                'السعودية',
                'cleaning schedule planning that separates daily appearance routines from periodic deep cleaning tasks',
                'تخطيط جدول التنظيف الذي يفصل بين روتين المظهر اليومي ومهام التنظيف العميق الدوري',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'housekeeping-services-showrooms-hospitality-lounges',
                'Housekeeping Services for Showrooms and Hospitality Lounges',
                'خدمات التدبير لصالات العرض والاستقبال والضيافة',
                'A practical guide for showroom and lounge operators planning housekeeping, soft service routines, guest-facing presentation, and staff supervision.',
                'دليل عملي لمشغلي صالات العرض والضيافة عند تخطيط التدبير وروتين الخدمات المساندة والمظهر أمام العملاء وإشراف الفرق.',
                'Housekeeping',
                'psfm-showroom-hospitality-lounge-housekeeping.jpg',
                'housekeeping services showrooms Saudi Arabia, hospitality lounge cleaning, soft services KSA, PSFM',
                'خدمات التدبير لصالات العرض في السعودية، تنظيف صالات الضيافة، الخدمات المساندة في المملكة، PSFM',
                'Housekeeping for Showrooms and Hospitality Lounges | PSFM',
                'التدبير لصالات العرض والضيافة | PSFM',
                'Plan housekeeping services for showrooms and hospitality lounges with PSFM guidance on cleaning routines, presentation, manpower, and supervision.',
                'خطط خدمات التدبير لصالات العرض والضيافة مع إرشادات PSFM حول روتين التنظيف والمظهر والعمالة والإشراف.',
                'showroom managers and hospitality lounge operators',
                'مديري صالات العرض ومشغلي صالات الضيافة',
                'Saudi Arabia',
                'السعودية',
                'housekeeping and soft service routines for reception lounges, customer waiting areas, display rooms, and guest-facing spaces',
                'روتين التدبير والخدمات المساندة لصالات الاستقبال ومناطق انتظار العملاء وصالات العرض والمساحات التي يراها الضيوف',
                '/service/soft-services-housekeeping',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'facility-management-retail-malls-riyadh-jeddah-guide',
                'Facility Management for Retail Malls in Riyadh and Jeddah',
                'إدارة المرافق للمولات في الرياض وجدة',
                'A Saudi retail FM guide covering cleaning, housekeeping, manpower, maintenance coordination, public areas, and service supervision for mall environments.',
                'دليل سعودي لإدارة مرافق التجزئة، يشمل التنظيف والتدبير والعمالة وتنسيق الصيانة والمناطق العامة والإشراف على الخدمات في بيئات المولات.',
                'Facility Management',
                'psfm-retail-mall-facility-management-riyadh-jeddah.jpg',
                'facility management retail malls Riyadh Jeddah, mall facility management Saudi Arabia, PSFM facility services',
                'إدارة مرافق المولات في الرياض وجدة، إدارة مرافق التجزئة في السعودية، خدمات مرافق PSFM',
                'Facility Management for Retail Malls | Riyadh Jeddah PSFM',
                'إدارة مرافق المولات في الرياض وجدة | PSFM',
                'PSFM explains facility management for retail malls in Riyadh and Jeddah, including cleaning, manpower, maintenance, and supervision planning.',
                'توضح PSFM إدارة مرافق المولات في الرياض وجدة، بما يشمل التنظيف والعمالة والصيانة وتخطيط الإشراف.',
                'retail mall operators and property managers',
                'مشغلي المولات ومديري العقارات',
                'Riyadh and Jeddah',
                'الرياض وجدة',
                'integrated facility management for malls and retail properties that need cleaning, manpower, housekeeping, and maintenance coordination',
                'إدارة مرافق متكاملة للمولات والعقارات التجارية التي تحتاج إلى تنظيف وعمالة وتدبير وتنسيق صيانة',
                '/service/facilities-management',
                '/locations/facility-management-company-riyadh'
            ),
            $this->post(
                'cleaning-supervision-checklist-commercial-facilities',
                'Cleaning Supervision Checklist for Commercial Facilities',
                'قائمة إشراف التنظيف للمرافق التجارية',
                'Use this supervision checklist to improve cleaning consistency across offices, showrooms, retail stores, hospitality areas, and managed facilities.',
                'استخدم قائمة الإشراف هذه لتحسين انتظام التنظيف في المكاتب وصالات العرض والمتاجر ومناطق الضيافة والمرافق المدارة.',
                'Cleaning Supervision',
                'psfm-cleaning-supervision-commercial-facilities.jpg',
                'cleaning supervision checklist, commercial facility cleaning Saudi Arabia, cleaning quality control KSA, PSFM',
                'قائمة إشراف التنظيف، تنظيف المرافق التجارية في السعودية، ضبط جودة التنظيف في المملكة، PSFM',
                'Cleaning Supervision Checklist for Facilities | PSFM',
                'قائمة إشراف التنظيف للمرافق التجارية | PSFM',
                'PSFM checklist for supervising commercial cleaning teams in Saudi Arabia with attendance, quality, safety, reporting, and escalation controls.',
                'قائمة PSFM لإشراف فرق التنظيف التجاري في السعودية مع ضوابط الحضور والجودة والسلامة والتقارير والتصعيد.',
                'facility supervisors and operations managers',
                'مشرفي المرافق ومديري التشغيل',
                'Saudi Arabia',
                'السعودية',
                'cleaning supervision controls for attendance, quality checks, task completion, issue reporting, and client communication',
                'ضوابط إشراف التنظيف للحضور وفحوصات الجودة وإكمال المهام ورفع الملاحظات والتواصل مع العميل',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'manpower-supply-retail-mall-operations-saudi-arabia',
                'Manpower Supply for Retail and Mall Operations in Saudi Arabia',
                'توريد العمالة لعمليات التجزئة والمولات في السعودية',
                'A manpower planning guide for retail and mall operations that need cleaners, helpers, housekeeping teams, supervisors, and facility support staff.',
                'دليل تخطيط العمالة لعمليات التجزئة والمولات التي تحتاج إلى منظفين ومساعدين وفرق تدبير ومشرفين وموظفي دعم مرافق.',
                'Manpower Supply',
                'psfm-retail-mall-manpower-supply-saudi-arabia.jpg',
                'manpower supply retail malls Saudi Arabia, mall cleaning manpower, facility manpower KSA, PSFM',
                'توريد عمالة المولات في السعودية، عمالة تنظيف المولات، عمالة مرافق في المملكة، PSFM',
                'Manpower Supply for Retail and Mall Operations | PSFM',
                'توريد العمالة لعمليات التجزئة والمولات | PSFM',
                'Plan manpower supply for retail and mall operations in Saudi Arabia with PSFM guidance on roles, shifts, supervision, and quotation details.',
                'خطط توريد العمالة لعمليات التجزئة والمولات في السعودية مع إرشادات PSFM حول الأدوار والورديات والإشراف وتفاصيل عرض السعر.',
                'retail operators and mall facility teams',
                'مشغلي التجزئة وفرق مرافق المولات',
                'Saudi Arabia',
                'السعودية',
                'manpower supply planning for retail cleaning, housekeeping, helper, supervisor, and facility support roles',
                'تخطيط توريد العمالة لأدوار التنظيف والتدبير والمساعدين والمشرفين ودعم المرافق في التجزئة',
                '/service/manpower-supply-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'janitorial-staff-planning-offices-stores-saudi-arabia',
                'Janitorial Staff Planning for Offices and Stores in Saudi Arabia',
                'تخطيط عمال النظافة للمكاتب والمتاجر في السعودية',
                'How Saudi businesses can plan janitorial staffing for offices, stores, showrooms, washrooms, pantry areas, and high-traffic customer zones.',
                'كيف تخطط الشركات السعودية لعمال النظافة في المكاتب والمتاجر وصالات العرض ودورات المياه ومناطق البانتري ومناطق العملاء ذات الحركة العالية.',
                'Janitorial Staffing',
                'psfm-janitorial-staff-planning-offices-stores.jpg',
                'janitorial staff Saudi Arabia, office cleaning manpower, store cleaning staff KSA, PSFM manpower',
                'عمال نظافة في السعودية، عمالة تنظيف المكاتب، عمالة تنظيف المتاجر في المملكة، PSFM',
                'Janitorial Staff Planning for Offices and Stores | PSFM',
                'تخطيط عمال النظافة للمكاتب والمتاجر | PSFM',
                'PSFM explains how to plan janitorial staff for offices and stores in Saudi Arabia, including roles, shifts, supervision, and service frequency.',
                'توضح PSFM كيفية تخطيط عمال النظافة للمكاتب والمتاجر في السعودية، بما يشمل الأدوار والورديات والإشراف وتكرار الخدمة.',
                'office administrators and store operations teams',
                'مسؤولي المكاتب وفرق تشغيل المتاجر',
                'Saudi Arabia',
                'السعودية',
                'janitorial staffing plans for offices, showrooms, stores, pantry areas, public spaces, and washrooms',
                'خطط عمال النظافة للمكاتب وصالات العرض والمتاجر ومناطق البانتري والمساحات العامة ودورات المياه',
                '/service/manpower-supply-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'washroom-public-area-cleaning-standards-saudi-facilities',
                'Washroom and Public-Area Cleaning Standards for Saudi Facilities',
                'معايير تنظيف دورات المياه والمناطق العامة في المرافق السعودية',
                'A practical guide to washroom, lobby, corridor, fitting-room, and public-area cleaning standards for active commercial facilities.',
                'دليل عملي لمعايير تنظيف دورات المياه واللوبيات والممرات وغرف القياس والمناطق العامة في المرافق التجارية العاملة.',
                'Public-Area Cleaning',
                'psfm-washroom-public-area-cleaning-standards.jpg',
                'washroom cleaning standards Saudi Arabia, public area cleaning, commercial facility hygiene KSA, PSFM',
                'معايير تنظيف دورات المياه في السعودية، تنظيف المناطق العامة، نظافة المرافق التجارية في المملكة، PSFM',
                'Washroom and Public-Area Cleaning Standards | PSFM',
                'معايير تنظيف دورات المياه والمناطق العامة | PSFM',
                'PSFM guide to washroom and public-area cleaning standards for Saudi commercial facilities, including routines, checks, manpower, and reporting.',
                'دليل PSFM لمعايير تنظيف دورات المياه والمناطق العامة في المرافق التجارية السعودية، ويشمل الروتين والفحوصات والعمالة والتقارير.',
                'commercial facility managers and cleaning supervisors',
                'مديري المرافق التجارية ومشرفي التنظيف',
                'Saudi Arabia',
                'السعودية',
                'washroom and public-area hygiene standards for customer-facing and staff-facing commercial spaces',
                'معايير نظافة دورات المياه والمناطق العامة للمساحات التجارية الموجهة للعملاء والموظفين',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'glass-facade-storefront-cleaning-planning-saudi-arabia',
                'Glass, Facade, and Storefront Cleaning Planning in Saudi Arabia',
                'تخطيط تنظيف الزجاج والواجهات وواجهات المتاجر في السعودية',
                'Planning guide for storefront glass, internal glass partitions, display windows, entrance areas, and facade cleaning coordination.',
                'دليل تخطيط لتنظيف زجاج واجهات المتاجر والقواطع الزجاجية الداخلية ونوافذ العرض ومناطق الدخول وتنسيق تنظيف الواجهات.',
                'Glass Cleaning',
                'psfm-glass-storefront-cleaning-saudi-arabia.jpg',
                'glass cleaning Saudi Arabia, storefront cleaning, facade cleaning planning KSA, PSFM cleaning',
                'تنظيف الزجاج في السعودية، تنظيف واجهات المتاجر، تخطيط تنظيف الواجهات في المملكة، PSFM',
                'Glass and Storefront Cleaning Planning | PSFM Saudi Arabia',
                'تخطيط تنظيف الزجاج وواجهات المتاجر | PSFM',
                'Plan glass, facade, and storefront cleaning in Saudi Arabia with PSFM guidance on access, timing, safety, supervision, and quotation scope.',
                'خطط تنظيف الزجاج والواجهات وواجهات المتاجر في السعودية مع إرشادات PSFM حول الوصول والتوقيت والسلامة والإشراف ونطاق عرض السعر.',
                'retail operators and building facility teams',
                'مشغلي التجزئة وفرق مرافق المباني',
                'Saudi Arabia',
                'السعودية',
                'storefront glass, internal glass, facade, display window, and entrance cleaning planning for commercial properties',
                'تخطيط تنظيف زجاج الواجهات والزجاج الداخلي والواجهات ونوافذ العرض ومداخل العقارات التجارية',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'commercial-cleaning-jeddah-business-sites-guide',
                'Commercial Cleaning in Jeddah for Business Sites',
                'التنظيف التجاري في جدة لمواقع الأعمال',
                'A Jeddah-focused cleaning guide for offices, retail stores, showrooms, hospitality lounges, and managed commercial facilities.',
                'دليل تنظيف مخصص لجدة للمكاتب والمتاجر وصالات العرض وصالات الضيافة والمرافق التجارية المدارة.',
                'Jeddah Cleaning',
                'psfm-commercial-cleaning-jeddah-business-sites.jpg',
                'commercial cleaning Jeddah, cleaning services Jeddah, office cleaning Jeddah, retail cleaning Jeddah, PSFM',
                'تنظيف تجاري في جدة، خدمات تنظيف جدة، تنظيف مكاتب جدة، تنظيف متاجر جدة، PSFM',
                'Commercial Cleaning in Jeddah for Business Sites | PSFM',
                'التنظيف التجاري في جدة لمواقع الأعمال | PSFM',
                'PSFM explains commercial cleaning in Jeddah for business sites, including service scope, manpower, supervision, and quotation preparation.',
                'توضح PSFM التنظيف التجاري في جدة لمواقع الأعمال، بما يشمل نطاق الخدمة والعمالة والإشراف وتجهيز عرض السعر.',
                'Jeddah business owners and facility managers',
                'أصحاب الأعمال ومديري المرافق في جدة',
                'Jeddah',
                'جدة',
                'commercial cleaning for offices, stores, showrooms, hospitality spaces, and managed business sites in Jeddah',
                'التنظيف التجاري للمكاتب والمتاجر وصالات العرض ومساحات الضيافة ومواقع الأعمال المدارة في جدة',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-company-jeddah'
            ),
            $this->post(
                'commercial-cleaning-riyadh-retail-offices-guide',
                'Commercial Cleaning in Riyadh for Retail and Offices',
                'التنظيف التجاري في الرياض للمتاجر والمكاتب',
                'A Riyadh business guide to cleaning routines for retail stores, offices, showrooms, public areas, washrooms, and active workspaces.',
                'دليل للأعمال في الرياض حول روتين تنظيف المتاجر والمكاتب وصالات العرض والمناطق العامة ودورات المياه ومساحات العمل النشطة.',
                'Riyadh Cleaning',
                'psfm-commercial-cleaning-riyadh-retail-offices.jpg',
                'commercial cleaning Riyadh, office cleaning Riyadh, retail cleaning Riyadh, cleaning company Riyadh, PSFM',
                'تنظيف تجاري في الرياض، تنظيف مكاتب الرياض، تنظيف متاجر الرياض، شركة تنظيف الرياض، PSFM',
                'Commercial Cleaning in Riyadh for Retail and Offices | PSFM',
                'التنظيف التجاري في الرياض للمتاجر والمكاتب | PSFM',
                'PSFM guide to commercial cleaning in Riyadh for retail stores and offices, including scope planning, manpower, and supervision.',
                'دليل PSFM للتنظيف التجاري في الرياض للمتاجر والمكاتب، ويشمل تخطيط النطاق والعمالة والإشراف.',
                'Riyadh retail and office operations teams',
                'فرق تشغيل المتاجر والمكاتب في الرياض',
                'Riyadh',
                'الرياض',
                'commercial cleaning routines for retail and office environments in Riyadh',
                'روتين التنظيف التجاري لبيئات التجزئة والمكاتب في الرياض',
                '/service/specialized-cleaning-services',
                '/locations/facility-management-company-riyadh'
            ),
            $this->post(
                'facility-support-dammam-khobar-business-sites',
                'Facility Support for Dammam and Khobar Business Sites',
                'دعم المرافق لمواقع الأعمال في الدمام والخبر',
                'PSFM explains cleaning, manpower, facility support, maintenance coordination, and service planning for business sites in Dammam and Khobar.',
                'توضح PSFM التنظيف والعمالة ودعم المرافق وتنسيق الصيانة وتخطيط الخدمة لمواقع الأعمال في الدمام والخبر.',
                'Eastern Province Facility Support',
                'psfm-facility-support-dammam-khobar-business-sites.jpg',
                'facility support Dammam Khobar, cleaning services Dammam, facility management Khobar, PSFM',
                'دعم المرافق الدمام الخبر، خدمات تنظيف الدمام، إدارة مرافق الخبر، PSFM',
                'Facility Support for Dammam and Khobar Sites | PSFM',
                'دعم المرافق لمواقع الدمام والخبر | PSFM',
                'Plan facility support for Dammam and Khobar business sites with PSFM guidance on cleaning, manpower, maintenance, and quotation scope.',
                'خطط دعم المرافق لمواقع الأعمال في الدمام والخبر مع إرشادات PSFM حول التنظيف والعمالة والصيانة ونطاق عرض السعر.',
                'Eastern Province business and facility teams',
                'فرق الأعمال والمرافق في المنطقة الشرقية',
                'Dammam and Khobar',
                'الدمام والخبر',
                'facility support planning for business sites that need cleaning, manpower, housekeeping, and maintenance coordination',
                'تخطيط دعم المرافق لمواقع الأعمال التي تحتاج إلى تنظيف وعمالة وتدبير وتنسيق صيانة',
                '/service/facilities-management',
                '/locations/facility-management-company-dammam'
            ),
            $this->post(
                'cleaning-manpower-support-makkah-facilities',
                'Cleaning and Manpower Support for Makkah Facilities',
                'دعم التنظيف والعمالة لمرافق مكة',
                'A Makkah facility guide for cleaning, housekeeping, manpower supply, public-area routines, and quotation preparation for active sites.',
                'دليل مرافق مكة للتنظيف والتدبير وتوريد العمالة وروتين المناطق العامة وتجهيز عرض السعر للمواقع العاملة.',
                'Makkah Facility Support',
                'psfm-cleaning-manpower-support-makkah-facilities.jpg',
                'cleaning services Makkah, manpower supply Makkah, facility support Makkah, PSFM',
                'خدمات تنظيف مكة، توريد عمالة مكة، دعم مرافق مكة، PSFM',
                'Cleaning and Manpower Support for Makkah Facilities | PSFM',
                'دعم التنظيف والعمالة لمرافق مكة | PSFM',
                'PSFM guide to cleaning and manpower support for Makkah facilities, including housekeeping, public areas, supervision, and service planning.',
                'دليل PSFM لدعم التنظيف والعمالة لمرافق مكة، ويشمل التدبير والمناطق العامة والإشراف وتخطيط الخدمة.',
                'Makkah facility and hospitality operations teams',
                'فرق المرافق والضيافة في مكة',
                'Makkah',
                'مكة',
                'cleaning and manpower support for facilities, hospitality spaces, offices, and managed commercial sites in Makkah',
                'دعم التنظيف والعمالة للمرافق ومساحات الضيافة والمكاتب والمواقع التجارية المدارة في مكة',
                '/service/manpower-supply-services',
                '/locations/facility-management-company-makkah'
            ),
            $this->post(
                'facility-service-planning-madinah-commercial-properties',
                'Facility Service Planning for Madinah Commercial Properties',
                'تخطيط خدمات المرافق للعقارات التجارية في المدينة',
                'PSFM outlines how Madinah commercial properties can plan cleaning, housekeeping, manpower, maintenance coordination, and service supervision.',
                'توضح PSFM كيف تخطط العقارات التجارية في المدينة للتنظيف والتدبير والعمالة وتنسيق الصيانة والإشراف على الخدمات.',
                'Madinah Facility Planning',
                'psfm-facility-service-planning-madinah-properties.jpg',
                'facility services Madinah, commercial cleaning Madinah, facility management Madinah, PSFM',
                'خدمات مرافق المدينة، تنظيف تجاري المدينة، إدارة مرافق المدينة، PSFM',
                'Facility Service Planning for Madinah Properties | PSFM',
                'تخطيط خدمات المرافق لعقارات المدينة | PSFM',
                'Plan facility services for Madinah commercial properties with PSFM guidance on cleaning, manpower, maintenance, supervision, and quotations.',
                'خطط خدمات المرافق للعقارات التجارية في المدينة مع إرشادات PSFM حول التنظيف والعمالة والصيانة والإشراف وعروض الأسعار.',
                'Madinah property managers and operations teams',
                'مديري العقارات وفرق التشغيل في المدينة',
                'Madinah',
                'المدينة',
                'facility service planning for commercial properties, hospitality spaces, offices, and managed sites in Madinah',
                'تخطيط خدمات المرافق للعقارات التجارية ومساحات الضيافة والمكاتب والمواقع المدارة في المدينة',
                '/service/facilities-management',
                '/locations/facility-management-company-madinah'
            ),
            $this->post(
                'maintenance-mep-coordination-active-retail-sites-saudi-arabia',
                'Maintenance and MEP Coordination for Active Retail Sites',
                'تنسيق الصيانة وMEP لمواقع التجزئة العاملة',
                'A practical guide to coordinating maintenance, HVAC, electrical, plumbing, and minor repair support without disrupting active retail operations.',
                'دليل عملي لتنسيق الصيانة والتكييف والكهرباء والسباكة والإصلاحات البسيطة دون تعطيل عمليات التجزئة العاملة.',
                'Maintenance and MEP',
                'psfm-maintenance-mep-active-retail-sites.jpg',
                'MEP maintenance retail sites Saudi Arabia, retail maintenance KSA, HVAC electrical plumbing support, PSFM',
                'صيانة MEP لمواقع التجزئة في السعودية، صيانة المتاجر في المملكة، دعم التكييف والكهرباء والسباكة، PSFM',
                'Maintenance and MEP Coordination for Retail Sites | PSFM',
                'تنسيق الصيانة وMEP لمواقع التجزئة | PSFM',
                'PSFM guide to maintenance and MEP coordination for active retail sites in Saudi Arabia, covering HVAC, electrical, plumbing, and repairs.',
                'دليل PSFM لتنسيق الصيانة وMEP لمواقع التجزئة العاملة في السعودية، ويغطي التكييف والكهرباء والسباكة والإصلاحات.',
                'retail facility managers and technical supervisors',
                'مديري مرافق التجزئة والمشرفين الفنيين',
                'Saudi Arabia',
                'السعودية',
                'maintenance and MEP coordination for active retail sites that need planned and reactive support',
                'تنسيق الصيانة وMEP لمواقع التجزئة العاملة التي تحتاج إلى دعم مخطط وعاجل',
                '/service/mep-contracting',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'civil-repair-fit-out-support-commercial-premises-saudi-arabia',
                'Civil Repair and Fit-Out Support for Commercial Premises',
                'دعم الإصلاحات المدنية والتجهيز للمقار التجارية',
                'PSFM explains civil repair, touch-up, painting, minor fit-out, and coordination support for commercial premises and active business sites.',
                'توضح PSFM دعم الإصلاحات المدنية والدهانات والتشطيبات البسيطة وتنسيق الأعمال للمقار التجارية ومواقع الأعمال العاملة.',
                'Civil Works',
                'psfm-civil-repair-fit-out-commercial-premises.jpg',
                'civil repair commercial premises Saudi Arabia, fit out support KSA, civil works company Saudi Arabia, PSFM',
                'إصلاحات مدنية للمقار التجارية في السعودية، دعم التشطيبات في المملكة، شركة أعمال مدنية السعودية، PSFM',
                'Civil Repair and Fit-Out Support for Premises | PSFM',
                'دعم الإصلاحات المدنية والتجهيز للمقار | PSFM',
                'Plan civil repair and fit-out support for commercial premises with PSFM guidance on scope, access, timing, safety, and quotation readiness.',
                'خطط دعم الإصلاحات المدنية والتجهيز للمقار التجارية مع إرشادات PSFM حول النطاق والوصول والتوقيت والسلامة وجاهزية عرض السعر.',
                'property owners and commercial operations teams',
                'ملاك العقارات وفرق التشغيل التجاري',
                'Saudi Arabia',
                'السعودية',
                'civil repair and fit-out coordination for commercial premises, offices, retail units, and managed facilities',
                'تنسيق الإصلاحات المدنية والتجهيز للمقار التجارية والمكاتب ووحدات التجزئة والمرافق المدارة',
                '/service/civil-construction',
                '/locations/facility-management-services-saudi-arabia'
            ),
            $this->post(
                'cleaning-facility-services-quotation-request-guide-saudi-arabia',
                'How to Prepare a Quotation Request for Cleaning and Facility Services',
                'كيفية تجهيز طلب عرض سعر لخدمات التنظيف والمرافق',
                'A quotation-ready guide for Saudi companies requesting cleaning, manpower, housekeeping, maintenance, MEP, civil works, or integrated facility support.',
                'دليل جاهز لعرض السعر للشركات السعودية التي تطلب التنظيف أو العمالة أو التدبير أو الصيانة أو MEP أو الأعمال المدنية أو دعم المرافق المتكامل.',
                'Quotation Planning',
                'psfm-cleaning-facility-services-quotation-guide.jpg',
                'cleaning quotation Saudi Arabia, facility services quotation KSA, manpower quotation request, PSFM proposal',
                'عرض سعر تنظيف السعودية، عرض سعر خدمات مرافق في المملكة، طلب عرض عمالة، مقترح PSFM',
                'Cleaning and Facility Services Quotation Guide | PSFM',
                'دليل عرض سعر خدمات التنظيف والمرافق | PSFM',
                'Prepare a better quotation request for cleaning and facility services in Saudi Arabia with PSFM guidance on scope, city, manpower, timing, and site details.',
                'جهز طلب عرض سعر أفضل لخدمات التنظيف والمرافق في السعودية مع إرشادات PSFM حول النطاق والمدينة والعمالة والتوقيت وتفاصيل الموقع.',
                'procurement teams and business decision makers',
                'فرق المشتريات وصناع القرار في الأعمال',
                'Saudi Arabia',
                'السعودية',
                'quotation request preparation for cleaning, manpower, housekeeping, maintenance, MEP, civil works, and facility support',
                'تجهيز طلب عرض السعر للتنظيف والعمالة والتدبير والصيانة وMEP والأعمال المدنية ودعم المرافق',
                '/contact',
                '/locations/facility-management-services-saudi-arabia'
            ),
        ];
    }

    private function post(
        string $slug,
        string $title,
        string $titleAr,
        string $summary,
        string $summaryAr,
        string $category,
        string $image,
        string $keywords,
        string $keywordsAr,
        string $metaTitle,
        string $metaTitleAr,
        string $metaDescription,
        string $metaDescriptionAr,
        string $audience,
        string $audienceAr,
        string $city,
        string $cityAr,
        string $focus,
        string $focusAr,
        string $serviceUrl,
        string $locationUrl
    ): array {
        return [
            'slug' => $slug,
            'title' => $title,
            'title_ar' => $titleAr,
            'summary' => $summary,
            'summary_ar' => $summaryAr,
            'category' => $category,
            'image' => $image,
            'keywords' => $keywords,
            'keywords_ar' => $keywordsAr,
            'meta_title' => $metaTitle,
            'meta_title_ar' => $metaTitleAr,
            'meta_description' => $metaDescription,
            'meta_description_ar' => $metaDescriptionAr,
            'audience' => $audience,
            'audience_ar' => $audienceAr,
            'city' => $city,
            'city_ar' => $cityAr,
            'focus' => $focus,
            'focus_ar' => $focusAr,
            'service_url' => $serviceUrl,
            'location_url' => $locationUrl,
        ];
    }

    private function body(array $post): string
    {
        $sections = [
            [
                'heading' => "Define the cleaning and service scope",
                'body' => "For {$post['audience']}, {$post['focus']} should start with a clear scope. The request should identify the site type, operating hours, active areas, customer-facing zones, staff-only spaces, access rules, and any high-priority hygiene concerns.",
            ],
            [
                'heading' => "Plan manpower, timing, and supervision",
                'body' => "A practical service plan should confirm the number of staff, shift timing, cleaning frequency, supervisor checks, reporting rhythm, and escalation path. This helps keep the service consistent during busy periods and normal working hours.",
            ],
            [
                'heading' => "Protect presentation and business continuity",
                'body' => "Commercial sites need cleaning and facility support that protects presentation without disrupting operations. Tasks should be scheduled around footfall, deliveries, opening hours, prayer breaks, peak visitor times, and any site-specific safety requirements.",
            ],
            [
                'heading' => "Prepare quotation-ready information",
                'body' => "Before requesting a proposal, prepare the city, location, site size if available, service categories, preferred start date, required manpower, frequency, working hours, materials expectations, access notes, and any urgent operational concerns.",
            ],
        ];

        $links = [
            [$post['service_url'], $post['category']],
            [$post['location_url'], "{$post['city']} service coverage"],
            ['/service/facilities-management', 'Facility Management'],
            ['/service/specialized-cleaning-services', 'Cleaning Services'],
            ['/service/manpower-supply-services', 'Manpower Supply'],
            ['/contact', 'Request a Proposal'],
        ];

        $faqs = [
            [
                'question' => "What information should be shared before requesting {$post['category']} support?",
                'answer' => "Share the city, site type, service scope, working hours, expected frequency, manpower needs, access requirements, preferred start date, and any urgent operational concerns.",
            ],
            [
                'question' => "Can PSFM combine cleaning, manpower, and facility support?",
                'answer' => "Yes. PSFM can review combined cleaning, housekeeping, manpower supply, maintenance, MEP, civil works, and facility management requirements where the scope is suitable.",
            ],
            [
                'question' => "Does PSFM make client or brand claims from site photos?",
                'answer' => "No. PSFM uses field-service visuals only to explain service capability and does not make unverified client, brand, or partnership claims.",
            ],
        ];

        return $this->renderBody(
            $post['summary'],
            $sections,
            $links,
            $faqs,
            'Request PSFM support',
            'Need reliable cleaning, manpower supply, housekeeping, maintenance, MEP, civil works, or facility management support in Saudi Arabia? Contact Premium Support Facility Management Ltd for a professional review of your site requirement.',
            'Request a proposal',
            'Call +966 12 696 9308',
            'WhatsApp +966 51 050 2530',
            'Internal links for procurement and operations teams',
            'Use these PSFM pages to compare service scope, city coverage, and the correct quotation path before contacting the team.',
            'Frequently asked questions'
        );
    }

    private function bodyAr(array $post): string
    {
        $sections = [
            [
                'heading' => 'حدد نطاق التنظيف والخدمة',
                'body' => "بالنسبة إلى {$post['audience_ar']}، يجب أن يبدأ {$post['focus_ar']} بنطاق واضح. ينبغي أن يحدد الطلب نوع الموقع وساعات التشغيل والمناطق العاملة والمساحات التي يراها العملاء ومناطق الموظفين وقواعد الدخول وأي أولويات خاصة بالنظافة.",
            ],
            [
                'heading' => 'خطط العمالة والتوقيت والإشراف',
                'body' => 'يجب أن توضح خطة الخدمة عدد العاملين وتوقيت الورديات وتكرار التنظيف وفحوصات المشرف وإيقاع التقارير ومسار التصعيد. يساعد ذلك على ثبات الخدمة خلال فترات الذروة وساعات العمل العادية.',
            ],
            [
                'heading' => 'حافظ على المظهر واستمرارية الأعمال',
                'body' => 'تحتاج المواقع التجارية إلى تنظيف ودعم مرافق يحافظ على المظهر دون تعطيل التشغيل. ينبغي جدولة المهام حسب حركة الزوار والتوريدات وساعات العمل وأوقات الصلاة وفترات الذروة ومتطلبات السلامة الخاصة بالموقع.',
            ],
            [
                'heading' => 'جهز معلومات عرض السعر',
                'body' => 'قبل طلب العرض، جهز المدينة والموقع ونوع المنشأة وحجمها إن توفر وفئات الخدمة وتاريخ البدء المتوقع والعمالة المطلوبة وتكرار الخدمة وساعات العمل ومتطلبات المواد وملاحظات الدخول وأي احتياج عاجل.',
            ],
        ];

        $links = [
            [$post['service_url'], $post['category']],
            [$post['location_url'], "تغطية خدمة {$post['city_ar']}"],
            ['/service/facilities-management', 'إدارة المرافق'],
            ['/service/specialized-cleaning-services', 'خدمات التنظيف'],
            ['/service/manpower-supply-services', 'توريد القوى العاملة'],
            ['/contact', 'طلب عرض سعر'],
        ];

        $faqs = [
            [
                'question' => "ما المعلومات المطلوبة قبل طلب دعم {$post['category']}؟",
                'answer' => 'يفضل مشاركة المدينة ونوع الموقع ونطاق الخدمة وساعات العمل وتكرار الخدمة واحتياج العمالة ومتطلبات الدخول وتاريخ البدء المتوقع وأي ملاحظات تشغيلية عاجلة.',
            ],
            [
                'question' => 'هل يمكن لـ PSFM الجمع بين التنظيف والعمالة ودعم المرافق؟',
                'answer' => 'نعم. يمكن لـ PSFM مراجعة المتطلبات التي تجمع بين التنظيف والتدبير وتوريد العمالة والصيانة وMEP والأعمال المدنية وإدارة المرافق عندما يكون النطاق مناسباً.',
            ],
            [
                'question' => 'هل تستخدم PSFM الصور لادعاء وجود عملاء أو شراكات؟',
                'answer' => 'لا. تستخدم PSFM الصور الميدانية فقط لتوضيح طبيعة الخدمة ولا تقدم أي ادعاءات غير موثقة بخصوص العملاء أو العلامات التجارية أو الشراكات.',
            ],
        ];

        return $this->renderBody(
            $post['summary_ar'],
            $sections,
            $links,
            $faqs,
            'طلب دعم من PSFM',
            'هل تحتاج إلى دعم موثوق في التنظيف أو توريد العمالة أو التدبير أو الصيانة أو MEP أو الأعمال المدنية أو إدارة المرافق في السعودية؟ تواصل مع Premium Support Facility Management Ltd لمراجعة احتياج موقعك بشكل مهني.',
            'طلب عرض سعر',
            'اتصل على +966 12 696 9308',
            'واتساب +966 51 050 2530',
            'روابط داخلية مفيدة لفرق المشتريات والتشغيل',
            'استخدم هذه الصفحات من PSFM لمقارنة نطاق الخدمة وتغطية المدن ومسار طلب عرض السعر الصحيح قبل التواصل مع الفريق.',
            'الأسئلة الشائعة'
        );
    }

    private function renderBody(
        string $intro,
        array $sections,
        array $links,
        array $faqs,
        string $ctaHeading,
        string $ctaBody,
        string $proposalLabel,
        string $callLabel,
        string $whatsappLabel,
        string $linksHeading,
        string $linksIntro,
        string $faqHeading
    ): string {
        $sectionHtml = '';

        foreach ($sections as $index => $section) {
            $sectionHtml .= '<h2>' . e($section['heading']) . '</h2>' . "\n";
            $sectionHtml .= '<p>' . e($section['body']) . '</p>' . "\n\n";

            if ($index === 1) {
                $sectionHtml .= '<div class="psfm-blog-cta-block">' . "\n";
                $sectionHtml .= '<h2>' . e($ctaHeading) . '</h2>' . "\n";
                $sectionHtml .= '<p>' . e($ctaBody) . '</p>' . "\n";
                $sectionHtml .= '<p><a href="/contact">' . e($proposalLabel) . '</a> | <a href="tel:+966126969308">' . e($callLabel) . '</a> | <a href="https://wa.me/966510502530">' . e($whatsappLabel) . '</a></p>' . "\n";
                $sectionHtml .= '</div>' . "\n\n";
            }
        }

        $linkHtml = '';

        foreach ($links as $link) {
            $linkHtml .= '<li><a href="' . e($link[0]) . '">' . e($link[1]) . '</a></li>' . "\n";
        }

        $faqHtml = '';

        foreach ($faqs as $faq) {
            $question = e($faq['question']);
            $answer = e($faq['answer']);

            $faqHtml .= '<div class="psfm-blog-faq-item" data-psfm-faq-question="' . $question . '" data-psfm-faq-answer="' . $answer . '">' . "\n";
            $faqHtml .= '<h3>' . $question . '</h3>' . "\n";
            $faqHtml .= '<p>' . $answer . '</p>' . "\n";
            $faqHtml .= '</div>' . "\n";
        }

        return <<<HTML
<p>{$intro}</p>

{$sectionHtml}
<h2>{$linksHeading}</h2>
<p>{$linksIntro}</p>
<ul class="psfm-blog-link-list">
{$linkHtml}</ul>

<h2>{$faqHeading}</h2>
<div class="psfm-blog-faq">
{$faqHtml}</div>

<div class="psfm-blog-final-cta">
    <h2>{$ctaHeading}</h2>
    <p>{$ctaBody}</p>
    <p><a href="/contact">{$proposalLabel}</a> | <a href="tel:+966126969308">{$callLabel}</a> | <a href="https://wa.me/966510502530">{$whatsappLabel}</a></p>
</div>
HTML;
    }
}
