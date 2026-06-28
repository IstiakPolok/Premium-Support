<?php

namespace Database\Seeders;

use App\Models\PageSection;
use App\Models\PageSectionItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PsfmPageSectionItemSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('page_sections') || !Schema::hasTable('page_section_items')) {
            return;
        }

        $this->bootstrapDefaultSections();

        PageSection::query()
            ->orderBy('page_key')
            ->orderBy('sort_order')
            ->get()
            ->each(function (PageSection $section): void {
                if ($section->items()->exists()) {
                    return;
                }

                $items = $this->extractItems((array) ($section->items_json ?? []));

                foreach ($items as $index => $item) {
                    if (!is_array($item) || empty(array_filter($item, fn ($value) => filled($value)))) {
                        continue;
                    }

                    PageSectionItem::query()->create([
                        'page_section_id' => $section->id,
                        'item_key' => $item['key'] ?? $item['item_key'] ?? ($section->section_key . '-' . ($index + 1)),
                        'source_type' => $item['source_type'] ?? null,
                        'source_slug' => $item['source_slug'] ?? null,
                        'title_en' => $item['title_en'] ?? $item['title'] ?? null,
                        'title_ar' => $item['title_ar'] ?? null,
                        'subtitle_en' => $item['subtitle_en'] ?? $item['subtitle'] ?? null,
                        'subtitle_ar' => $item['subtitle_ar'] ?? null,
                        'tag_en' => $item['tag_en'] ?? $item['tag'] ?? $item['service'] ?? null,
                        'tag_ar' => $item['tag_ar'] ?? null,
                        'body_en' => $item['body_en'] ?? $item['description'] ?? $item['scope'] ?? $item['summary'] ?? $item['text'] ?? null,
                        'body_ar' => $item['body_ar'] ?? null,
                        'cta_label_en' => $item['cta_label_en'] ?? $item['cta_label'] ?? null,
                        'cta_label_ar' => $item['cta_label_ar'] ?? null,
                        'cta_url' => $item['cta_url'] ?? $item['url'] ?? null,
                        'image' => $item['image'] ?? null,
                        'icon' => $item['icon'] ?? null,
                        'metadata_json' => $this->metadata($item),
                        'sort_order' => ($index + 1) * 10,
                        'status' => 1,
                    ]);
                }
            });
    }

    private function bootstrapDefaultSections(): void
    {
        foreach ($this->defaultSections() as $sectionData) {
            $items = $sectionData['items'] ?? [];
            unset($sectionData['items']);

            $section = PageSection::query()->firstOrCreate(
                [
                    'page_key' => $sectionData['page_key'],
                    'section_key' => $sectionData['section_key'],
                ],
                array_merge($sectionData, [
                    'items_json' => ['items' => $items],
                    'status' => $sectionData['status'] ?? 1,
                    'sort_order' => $sectionData['sort_order'] ?? 0,
                ])
            );

            if (empty($section->items_json) && !empty($items)) {
                $section->update(['items_json' => ['items' => $items]]);
            }
        }
    }

    private function defaultSections(): array
    {
        return [
            [
                'page_key' => 'home',
                'section_key' => 'trust_signals',
                'label' => 'Homepage trust and service confidence',
                'title_en' => 'Client Trust & Service Confidence',
                'title_ar' => 'ثقة العملاء وجودة الخدمة',
                'body_en' => 'PSFM supports companies across Saudi Arabia with facility management, manpower supply, cleaning, housekeeping, maintenance, HVAC, electrical, plumbing, civil works, and contracting support.',
                'body_ar' => 'تدعم PSFM الشركات في المملكة بخدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية والمقاولات.',
                'sort_order' => 30,
                'items' => [
                    ['key' => 'quality-supervision', 'title' => 'Quality Supervision', 'title_ar' => 'إشراف على الجودة', 'description' => 'Site supervision, clear scope control, and operational follow-through.', 'body_ar' => 'إشراف موقعي ومتابعة واضحة لنطاق العمل وجودة التنفيذ.', 'icon' => 'fa-shield-check'],
                    ['key' => 'responsive-coordination', 'title' => 'Responsive Coordination', 'title_ar' => 'تنسيق سريع', 'description' => 'Practical communication for quotations, mobilization, and service requests.', 'body_ar' => 'تواصل عملي لعروض الأسعار والتجهيز وطلبات الخدمة.', 'icon' => 'fa-headset'],
                    ['key' => 'ksa-coverage', 'title' => 'Saudi Service Coverage', 'title_ar' => 'تغطية خدمية في السعودية', 'description' => 'Support across major Saudi cities with Jeddah as the real head office.', 'body_ar' => 'دعم في المدن السعودية الرئيسية مع بقاء جدة المقر الرئيسي الحقيقي.', 'icon' => 'fa-map-location-dot'],
                    ['key' => 'monthly-project-support', 'title' => 'Monthly & Project Support', 'title_ar' => 'دعم شهري ومشاريع', 'description' => 'Service models for recurring contracts and project-based requirements.', 'body_ar' => 'نماذج خدمة للعقود الشهرية ومتطلبات المشاريع.', 'icon' => 'fa-calendar-check'],
                ],
            ],
            [
                'page_key' => 'home',
                'section_key' => 'project_highlights',
                'label' => 'Homepage project highlights',
                'title_en' => 'Project Highlights',
                'title_ar' => 'أبرز الأعمال',
                'body_en' => 'Project capability highlights for facility management, maintenance, manpower, cleaning, and contracting support across Saudi Arabia.',
                'body_ar' => 'أبرز قدرات المشاريع لخدمات إدارة المرافق والصيانة والقوى العاملة والتنظيف والمقاولات في المملكة.',
                'sort_order' => 60,
                'items' => [
                    $this->projectItem('HVAC', 'HVAC Maintenance Support', 'Jeddah, Saudi Arabia', 'AC/HVAC service coordination for active facility operations.', 'psfm-project-hvac-maintenance-support-jeddah.jpg', 'hvac-maintenance-support-jeddah'),
                    $this->projectItem('Cleaning', 'Cleaning & Housekeeping Team', 'Makkah, Saudi Arabia', 'Supervised cleaning and housekeeping support for guest-facing facilities.', 'psfm-project-cleaning-housekeeping-team-makkah.jpg', 'cleaning-housekeeping-team-makkah'),
                    $this->projectItem('Manpower', 'Manpower Supply Deployment', 'Riyadh, Saudi Arabia', 'Workforce planning and site manpower coordination for project support.', 'psfm-project-manpower-supply-deployment-riyadh.jpg', 'manpower-supply-deployment-riyadh'),
                    $this->projectItem('Electrical', 'Electrical Maintenance Support', 'Dammam, Saudi Arabia', 'Electrical maintenance support for commercial and technical operations.', 'psfm-project-electrical-maintenance-support-dammam.jpg', 'electrical-maintenance-support-dammam'),
                    $this->projectItem('Maintenance', 'Plumbing & Building Maintenance', 'Khobar, Saudi Arabia', 'Building maintenance and plumbing response planning for facility uptime.', 'psfm-project-plumbing-building-maintenance-khobar.jpg', 'plumbing-building-maintenance-khobar'),
                    $this->projectItem('Civil Works', 'Civil Works & Contracting Support', 'Jeddah, Saudi Arabia', 'Civil works and site coordination for project-based support.', 'psfm-project-civil-works-contracting-support-jeddah.jpg', 'civil-works-contracting-support-jeddah'),
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'coverage',
                'label' => 'About page coverage and coordination',
                'title_en' => 'Saudi Coverage & Coordination',
                'title_ar' => 'التغطية والتنسيق داخل السعودية',
                'body_en' => 'Headquartered in Al Faisaliyyah, Jeddah, PSFM coordinates facility management, manpower, cleaning, maintenance, and project support across major Saudi service coverage areas.',
                'body_ar' => 'من مقرها في الفيصلية بجدة، تنسق PSFM خدمات إدارة المرافق والقوى العاملة والتنظيف والصيانة ودعم المشاريع في مناطق الخدمة الرئيسية بالمملكة.',
                'sort_order' => 10,
                'items' => [
                    ['key' => 'jeddah-head-office', 'title' => 'Jeddah Head Office', 'title_ar' => 'المقر الرئيسي في جدة', 'description' => 'Al Faisaliyyah, Jeddah, Saudi Arabia.', 'body_ar' => 'الفيصلية، جدة، المملكة العربية السعودية.'],
                    ['key' => 'ksa-service-coverage', 'title' => 'KSA Service Coverage', 'title_ar' => 'تغطية خدمات داخل المملكة', 'description' => 'Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Tabuk, NEOM Region, Taif, Abha, Jazan, and Najran.', 'body_ar' => 'جدة، الرياض، مكة، المدينة، الدمام، الخبر، الجبيل، ينبع، تبوك، منطقة نيوم، الطائف، أبها، جازان ونجران.'],
                ],
            ],
            [
                'page_key' => 'about',
                'section_key' => 'support_models',
                'label' => 'About page support models',
                'title_en' => 'How PSFM Supports Client Operations',
                'title_ar' => 'كيف تدعم PSFM عمليات العملاء',
                'body_en' => 'PSFM reviews scope, site location, manpower needs, operating hours, urgency, and contract model before preparing quotations or mobilization support.',
                'body_ar' => 'تراجع PSFM نطاق العمل وموقع الخدمة واحتياج القوى العاملة وساعات التشغيل ودرجة الاستعجال ونوع العقد قبل إعداد عروض الأسعار أو دعم التجهيز.',
                'sort_order' => 20,
                'items' => [
                    ['key' => 'scope-review', 'title' => 'Scope Review', 'title_ar' => 'مراجعة النطاق', 'description' => 'Service category, required frequency, manpower count, and site priorities.', 'body_ar' => 'فئة الخدمة والتكرار المطلوب وعدد العمالة وأولويات الموقع.'],
                    ['key' => 'mobilization-support', 'title' => 'Mobilization Support', 'title_ar' => 'دعم التجهيز', 'description' => 'Coordination for teams, materials, supervision, reporting, and start dates.', 'body_ar' => 'تنسيق الفرق والمواد والإشراف والتقارير ومواعيد البدء.'],
                ],
            ],
            [
                'page_key' => 'industries',
                'section_key' => 'industry_cards',
                'label' => 'Industries page cards',
                'title_en' => 'Industries Served by PSFM Across Saudi Arabia',
                'title_ar' => 'القطاعات التي تخدمها PSFM في السعودية',
                'body_en' => 'Editable sector cards for commercial, industrial, hospitality, warehouse, retail, construction, healthcare, education, and residential facility support.',
                'body_ar' => 'بطاقات قطاعات قابلة للتحرير للدعم التجاري والصناعي والضيافة والمستودعات والتجزئة والإنشاءات والرعاية الصحية والتعليم والمجمعات السكنية.',
                'sort_order' => 10,
                'items' => [
                    ['key' => 'commercial-buildings', 'title' => 'Commercial Buildings', 'title_ar' => 'المباني التجارية', 'description' => 'Facility management, cleaning, maintenance, and manpower support for business properties.', 'body_ar' => 'إدارة مرافق وتنظيف وصيانة ودعم قوى عاملة للعقارات التجارية.', 'source_type' => 'service_area', 'source_slug' => 'facility-management-commercial-buildings-saudi-arabia'],
                    ['key' => 'hotels-hospitality', 'title' => 'Hotels & Hospitality', 'title_ar' => 'الفنادق والضيافة', 'description' => 'Housekeeping, cleaning, manpower, and facility readiness support.', 'body_ar' => 'دعم التدبير والتنظيف والقوى العاملة وجاهزية المرافق.', 'source_type' => 'service_area', 'source_slug' => 'facility-management-hotels-hospitality-saudi-arabia'],
                    ['key' => 'industrial-sites', 'title' => 'Industrial Sites', 'title_ar' => 'المواقع الصناعية', 'description' => 'Industrial manpower, site cleaning, technical support, and coordination.', 'body_ar' => 'قوى عاملة صناعية وتنظيف مواقع ودعم فني وتنسيق.', 'source_type' => 'service_area', 'source_slug' => 'industrial-manpower-supply-saudi-arabia'],
                    ['key' => 'warehouse-logistics', 'title' => 'Warehouse & Logistics', 'title_ar' => 'المستودعات والخدمات اللوجستية', 'description' => 'Warehouse manpower, loading support, logistics labour, and facility upkeep.', 'body_ar' => 'قوى عاملة للمستودعات ودعم التحميل والعمالة اللوجستية وصيانة المرافق.', 'source_type' => 'service', 'source_slug' => 'warehouse-logistics-manpower'],
                    ['key' => 'construction-sites', 'title' => 'Construction & Project Sites', 'title_ar' => 'مواقع الإنشاءات والمشاريع', 'description' => 'Civil works, manpower, cleaning, and site support for contractor-led projects.', 'body_ar' => 'أعمال مدنية وقوى عاملة وتنظيف ودعم مواقع للمشاريع.', 'source_type' => 'service_area', 'source_slug' => 'construction-support-manpower-saudi-arabia'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'supplier_categories',
                'label' => 'Vendor registration supplier categories',
                'title_en' => 'Supplier categories PSFM may review',
                'title_ar' => 'فئات الموردين التي قد تراجعها PSFM',
                'body_en' => 'PSFM may review suppliers and service partners that support facility operations, manpower readiness, technical work, materials, logistics, and project delivery across Saudi Arabia.',
                'body_ar' => 'قد تراجع PSFM الموردين ومزودي الخدمات الذين يدعمون تشغيل المرافق وجاهزية القوى العاملة والأعمال الفنية والمواد واللوجستيات وتنفيذ المشاريع في السعودية.',
                'sort_order' => 10,
                'items' => [
                    ['key' => 'facility-maintenance-support', 'title' => 'Facility & Maintenance Support', 'title_ar' => 'دعم المرافق والصيانة', 'description' => 'Facility management, building maintenance, MEP coordination, HVAC, electrical, plumbing, and civil works support suppliers.', 'body_ar' => 'موردو إدارة المرافق وصيانة المباني وتنسيق MEP والتكييف والكهرباء والسباكة والأعمال المدنية.', 'icon' => 'far fa-building'],
                    ['key' => 'manpower-site-services', 'title' => 'Manpower & Site Services', 'title_ar' => 'القوى العاملة وخدمات المواقع', 'description' => 'Manpower supply, cleaning teams, housekeeping staff, site support labour, logistics support, and project workforce partners.', 'body_ar' => 'توريد القوى العاملة وفرق النظافة والتدبير والعمالة المساندة واللوجستيات ودعم المشاريع.', 'icon' => 'far fa-users-cog'],
                    ['key' => 'materials-equipment-workwear', 'title' => 'Materials, Equipment & Workwear', 'title_ar' => 'المواد والمعدات وملابس العمل', 'description' => 'Consumables, tools, equipment, uniforms, workwear, safety items, and operational supply support vendors.', 'body_ar' => 'المواد الاستهلاكية والأدوات والمعدات والزي الموحد وملابس العمل ومستلزمات السلامة والدعم التشغيلي.', 'icon' => 'far fa-boxes-stacked'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'who_should_register',
                'label' => 'Vendor registration who should register',
                'title_en' => 'Who should register as a PSFM supplier',
                'title_ar' => 'من يمكنه التسجيل كمورد لدى PSFM',
                'body_en' => 'The vendor form is intended for companies that can support PSFM client operations with reliable service delivery, clear documentation, and Saudi market readiness.',
                'body_ar' => 'نموذج المورد مخصص للشركات القادرة على دعم عمليات عملاء PSFM من خلال خدمة موثوقة ومستندات واضحة وجاهزية مناسبة للسوق السعودي.',
                'sort_order' => 20,
                'items' => [
                    ['key' => 'saudi-service-suppliers', 'title' => 'Saudi service suppliers', 'title_ar' => 'موردو الخدمات داخل السعودية', 'description' => 'Companies with operating capacity in Jeddah, Riyadh, Dammam, Khobar, Makkah, or other Saudi service coverage areas.', 'body_ar' => 'الشركات التي لديها قدرة تشغيلية في جدة أو الرياض أو الدمام أو الخبر أو مكة أو مناطق تغطية أخرى داخل المملكة.'],
                    ['key' => 'specialist-service-partners', 'title' => 'Specialist service partners', 'title_ar' => 'شركاء الخدمات المتخصصة', 'description' => 'Suppliers with practical capability in FM, manpower, cleaning, technical maintenance, materials, logistics, or project support.', 'body_ar' => 'الشركات ذات القدرة العملية في إدارة المرافق أو القوى العاملة أو النظافة أو الصيانة الفنية أو المواد أو اللوجستيات أو دعم المشاريع.'],
                    ['key' => 'document-ready-vendors', 'title' => 'Document-ready vendors', 'title_ar' => 'موردون جاهزون بالمستندات', 'description' => 'Companies able to share CR, VAT, profile, contact details, and additional compliance documents when requested.', 'body_ar' => 'الشركات القادرة على مشاركة السجل التجاري والضريبة وملف الشركة وبيانات التواصل والمستندات الإضافية عند الطلب.'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'document_checklist',
                'label' => 'Vendor registration document checklist',
                'title_en' => 'Documents that support vendor review',
                'title_ar' => 'المستندات التي تدعم مراجعة المورد',
                'body_en' => 'Upload only the available files requested in the form. Additional documents such as GOSI, Zakat, Saudization, MISA, insurance, safety documents, or project references may be requested later if relevant.',
                'body_ar' => 'ارفع فقط الملفات المتاحة المطلوبة في النموذج. قد يتم طلب مستندات إضافية مثل التأمينات الاجتماعية والزكاة والسعودة وMISA والتأمين ومستندات السلامة أو المراجع لاحقاً عند الحاجة.',
                'sort_order' => 30,
                'items' => [
                    ['key' => 'company-profile', 'title' => 'Company Profile', 'title_ar' => 'ملف الشركة', 'description' => 'Recommended summary of company services, operating cities, manpower capacity, experience, and contact details.', 'body_ar' => 'ملخص موصى به لخدمات الشركة ومدن التشغيل والقدرة العمالية والخبرة وبيانات التواصل.', 'tag' => 'Recommended', 'tag_ar' => 'موصى به', 'icon' => 'far fa-file-lines'],
                    ['key' => 'commercial-registration', 'title' => 'Commercial Registration', 'title_ar' => 'السجل التجاري', 'description' => 'Optional CR certificate upload helps confirm company registration details during review.', 'body_ar' => 'رفع شهادة السجل التجاري اختياري ويساعد في تأكيد بيانات تسجيل الشركة أثناء المراجعة.', 'tag' => 'Optional upload', 'tag_ar' => 'رفع اختياري', 'icon' => 'far fa-id-card'],
                    ['key' => 'vat-certificate', 'title' => 'VAT Certificate', 'title_ar' => 'شهادة ضريبة القيمة المضافة', 'description' => 'Optional VAT certificate upload supports supplier documentation completeness where applicable.', 'body_ar' => 'رفع شهادة الضريبة اختياري ويدعم اكتمال مستندات المورد عند انطباقها.', 'tag' => 'Optional upload', 'tag_ar' => 'رفع اختياري', 'icon' => 'far fa-receipt'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'review_process',
                'label' => 'Vendor registration review process',
                'title_en' => 'How PSFM reviews supplier registrations',
                'title_ar' => 'كيف تراجع PSFM تسجيلات الموردين',
                'body_en' => 'The process is a structured supplier-prequalification review. It helps PSFM understand category fit, documentation status, service coverage, and potential operational relevance.',
                'body_ar' => 'هذه عملية مراجعة منظمة للتأهيل الأولي للموردين، تساعد PSFM على فهم ملاءمة الفئة وحالة المستندات والتغطية الخدمية والارتباط التشغيلي المحتمل.',
                'sort_order' => 40,
                'items' => [
                    ['key' => 'submit-profile', 'title' => 'Submit Supplier Profile', 'title_ar' => 'إرسال ملف المورد', 'description' => 'Share company details, service category, operating cities, core capability, and available supporting documents.', 'body_ar' => 'شارك بيانات الشركة وفئة الخدمة والمدن التي تغطيها والقدرات الأساسية والمستندات الداعمة المتاحة.'],
                    ['key' => 'category-document-review', 'title' => 'Category and Document Review', 'title_ar' => 'مراجعة الفئة والمستندات', 'description' => 'PSFM reviews the profile against service category fit, coverage, documentation, and active operational requirements.', 'body_ar' => 'تراجع PSFM الملف حسب ملاءمة فئة الخدمة والتغطية والمستندات والمتطلبات التشغيلية النشطة.'],
                    ['key' => 'follow-up-when-relevant', 'title' => 'Follow-up When Relevant', 'title_ar' => 'المتابعة عند الملاءمة', 'description' => 'If the supplier profile fits a current or future requirement, PSFM may contact the vendor for clarification or quotation discussion.', 'body_ar' => 'إذا كان ملف المورد مناسباً لمتطلب حالي أو مستقبلي، قد تتواصل PSFM للاستفسار أو مناقشة عرض سعر.'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'faqs',
                'label' => 'Vendor registration FAQ',
                'title_en' => 'Vendor registration questions',
                'title_ar' => 'أسئلة تسجيل الموردين',
                'body_en' => 'These answers clarify how PSFM reviews supplier submissions and what vendors should prepare.',
                'body_ar' => 'توضح هذه الإجابات كيفية مراجعة PSFM لطلبات الموردين وما ينبغي على الشركات تجهيزه.',
                'sort_order' => 50,
                'items' => [
                    ['key' => 'approval-guarantee', 'title' => 'Does registration guarantee vendor approval?', 'title_ar' => 'هل يضمن التسجيل اعتماد المورد؟', 'description' => 'No. Registration allows PSFM to review your supplier profile. It does not guarantee approval, onboarding, purchase order, or contract award.', 'body_ar' => 'لا. التسجيل يتيح لـ PSFM مراجعة ملف المورد فقط، ولا يضمن الموافقة أو الإدراج أو أمر شراء أو منح عقد.'],
                    ['key' => 'required-documents', 'title' => 'Which documents are required?', 'title_ar' => 'ما المستندات المطلوبة؟', 'description' => 'The form asks for company and contact details. Company profile, CR certificate, and VAT certificate are optional uploads that can support the review. Additional documents may be requested later if relevant.', 'body_ar' => 'النموذج يطلب بيانات الشركة والتواصل. ملف الشركة والسجل التجاري وشهادة الضريبة مستندات اختيارية تساعد في المراجعة، وقد تطلب مستندات إضافية لاحقاً عند الحاجة.'],
                    ['key' => 'outside-jeddah', 'title' => 'Can suppliers outside Jeddah register?', 'title_ar' => 'هل يمكن للموردين خارج جدة التسجيل؟', 'description' => 'Yes. PSFM has its real head office in Al Faisaliyyah, Jeddah, and reviews suppliers with service coverage in Saudi cities where operational support may be needed.', 'body_ar' => 'نعم. المكتب الرئيسي الحقيقي لـ PSFM في الفيصلية، جدة، وتراجع الشركة الموردين الذين لديهم تغطية خدمات في المدن السعودية حسب الحاجة التشغيلية.'],
                    ['key' => 'vendor-contact', 'title' => 'When will PSFM contact a vendor?', 'title_ar' => 'متى تتواصل PSFM مع المورد؟', 'description' => 'PSFM may contact a supplier when the submitted category, coverage, documents, or capability match a current or future requirement.', 'body_ar' => 'قد تتواصل PSFM عندما تتوافق فئة المورد أو تغطيته أو مستنداته أو قدرته مع متطلب حالي أو مستقبلي.'],
                ],
            ],
            [
                'page_key' => 'vendors_registration',
                'section_key' => 'final_cta',
                'label' => 'Vendor registration final CTA',
                'title_en' => 'Submit your supplier profile for PSFM review',
                'title_ar' => 'أرسل ملف المورد لمراجعة PSFM',
                'body_en' => 'Share your company information, category, coverage cities, and available documents so PSFM can review your profile for relevant facility management and project support requirements.',
                'body_ar' => 'شارك بيانات الشركة والفئة ومدن التغطية والمستندات المتاحة حتى تتمكن PSFM من مراجعة الملف للمتطلبات المناسبة في إدارة المرافق ودعم المشاريع.',
                'sort_order' => 60,
                'items' => [],
            ],
            [
                'page_key' => 'global',
                'section_key' => 'cta_support',
                'label' => 'Global CTA support copy',
                'title_en' => 'Request PSFM Service Support',
                'title_ar' => 'اطلب دعم خدمات PSFM',
                'body_en' => 'Contact PSFM for quotations, site visits, manpower planning, monthly contracts, and project-based service coordination.',
                'body_ar' => 'تواصل مع PSFM لطلبات الأسعار وزيارات المواقع وتخطيط القوى العاملة والعقود الشهرية وتنسيق خدمات المشاريع.',
                'sort_order' => 10,
                'items' => [
                    ['key' => 'request-quote', 'title' => 'Request a Quote', 'title_ar' => 'طلب عرض سعر', 'cta_label' => 'Request a Quote', 'cta_label_ar' => 'طلب عرض سعر', 'url' => '/contact', 'source_type' => 'contact'],
                    ['key' => 'whatsapp-now', 'title' => 'WhatsApp Now', 'title_ar' => 'واتساب الآن', 'cta_label' => 'WhatsApp Now', 'cta_label_ar' => 'واتساب الآن', 'url' => 'https://wa.me/966510502530', 'source_type' => 'contact'],
                    ['key' => 'call-psfm', 'title' => 'Call PSFM', 'title_ar' => 'اتصل بـ PSFM', 'cta_label' => 'Call PSFM', 'cta_label_ar' => 'اتصل بـ PSFM', 'url' => 'tel:+966126969308', 'source_type' => 'contact'],
                ],
            ],
        ];
    }

    private function projectItem(string $tag, string $title, string $location, string $scope, string $image, string $slug): array
    {
        return [
            'key' => $slug,
            'source_type' => 'project',
            'source_slug' => $slug,
            'tag' => $tag,
            'title' => $title,
            'description' => $scope,
            'location' => $location,
            'scope' => $scope,
            'image' => $image,
            'image_type' => 'project',
            'url' => '/project/' . $slug,
        ];
    }

    private function extractItems(array $payload): array
    {
        if (isset($payload['items']) && is_array($payload['items'])) {
            return $payload['items'];
        }

        return array_is_list($payload) ? $payload : [];
    }

    private function metadata(array $item): ?array
    {
        $known = [
            'key', 'item_key', 'source_type', 'source_slug', 'title', 'title_en', 'title_ar',
            'subtitle', 'subtitle_en', 'subtitle_ar', 'tag', 'tag_en', 'tag_ar', 'service',
            'description', 'scope', 'summary', 'text', 'body_en', 'body_ar', 'cta_label',
            'cta_label_en', 'cta_label_ar', 'cta_url', 'url', 'image', 'icon',
        ];

        $metadata = array_diff_key($item, array_flip($known));

        return empty($metadata) ? null : $metadata;
    }
}
