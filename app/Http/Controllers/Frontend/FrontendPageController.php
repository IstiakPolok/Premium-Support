<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\PaymentPolicy;
use App\Models\PageSection;
use App\Models\PrivacyPolicy;
use App\Models\Review;
use App\Models\Service;
use App\Models\Team;
use App\Models\TermsCondition; 
use App\Models\WebsiteInfo;
use App\Support\EmailNotificationFailureLogger;
use App\Support\LeadCaptureService;
use App\Support\LeadMarket;
use App\Support\LeadSecurityService;
use App\Support\LeadStatus;
use App\Support\PublicFormSecurity;
use App\Support\PsfmNotificationMailer;
use App\Support\PublicMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FrontendPageController extends Controller
{
    protected function normalizeLegacyContactCopy(?string $html): string
    {
        $contact = config('psfm.contact', []);

        if (!is_string($html) || trim($html) === '') {
            return '';
        }

        $officialEmail = $contact['email'] ?? 'info@premium-sa.com';
        $officialWebsite = rtrim((string) ($contact['website'] ?? 'https://www.premium-sa.com'), '/');
        if (!preg_match('/^https?:\/\//i', $officialWebsite)) {
            $officialWebsite = 'https://' . ltrim($officialWebsite, '/');
        }
        $officialWebsite = preg_replace('/^https?:\/\/(www\.)?premium-sa\.com$/i', 'https://www.premium-sa.com', $officialWebsite) ?: 'https://www.premium-sa.com';
        $legacyDomain = 'premium-sa.com';
        $legacyInfoEmail = 'info@' . $legacyDomain;
        $legacyGmail = $legacyDomain . '@gmail.com';
        $legacyPsfmEmail = 'info@' . 'ps-fm.com';

        $replacements = [
            $legacyInfoEmail => $officialEmail,
            $legacyPsfmEmail => $officialEmail,
            $legacyGmail => $officialEmail,
            'http://www.premium-sa.com/' => $officialWebsite . '/',
            'http://premium-sa.com/' => $officialWebsite . '/',
            'http://www.premium-sa.com' => $officialWebsite,
            'http://premium-sa.com' => $officialWebsite,
            'www.premium-sa.com' => $officialWebsite,
        ];

        $html = str_ireplace(array_keys($replacements), array_values($replacements), $html);
        $html = preg_replace('/(?<!www\.)\bpremium-sa\.com\b/i', $officialWebsite, $html);
        $html = str_ireplace([
            '../../../service/housekeeping-hospitality',
            '../../service/housekeeping-hospitality',
            '../service/housekeeping-hospitality',
            '/service/housekeeping-hospitality',
            url('/service/housekeeping-hospitality'),
            'https://www.premium-sa.com/service/housekeeping-hospitality',
            'http://www.premium-sa.com/service/housekeeping-hospitality',
        ], route('frontend_Service_Single', 'soft-services-housekeeping'), $html);

        return strtr($html, config('psfm.services.public_text_replacements', []));
    }

    protected function policyContent(string $type, ?string $html): string
    {
        $locale = app()->getLocale() === 'ar' ? 'ar' : 'en';

        return config("psfm_policies.{$type}_{$locale}")
            ?: config("psfm_policies.$type")
            ?: ($html ?? '');
    }

    protected function containsHiddenPublicTerm(?string $value): bool
    {
        if (!is_string($value) || trim($value) === '') {
            return false;
        }

        $haystack = Str::lower(strip_tags($value));

        foreach (config('psfm.services.hidden_terms', []) as $term) {
            if (Str::contains($haystack, Str::lower($term))) {
                return true;
            }
        }

        return false;
    }

    protected function contactInquiryCategory(array $validatedData): string
    {
        $text = Str::lower(collect([
            $validatedData['purpose'] ?? '',
            $validatedData['reason'] ?? '',
            $validatedData['service_slug'] ?? '',
            $validatedData['site_type'] ?? '',
            $validatedData['contract_duration'] ?? '',
            $validatedData['urgency'] ?? '',
            $validatedData['messages'] ?? '',
        ])->implode(' '));

        return match (true) {
            Str::contains($text, ['manpower', 'recruitment', 'warehouse', 'loading', 'unloading', 'workforce', 'labour']) => 'manpower-workforce',
            Str::contains($text, ['hvac', 'mep', 'electrical', 'plumbing', 'maintenance', 'technical']) => 'technical-maintenance',
            Str::contains($text, ['cleaning', 'housekeeping', 'carpet', 'upholstery', 'soft']) => 'cleaning-soft-services',
            Str::contains($text, ['site-visit', 'site visit']) => 'site-visit',
            Str::contains($text, ['facility', 'civil', 'contracting', 'industrial', 'equipment', 'event', 'uniform']) => 'facility-operational-support',
            default => 'general-enquiry',
        };
    }

    protected function notifyContactTeam(Contact $contactForm, array $validatedData): void
    {
        $recipient = config('psfm.contact.email');

        if (!$recipient) {
            return;
        }

        $subject = '[PSFM] New ' . Str::headline($contactForm->inquiry_category ?? 'contact') . ' enquiry';
        $body = collect([
            'Name: ' . ($contactForm->name ?? 'N/A'),
            'Email: ' . ($contactForm->email ?? 'N/A'),
            'Phone: ' . ($contactForm->phone ?? 'N/A'),
            'Purpose: ' . ($contactForm->purpose ?? 'N/A'),
            'Required Service: ' . ($contactForm->reason ?? 'N/A'),
            'Inquiry Category: ' . ($contactForm->inquiry_category ?? 'N/A'),
            'Service Slug: ' . ($contactForm->service_slug ?? 'N/A'),
            'Source Page: ' . ($contactForm->source_page ?? 'N/A'),
            '',
            $contactForm->messages ?? '',
        ])->implode("\n");

        try {
            Mail::raw($body, function ($message) use ($recipient, $subject, $contactForm) {
                $message->to($recipient)
                    ->subject($subject);

                if ($contactForm->email) {
                    $message->replyTo($contactForm->email, $contactForm->name ?? null);
                }
            });
        } catch (\Throwable $exception) {
            EmailNotificationFailureLogger::record('contact', $contactForm->id, $recipient, $subject, $exception);
        }
    }

    public function frontend_About_Index()
    {
        # First Data
        $aboutPage = About::first();
        $coreServices = Service::publiclyVisible()
            ->whereIn('slug', collect(config('psfm.homepage.core_service_pillars', []))->pluck('slug')->take(4)->all())
            ->orderBy('title')
            ->get()
            ->keyBy('slug');

        # Increment the views count
        $aboutPage->increment('views');
        $pageSections = PageSection::activeFor('about');

        return view('frontend.pages.about', compact(
            'aboutPage',
            'coreServices',
            'pageSections',
        ));
    }

    public function frontend_Industries_Index()
    {
        $pageName = __('site.navigation.industries');
        $websiteInfo = WebsiteInfo::first();
        $pageContent = trans('site.industries_page');
        $pageContent = is_array($pageContent) ? $pageContent : [];
        $pageSections = PageSection::activeFor('industries');
        $homepageIndustries = collect(config('psfm.homepage.industries', []))->keyBy('title');
        $sectorPages = collect(config('psfm_seo.sector_pages', []));

        $industryMap = [
            ['key' => 'commercial_buildings', 'source' => 'Commercial Buildings', 'type' => 'sector', 'target' => 'facility-management-commercial-buildings-saudi-arabia'],
            ['key' => 'hospitality', 'source' => 'Hotels & Hospitality', 'type' => 'sector', 'target' => 'facility-management-hotels-hospitality-saudi-arabia'],
            ['key' => 'industrial_sites', 'source' => 'Factories & Industrial Sites', 'type' => 'sector', 'target' => 'industrial-manpower-supply-saudi-arabia'],
            ['key' => 'warehouse_logistics', 'source' => 'Warehouses & Logistics Facilities', 'type' => 'service', 'target' => 'warehouse-logistics-manpower'],
            ['key' => 'retail', 'source' => 'Retail Stores & Shopping Centers', 'type' => 'sector', 'target' => 'retail-cleaning-maintenance-services-saudi-arabia'],
            ['key' => 'construction', 'source' => 'Construction & Project Sites', 'type' => 'sector', 'target' => 'construction-support-manpower-saudi-arabia'],
            ['key' => 'healthcare', 'source' => 'Hospitals & Clinics', 'type' => 'sector', 'target' => 'healthcare-facility-support-services-saudi-arabia'],
            ['key' => 'education', 'source' => 'Schools & Universities', 'type' => 'sector', 'target' => 'education-facility-management-services-saudi-arabia'],
            ['key' => 'residential', 'source' => 'Residential Compounds', 'type' => 'service', 'target' => 'facilities-management'],
        ];

        $serviceSlugs = collect(config('psfm.services.main_slugs', []))->flip();

        $industryCards = collect($industryMap)->map(function (array $industry) use ($homepageIndustries, $pageContent, $sectorPages, $serviceSlugs) {
            $source = $homepageIndustries->get($industry['source'], []);
            $localized = data_get($pageContent, "cards.{$industry['key']}", []);
            $targetExists = $industry['type'] === 'sector'
                ? $sectorPages->has($industry['target'])
                : $serviceSlugs->has($industry['target']);

            return [
                'title' => $localized['title'] ?? ($source['title'] ?? Str::headline(str_replace('_', ' ', $industry['key']))),
                'description' => $localized['description'] ?? ($source['description'] ?? ''),
                'icon' => $source['icon'] ?? ($localized['icon'] ?? 'fa-building-circle-check'),
                'url' => $targetExists
                    ? ($industry['type'] === 'sector'
                        ? route('frontend_ServiceArea_Single', ['landing' => $industry['target']])
                        : route('frontend_Service_Single', ['service' => $industry['target']]))
                    : route('frontend_Contact_Index'),
            ];
        });

        $sectorHighlights = collect([
            'facility-management-commercial-buildings-saudi-arabia',
            'facility-management-hotels-hospitality-saudi-arabia',
            'industrial-manpower-supply-saudi-arabia',
            'retail-cleaning-maintenance-services-saudi-arabia',
            'construction-support-manpower-saudi-arabia',
            'healthcare-facility-support-services-saudi-arabia',
            'education-facility-management-services-saudi-arabia',
        ])->filter(fn (string $slug) => $sectorPages->has($slug))
            ->mapWithKeys(fn (string $slug) => [$slug => $sectorPages[$slug]]);

        return view('frontend.pages.industries', compact(
            'pageName',
            'websiteInfo',
            'pageContent',
            'industryCards',
            'sectorHighlights',
            'pageSections',
        ));
    }

    public function frontend_Industry_Single(string $industry)
    {
        $industryPages = $this->premiumIndustryPages();
        abort_unless(isset($industryPages[$industry]), 404);

        $websiteInfo = WebsiteInfo::first();
        $page = $this->localizedPremiumPage($industryPages[$industry]);
        $page['canonical'] = route('frontend_Industry_Single', $industry);
        $page['breadcrumb'] = app()->getLocale() === 'ar' ? __('site.navigation.industries') : 'Industries';
        $page['breadcrumb_url'] = route('frontend_Industries_Index');
        $page['primary_cta_url'] = route('frontend_Contact_Index', ['purpose' => 'industry-rfq', 'industry' => $industry]);
        $page['secondary_cta_url'] = route('frontend_Service_Index');

        return view('frontend.pages.premium-product-page', compact('websiteInfo', 'page'));
    }

    public function frontend_Rfq_Index()
    {
        $websiteInfo = WebsiteInfo::first();
        $page = $this->localizedPremiumPage($this->premiumProcurementPages()['rfq']);
        $page['canonical'] = route('frontend_Rfq_Index');
        $page['breadcrumb'] = app()->getLocale() === 'ar' ? 'طلب عرض سعر' : 'RFQ';
        $page['breadcrumb_url'] = route('frontend_Rfq_Index');
        $page['primary_cta_url'] = route('frontend_Contact_Index', ['purpose' => 'rfq']);
        $page['secondary_cta_url'] = route('frontend_Service_Index');

        return view('frontend.pages.premium-product-page', compact('websiteInfo', 'page'));
    }

    public function frontend_Tenders_Index()
    {
        $websiteInfo = WebsiteInfo::first();
        $page = $this->localizedPremiumPage($this->premiumProcurementPages()['tenders']);
        $page['canonical'] = route('frontend_Tenders_Index');
        $page['breadcrumb'] = app()->getLocale() === 'ar' ? 'المناقصات' : 'Tenders';
        $page['breadcrumb_url'] = route('frontend_Tenders_Index');
        $page['primary_cta_url'] = route('frontend_Contact_Index', ['purpose' => 'tender-support']);
        $page['secondary_cta_url'] = route('frontend_Vendor_Registration_Create');

        return view('frontend.pages.premium-product-page', compact('websiteInfo', 'page'));
    }

    public function frontend_Case_Studies_Index()
    {
        $websiteInfo = WebsiteInfo::first();
        $page = $this->localizedPremiumPage($this->premiumProcurementPages()['case-studies']);
        $page['canonical'] = route('frontend_Case_Studies_Index');
        $page['breadcrumb'] = app()->getLocale() === 'ar' ? 'نماذج الأعمال' : 'Case Studies';
        $page['breadcrumb_url'] = route('frontend_Case_Studies_Index');
        $page['primary_cta_url'] = route('frontend_Contact_Index', ['purpose' => 'project-reference']);
        $page['secondary_cta_url'] = route('frontend_Project_Index');

        return view('frontend.pages.premium-product-page', compact('websiteInfo', 'page'));
    }

    protected function localizedPremiumPage(array $page): array
    {
        if (app()->getLocale() === 'ar' && isset($page['ar']) && is_array($page['ar'])) {
            $page = array_replace_recursive($page, $page['ar']);
        }

        unset($page['ar']);

        return $page;
    }

    protected function premiumProcurementPages(): array
    {
        return [
            'rfq' => [
                'title' => 'RFQ & Facility Services Quotation Support | PSFM Saudi Arabia',
                'description' => 'Submit a structured RFQ for facility management, manpower supply, cleaning, HVAC, MEP, civil works, and maintenance support in Saudi Arabia.',
                'h1' => 'RFQ and quotation support for Saudi facility services.',
                'kicker' => 'Procurement ready',
                'lead' => 'PSFM helps procurement and operations teams turn service requirements into a clear quotation path covering scope, manpower, site conditions, schedule, supervision, commercial review, and turnkey IFM inclusions.',
                'primary_cta' => 'Submit RFQ',
                'secondary_cta' => 'Review Services',
                'sections' => [
                    ['title' => 'What to include in the RFQ', 'body' => 'Share site city, facility type, service scope, headcount, shift timing, duration, site access, material expectations, remote-site logistics, and any tender documents or BOQ files.'],
                    ['title' => 'Turnkey IFM inclusions', 'body' => 'State clearly whether the requirement is manpower-only or all-inclusive IFM, including pest control, actual monthly HVAC preventive maintenance, contingency services, equipment, consumables, transport, accommodation, meals, permits, and demobilization.'],
                    ['title' => 'How PSFM reviews the request', 'body' => 'The team reviews operational fit, manpower readiness, technical requirements, safety access, timing, logistics, contingency assumptions, and quotation exclusions before confirming the next step.'],
                    ['title' => 'Best-fit service lines', 'body' => 'Facility management, manpower supply, cleaning, housekeeping, pest control within IFM scope, HVAC PPM, MEP, electrical, plumbing, civil works, and project support can be reviewed from one corporate enquiry route.'],
                ],
                'cards' => [
                    ['title' => 'Facility scope', 'body' => 'Service type, site location, operating hours, frequency, and required coverage.'],
                    ['title' => 'Manpower plan', 'body' => 'Roles, headcount, shift pattern, supervision level, replacement need, contingency coverage, and deployment timeline.'],
                    ['title' => 'Technical and soft services', 'body' => 'Pest control, monthly HVAC preventive maintenance, MEP response, cleaning routines, consumables, tools, spare parts, and reporting expectations.'],
                    ['title' => 'Commercial clarity', 'body' => 'Quotation assumptions, exclusions, all-inclusive logistics, site-visit needs, documents, and follow-up contact path.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM review tender or BOQ documents?', 'answer' => 'Yes. PSFM can review tender, BOQ, site photos, and requirement documents before preparing a suitable response or quotation path.'],
                    ['question' => 'What should a turnkey IFM RFQ include?', 'answer' => 'A turnkey IFM RFQ should confirm whether pest control, actual monthly HVAC preventive maintenance, contingency services, equipment, consumables, and remote-site logistics are included or excluded before pricing.'],
                    ['question' => 'Is pricing confirmed immediately?', 'answer' => 'No. Pricing is confirmed after scope, location, manpower, timing, material, and site access review.'],
                ],
                'ar' => [
                    'title' => 'طلب عرض سعر لخدمات المرافق والقوى العاملة | PSFM السعودية',
                    'description' => 'قدّم طلب عرض سعر منظم لخدمات إدارة المرافق والقوى العاملة والتنظيف وHVAC وMEP والصيانة والدعم التشغيلي في السعودية.',
                    'keywords' => 'طلب عرض سعر إدارة مرافق, RFQ خدمات مرافق السعودية, توريد قوى عاملة السعودية, تنظيف تجاري السعودية, صيانة HVAC السعودية, PSFM',
                    'h1' => 'طلب عرض سعر لخدمات المرافق والتشغيل في السعودية.',
                    'kicker' => 'جاهزية المشتريات',
                    'lead' => 'تساعد PSFM فرق المشتريات والتشغيل على تحويل متطلبات الخدمة إلى مسار عرض سعر واضح يشمل النطاق والقوى العاملة وظروف الموقع والجدول والإشراف والمراجعة التجارية ومكونات IFM المتكاملة.',
                    'primary_cta' => 'إرسال طلب عرض سعر',
                    'secondary_cta' => 'مراجعة الخدمات',
                    'review_panel_title' => 'ما الذي تراجعه PSFM أولاً',
                    'review_panel_items' => [
                        'المدينة ونوع المنشأة وسهولة الدخول وجدول التشغيل.',
                        'نطاق الخدمة ومستوى القوى العاملة والمتطلبات الفنية واحتياج الإشراف.',
                        'مكافحة الحشرات وصيانة HVAC الشهرية الفعلية والطوارئ والمعدات والمستهلكات ولوجستيات الموقع البعيد.',
                        'افتراضات عرض السعر والمرفقات والجدول الزمني وبيانات المتابعة.',
                    ],
                    'faq_title' => 'أسئلة قبل طلب الدعم',
                    'sections' => [
                        ['title' => 'ما الذي يجب تضمينه في طلب العرض', 'body' => 'شارك المدينة ونوع المنشأة ونطاق الخدمة وعدد العمالة وساعات العمل والمدة والدخول للموقع وتوقعات المواد ولوجستيات الموقع البعيد وأي ملفات مناقصة أو BOQ.'],
                        ['title' => 'مكونات IFM المتكاملة', 'body' => 'وضح هل الطلب عمالة فقط أم عرض شامل يتضمن مكافحة الحشرات وصيانة HVAC الشهرية الفعلية وخدمات الطوارئ والمعدات والمستهلكات والنقل والسكن والوجبات والتصاريح وإنهاء الحشد.'],
                        ['title' => 'كيف تراجع PSFM الطلب', 'body' => 'يراجع الفريق الملاءمة التشغيلية وجاهزية القوى العاملة والمتطلبات الفنية والسلامة والتوقيت واللوجستيات وافتراضات الطوارئ والاستثناءات قبل تأكيد الخطوة التالية.'],
                        ['title' => 'الخدمات الأنسب للمراجعة', 'body' => 'يمكن مراجعة إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير ومكافحة الحشرات ضمن نطاق IFM وصيانة HVAC الشهرية وMEP والكهرباء والسباكة والأعمال المدنية ودعم المشاريع من مسار واحد.'],
                    ],
                    'cards' => [
                        ['title' => 'نطاق المنشأة', 'body' => 'نوع الخدمة وموقع العمل وساعات التشغيل وتكرار الخدمة والتغطية المطلوبة.'],
                        ['title' => 'خطة القوى العاملة', 'body' => 'الأدوار والعدد ونظام الورديات ومستوى الإشراف والبدائل وتغطية الطوارئ وجدول الحشد.'],
                        ['title' => 'خدمات فنية ومساندة', 'body' => 'مكافحة الحشرات وصيانة HVAC الشهرية واستجابة MEP وروتين التنظيف والمستهلكات والأدوات وقطع الغيار والتقارير.'],
                        ['title' => 'وضوح تجاري', 'body' => 'افتراضات السعر والاستثناءات واللوجستيات الشاملة واحتياج زيارة الموقع والمستندات ومسار المتابعة.'],
                    ],
                    'faqs' => [
                        ['question' => 'هل يمكن لـ PSFM مراجعة ملفات المناقصة أو BOQ؟', 'answer' => 'نعم. يمكن مراجعة ملفات المناقصة وBOQ وصور الموقع ومستندات المتطلبات قبل تجهيز مسار مناسب للرد أو عرض السعر.'],
                        ['question' => 'ما الذي يجب أن يتضمنه طلب IFM المتكامل؟', 'answer' => 'يجب توضيح هل تشمل المتطلبات مكافحة الحشرات وصيانة HVAC الشهرية الفعلية وخدمات الطوارئ والمعدات والمستهلكات ولوجستيات الموقع البعيد أو يتم استثناؤها قبل التسعير.'],
                        ['question' => 'هل يتم تأكيد السعر فوراً؟', 'answer' => 'لا. يتم تأكيد السعر بعد مراجعة النطاق والموقع والقوى العاملة والتوقيت والمواد والدخول للموقع.'],
                    ],
                ],
            ],
            'tenders' => [
                'title' => 'Tender Support for Facility Management and Manpower | PSFM',
                'description' => 'PSFM supports tender and procurement enquiries for facility management, manpower, cleaning, maintenance, MEP, and civil works across Saudi Arabia.',
                'h1' => 'Tender support for facility, manpower, and maintenance requirements.',
                'kicker' => 'Tender and bid enquiry',
                'lead' => 'Use this route when your company needs PSFM to review a tender package, service schedule, commercial requirement, or multi-site operational scope before proposal preparation.',
                'primary_cta' => 'Request Tender Review',
                'secondary_cta' => 'Vendor Registration',
                'sections' => [
                    ['title' => 'Tender inputs', 'body' => 'PSFM needs the service scope, site list, tender deadline, required documents, schedule of rates, manpower quantities, and compliance requirements.'],
                    ['title' => 'Review discipline', 'body' => 'Each tender is reviewed for operational feasibility, staffing, technical coordination, supervision, access, and commercial assumptions.'],
                    ['title' => 'Supplier route', 'body' => 'Suppliers and subcontractors should use vendor registration so PSFM can review capability separately from client tender requests.'],
                ],
                'cards' => [
                    ['title' => 'Multi-site scope', 'body' => 'Useful for portfolios, retail chains, hospitality sites, offices, and project locations.'],
                    ['title' => 'Service schedule', 'body' => 'Cleaning frequency, MEP response, staffing plan, and supervision expectations.'],
                    ['title' => 'Bid readiness', 'body' => 'Document checklist, deadline awareness, commercial assumptions, and clarification route.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM join every tender?', 'answer' => 'Tender participation depends on scope, location, timing, documentation, commercial fit, and operational readiness.'],
                    ['question' => 'Should suppliers use this page?', 'answer' => 'Suppliers should use vendor registration so their capability can be reviewed separately from client tender enquiries.'],
                ],
                'ar' => [
                    'title' => 'دعم المناقصات لإدارة المرافق والقوى العاملة | PSFM',
                    'description' => 'تدعم PSFM استفسارات المناقصات والمشتريات لإدارة المرافق والقوى العاملة والتنظيف والصيانة وMEP والأعمال المدنية في السعودية.',
                    'keywords' => 'دعم مناقصات إدارة مرافق, مناقصات قوى عاملة السعودية, تنظيف وصيانة السعودية, PSFM',
                    'h1' => 'دعم مناقصات متطلبات المرافق والقوى العاملة والصيانة.',
                    'kicker' => 'استفسار مناقصة وعطاء',
                    'lead' => 'استخدم هذه الصفحة عندما تحتاج شركتك إلى مراجعة PSFM لحزمة مناقصة أو جدول خدمة أو متطلب تجاري أو نطاق تشغيلي متعدد المواقع قبل إعداد العرض.',
                    'primary_cta' => 'طلب مراجعة مناقصة',
                    'secondary_cta' => 'تسجيل مورد',
                    'review_panel_title' => 'ما الذي تراجعه PSFM أولاً',
                    'review_panel_items' => [
                        'نطاق الخدمة وقائمة المواقع وموعد إغلاق المناقصة.',
                        'المستندات المطلوبة وجداول الأسعار وكميات القوى العاملة.',
                        'متطلبات الامتثال والجاهزية التشغيلية والافتراضات التجارية.',
                    ],
                    'faq_title' => 'أسئلة قبل طلب دعم المناقصة',
                    'sections' => [
                        ['title' => 'مدخلات المناقصة', 'body' => 'تحتاج PSFM إلى نطاق الخدمة وقائمة المواقع وموعد المناقصة والمستندات المطلوبة وجدول الأسعار وكميات العمالة ومتطلبات الامتثال.'],
                        ['title' => 'انضباط المراجعة', 'body' => 'تتم مراجعة كل مناقصة حسب الجدوى التشغيلية والتوظيف والتنسيق الفني والإشراف والدخول للموقع والافتراضات التجارية.'],
                        ['title' => 'مسار الموردين', 'body' => 'يجب على الموردين والمقاولين الفرعيين استخدام صفحة تسجيل الموردين حتى تتم مراجعة قدراتهم بشكل منفصل عن طلبات العملاء.'],
                    ],
                    'cards' => [
                        ['title' => 'نطاق متعدد المواقع', 'body' => 'مناسب للمحافظ العقارية وسلاسل التجزئة ومواقع الضيافة والمكاتب ومواقع المشاريع.'],
                        ['title' => 'جدول الخدمة', 'body' => 'تكرار التنظيف واستجابة MEP وخطة العمالة وتوقعات الإشراف.'],
                        ['title' => 'جاهزية العطاء', 'body' => 'قائمة المستندات والموعد النهائي والافتراضات التجارية ومسار الاستفسارات.'],
                    ],
                    'faqs' => [
                        ['question' => 'هل يمكن لـ PSFM المشاركة في كل مناقصة؟', 'answer' => 'تعتمد المشاركة على النطاق والموقع والتوقيت والمستندات والملاءمة التجارية والجاهزية التشغيلية.'],
                        ['question' => 'هل يجب على الموردين استخدام هذه الصفحة؟', 'answer' => 'يجب على الموردين استخدام تسجيل الموردين حتى تتم مراجعة قدراتهم بشكل منفصل عن طلبات العملاء.'],
                    ],
                ],
            ],
            'case-studies' => [
                'title' => 'PSFM Project Highlights and Service Proof | Saudi Arabia',
                'description' => 'Review PSFM service exposure for facility management, manpower supply, cleaning, maintenance, HVAC, MEP, and civil works in Saudi Arabia.',
                'h1' => 'Project highlights and service proof for Saudi procurement teams.',
                'kicker' => 'Verification-safe proof',
                'lead' => 'PSFM presents service exposure carefully, focusing on real operating capability, request types, site categories, and delivery process without unsupported client or partnership claims.',
                'primary_cta' => 'Request References',
                'secondary_cta' => 'View Projects',
                'sections' => [
                    ['title' => 'What proof means here', 'body' => 'Proof content should show service categories, operating environments, team readiness, and process quality without inventing ratings, certifications, or client approvals.'],
                    ['title' => 'How to request references', 'body' => 'Procurement teams can request relevant references after sharing company identity, service scope, city, and expected contract requirement.'],
                    ['title' => 'Best next step', 'body' => 'Use the contact route to request a quotation review, site discussion, or reference conversation linked to a specific service need.'],
                ],
                'cards' => [
                    ['title' => 'Facility operations', 'body' => 'Operational routines, site coordination, supervision, and quality follow-up.'],
                    ['title' => 'Workforce support', 'body' => 'Manpower planning, shift coverage, deployment readiness, and replacement review.'],
                    ['title' => 'Maintenance response', 'body' => 'HVAC, electrical, plumbing, MEP, civil repair, and project support coordination.'],
                ],
                'faqs' => [
                    ['question' => 'Does PSFM publish private client details?', 'answer' => 'No. References and client details should be shared only when appropriate and approved for the specific procurement discussion.'],
                    ['question' => 'Can a buyer request project examples?', 'answer' => 'Yes. Buyers can request relevant examples after sharing the service category, city, site type, and procurement requirement.'],
                ],
                'ar' => [
                    'title' => 'نماذج أعمال PSFM وإثبات الخدمة | السعودية',
                    'description' => 'استعرض قدرة PSFM في إدارة المرافق والقوى العاملة والتنظيف والصيانة وHVAC وMEP والأعمال المدنية داخل السعودية.',
                    'keywords' => 'نماذج أعمال PSFM, إدارة مرافق السعودية, إثبات خدمة, قوى عاملة وتنظيف وصيانة',
                    'h1' => 'نماذج أعمال وإثبات خدمة لفرق المشتريات في السعودية.',
                    'kicker' => 'إثبات آمن وقابل للتحقق',
                    'lead' => 'تعرض PSFM قدرة الخدمة بعناية من خلال فئات العمل وبيئات التشغيل وأنواع الطلبات وجودة العملية دون ادعاءات غير موثقة عن العملاء أو الشراكات.',
                    'primary_cta' => 'طلب مراجع',
                    'secondary_cta' => 'عرض المشاريع',
                    'review_panel_title' => 'ما الذي تراجعه PSFM أولاً',
                    'review_panel_items' => [
                        'فئة الخدمة والمدينة ونوع الموقع واحتياج المشتريات.',
                        'مدى ملاءمة المثال أو المرجع لنطاق الخدمة المطلوب.',
                        'حماية تفاصيل العملاء والبيانات الخاصة عند مشاركة المراجع.',
                    ],
                    'faq_title' => 'أسئلة قبل طلب المراجع',
                    'sections' => [
                        ['title' => 'معنى إثبات الخدمة هنا', 'body' => 'يجب أن يوضح المحتوى فئات الخدمة وبيئات التشغيل وجاهزية الفريق وجودة العملية دون اختراع تقييمات أو شهادات أو موافقات عملاء.'],
                        ['title' => 'كيفية طلب المراجع', 'body' => 'يمكن لفرق المشتريات طلب مراجع مناسبة بعد مشاركة هوية الشركة ونطاق الخدمة والمدينة ومتطلبات العقد المتوقعة.'],
                        ['title' => 'أفضل خطوة تالية', 'body' => 'استخدم صفحة التواصل لطلب مراجعة عرض سعر أو مناقشة موقع أو محادثة مرجعية مرتبطة باحتياج خدمة محدد.'],
                    ],
                    'cards' => [
                        ['title' => 'تشغيل المرافق', 'body' => 'الروتين التشغيلي وتنسيق الموقع والإشراف ومتابعة الجودة.'],
                        ['title' => 'دعم القوى العاملة', 'body' => 'تخطيط القوى العاملة وتغطية الورديات وجاهزية الحشد ومراجعة البدائل.'],
                        ['title' => 'استجابة الصيانة', 'body' => 'تنسيق HVAC والكهرباء والسباكة وMEP والإصلاحات المدنية ودعم المشاريع.'],
                    ],
                    'faqs' => [
                        ['question' => 'هل تنشر PSFM تفاصيل عملاء خاصة؟', 'answer' => 'لا. يجب مشاركة المراجع وتفاصيل العملاء فقط عندما يكون ذلك مناسباً وموافقاً عليه لمناقشة المشتريات المحددة.'],
                        ['question' => 'هل يمكن للمشتري طلب أمثلة مشاريع؟', 'answer' => 'نعم. يمكن طلب أمثلة مناسبة بعد مشاركة فئة الخدمة والمدينة ونوع الموقع ومتطلبات المشتريات.'],
                    ],
                ],
            ],
        ];
    }

    protected function premiumIndustryPages(): array
    {
        return [
            'corporate-offices' => [
                'title' => 'Corporate Office Facility Management Services | PSFM Saudi Arabia',
                'description' => 'Facility management, cleaning, pantry, housekeeping, maintenance, and manpower support for corporate offices in Saudi Arabia.',
                'h1' => 'Corporate office facility support for Saudi business operations.',
                'kicker' => 'Office environments',
                'lead' => 'PSFM supports offices, headquarters, admin spaces, and mixed-use commercial workplaces with cleaning, housekeeping, pantry support, maintenance coordination, and supervised manpower.',
                'primary_cta' => 'Request Office Proposal',
                'secondary_cta' => 'Explore Services',
                'sections' => [
                    ['title' => 'Office service scope', 'body' => 'Daily cleaning, washroom care, pantry support, reception presentation, MEP response, handyman work, and monthly facility support can be reviewed.'],
                    ['title' => 'Procurement inputs', 'body' => 'Share office size, staff count, working hours, cleaning frequency, maintenance expectations, and contract duration.'],
                ],
                'cards' => [
                    ['title' => 'Presentation standard', 'body' => 'Reception, meeting rooms, workstations, washrooms, pantry, and common areas.'],
                    ['title' => 'Support team', 'body' => 'Cleaners, office boys, helpers, technicians, electricians, plumbers, and supervisors.'],
                    ['title' => 'Response planning', 'body' => 'Planned routines, issue reporting, urgent maintenance intake, and site follow-up.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM support monthly office contracts?', 'answer' => 'Yes. Monthly office support can be reviewed after scope, location, frequency, manpower, and timing are confirmed.'],
                ],
            ],
            'hospitality' => [
                'title' => 'Hospitality Facility Support Services | PSFM Saudi Arabia',
                'description' => 'Housekeeping, cleaning, maintenance, manpower, and facility support for hotels, serviced apartments, and hospitality spaces.',
                'h1' => 'Hospitality support for guest-facing Saudi facilities.',
                'kicker' => 'Hotels and serviced spaces',
                'lead' => 'PSFM reviews housekeeping, cleaning, maintenance, manpower, and site support requirements for hotels, serviced apartments, accommodation sites, and hospitality environments.',
                'primary_cta' => 'Request Hospitality Support',
                'secondary_cta' => 'Explore Services',
                'sections' => [
                    ['title' => 'Hospitality scope', 'body' => 'Guest-facing cleaning, room support, common area presentation, laundry coordination, MEP readiness, and manpower coverage can be reviewed.'],
                    ['title' => 'Operational review', 'body' => 'PSFM reviews service timing, guest impact, supervision, access, quality checks, and escalation needs before proposal.'],
                ],
                'cards' => [
                    ['title' => 'Housekeeping routines', 'body' => 'Rooms, corridors, washrooms, public areas, and presentation-sensitive spaces.'],
                    ['title' => 'Technical readiness', 'body' => 'AC, electrical, plumbing, and minor maintenance response planning.'],
                    ['title' => 'Manpower coverage', 'body' => 'Shift planning, supervisors, cleaners, housekeepers, helpers, and technical roles.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM review hotel housekeeping requests?', 'answer' => 'Yes. Hotel and hospitality housekeeping requests can be reviewed by room count, shift, frequency, standard, and location.'],
                ],
            ],
            'retail' => [
                'title' => 'Retail Cleaning and Maintenance Services | PSFM Saudi Arabia',
                'description' => 'Cleaning, maintenance, manpower, and facility support for Saudi retail stores, showrooms, malls, and customer-facing sites that need reliable operations.',
                'h1' => 'Retail cleaning and maintenance support for customer-facing sites.',
                'kicker' => 'Retail and showroom operations',
                'lead' => 'PSFM supports retail stores, showrooms, mall units, display areas, and back-of-house spaces with cleaning, glass care, maintenance, manpower, and presentation-focused routines.',
                'primary_cta' => 'Request Retail Support',
                'secondary_cta' => 'Explore Services',
                'sections' => [
                    ['title' => 'Retail scope', 'body' => 'Daily cleaning, glass/shopfront cleaning, display area readiness, washroom support, electrical/plumbing checks, and handyman tasks can be reviewed.'],
                    ['title' => 'Request details', 'body' => 'Share brand/site type, opening hours, preferred service window, floor area, cleaning frequency, and maintenance concerns.'],
                ],
                'cards' => [
                    ['title' => 'Store presentation', 'body' => 'Shopfront, glass, entrance, displays, floor care, and customer path cleanliness.'],
                    ['title' => 'After-hours service', 'body' => 'Service timing can be reviewed around operating hours and access conditions.'],
                    ['title' => 'Issue response', 'body' => 'Minor maintenance, electrical, plumbing, fitting, and handyman support intake.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM support retail chains?', 'answer' => 'Multi-site retail requests can be reviewed after store list, scope, timing, and commercial requirements are shared.'],
                ],
            ],
            'industrial' => [
                'title' => 'Industrial Facility and Manpower Support | PSFM Saudi Arabia',
                'description' => 'Manpower, cleaning, maintenance, MEP, logistics, and site support for industrial facilities and project locations in Saudi Arabia.',
                'h1' => 'Industrial facility support for active Saudi sites.',
                'kicker' => 'Industrial and project sites',
                'lead' => 'PSFM reviews industrial cleaning, manpower, MEP, maintenance, loading support, warehouse support, and project-site requirements with attention to access, supervision, and safe coordination.',
                'primary_cta' => 'Request Industrial Support',
                'secondary_cta' => 'Explore Services',
                'sections' => [
                    ['title' => 'Industrial scope', 'body' => 'Warehouse manpower, loading/unloading, technical helpers, maintenance response, industrial cleaning, and project support can be reviewed.'],
                    ['title' => 'Site readiness', 'body' => 'Requirements should include city, site access, safety rules, shift timing, quantity, supervision, and duration.'],
                ],
                'cards' => [
                    ['title' => 'Workforce planning', 'body' => 'Helpers, cleaners, technicians, warehouse support, logistics staff, and supervisors.'],
                    ['title' => 'Maintenance support', 'body' => 'Electrical, plumbing, MEP, HVAC, minor repair, and service coordination.'],
                    ['title' => 'Project readiness', 'body' => 'Access, PPE expectations, operating hours, reporting, and mobilization assumptions.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM support industrial manpower requests?', 'answer' => 'Yes. Industrial manpower requests can be reviewed by role, quantity, shift, location, duration, and supervision need.'],
                ],
            ],
            'residential-compounds' => [
                'title' => 'Residential Compound Facility Management | PSFM Saudi Arabia',
                'description' => 'Cleaning, housekeeping, maintenance, manpower, HVAC, plumbing, electrical, and facility support for residential compounds.',
                'h1' => 'Residential compound facility support for managed properties.',
                'kicker' => 'Compounds and managed residences',
                'lead' => 'PSFM reviews cleaning, housekeeping, maintenance, manpower, AC/HVAC, plumbing, electrical, and common-area support for residential compounds and managed housing sites.',
                'primary_cta' => 'Request Compound Support',
                'secondary_cta' => 'Explore Services',
                'sections' => [
                    ['title' => 'Compound scope', 'body' => 'Common-area cleaning, washroom care, maintenance response, landscaping support, technical issues, and manpower routines can be reviewed.'],
                    ['title' => 'Operational inputs', 'body' => 'Share unit count, common areas, service frequency, maintenance scope, access rules, and contract duration.'],
                ],
                'cards' => [
                    ['title' => 'Common areas', 'body' => 'Lobbies, corridors, washrooms, parking areas, outdoor paths, and amenity zones.'],
                    ['title' => 'Technical support', 'body' => 'AC, plumbing, electrical, handyman, and minor repair requirements.'],
                    ['title' => 'Resident comfort', 'body' => 'Routine clarity, response path, supervision, and issue follow-up.'],
                ],
                'faqs' => [
                    ['question' => 'Can PSFM review residential compound contracts?', 'answer' => 'Yes. Compound contracts can be reviewed after site details, service frequency, maintenance scope, and manpower needs are clear.'],
                ],
            ],
        ];
    }

    public function frontend_Contact_Index()
    {

        $websiteInFo = WebsiteInfo::first();
        return view('frontend.pages.contact', compact(
            'websiteInFo'
        ));
    }

    public function frontend_Contact_Index_DB(Request $request, LeadSecurityService $securityService)
    {
        if ($request->filled('_psfm_company_website')) {
            return redirect()->back()->with('success_message', 'Your form has been submitted successfully.');
        }

        $securityService->ensureRequestAllowed($request, 'contact_form_submit');

        $rateLimitKey = 'psfm-contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            return redirect()->back()
                ->withInput($request->except(['attachment', '_psfm_company_website']))
                ->with('error_message', 'Too many enquiries were submitted. Please wait a few minutes and try again.');
        }

        RateLimiter::hit($rateLimitKey, 600);
        $recaptcha = $securityService->verifyRecaptcha($request, 'psfm_contact_submit');

        $activeServiceSlugs = Service::publiclyVisible()->pluck('slug')->all();
        $allowedReasons = collect(config('psfm.homepage.core_service_pillars', []))
            ->pluck('title')
            ->merge([
                'Integrated Facility Management (IFM)',
                'Facility Management',
                'Manpower Supply',
                'Recruitment & Workforce Supply Services',
                'Housekeeping Services',
                'Cleaning Services',
                'Carpet & Upholstery Cleaning Services',
                'Building Maintenance',
                'Civil Works',
                'Plumbing Services',
                'Electrical Services',
                'AC/HVAC Maintenance',
                'Contracting Solutions',
                'Industrial Support Services',
                'Heavy Equipment Support Services',
                'Loading & Unloading Labour',
                'Warehouse & Logistics Manpower',
                'Event Support & Manpower Services',
                'Uniform Supply & Workwear Solutions',
                'Other',
            ])
            ->unique()
            ->values()
            ->all();

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::looksLikeName($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid name or company name.');
                }
            }],
            'email' => ['required', 'email:rfc,dns', 'max:255', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::isDisposableOrFakeEmail($value)) {
                    $fail('Please enter a valid business or personal email address.');
                }
            }],
            'phone' => ['required', 'string', 'max:50', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::isValidPhone($value)) {
                    $fail('Please enter a valid Saudi or international phone number.');
                }
            }],
            'service_market' => ['required', Rule::in(LeadMarket::allowedKeys())],
            'company_name' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                if ($value && (!PublicFormSecurity::looksLikeName($value) || PublicFormSecurity::isKeyboardJunk($value))) {
                    $fail('Please enter a valid company name.');
                }
            }],
            'address' => ['required', 'string', 'min:3', 'max:255', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid city or site location.');
                }
            }],
            'purpose' => ['required', Rule::in(['quotation', 'site-visit', 'service-support', 'general-enquiry'])],
            'reason' => ['required', Rule::in($allowedReasons)],
            'site_type' => 'nullable|string|max:120',
            'manpower_quantity' => 'nullable|integer|min:1|max:100000',
            'ifm_scope_details' => 'nullable|string|max:1500',
            'preferred_start_date' => 'nullable|date',
            'contract_duration' => 'nullable|string|max:120',
            'urgency' => 'nullable|string|max:120',
            'engagement_type' => ['required', Rule::in(['Monthly Contract', 'One-Time Service', 'Project-Based'])],
            'messages' => ['required', 'string', 'min:15', 'max:3000', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter useful enquiry details without links or repeated junk text.');
                }
            }],
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:10240',
            'source_page' => 'nullable|string|max:255',
            'service_slug' => ['nullable', 'string', 'max:255', Rule::in($activeServiceSlugs)],
            '_psfm_company_website' => ['nullable', 'prohibited'],
        ], [
            '_psfm_company_website.prohibited' => 'Unable to submit this request. Please refresh the page and try again.',
            'messages.required' => 'Please describe your service requirement.',
        ]);

        $normalizedPhone = PublicFormSecurity::normalizePhone($validatedData['phone']);
        $normalizedEmail = strtolower($validatedData['email']);
        $leadAssessment = $securityService->assess($request, [
            'name' => $validatedData['name'] ?? '',
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
            'address' => $validatedData['address'] ?? '',
            'reason' => $validatedData['reason'] ?? '',
            'message' => $validatedData['messages'] ?? '',
            'source_page' => $validatedData['source_page'] ?? '',
        ], null, 'contact_form_security', $recaptcha);
        $marketClassification = LeadMarket::classify(
            $validatedData['service_market'] ?? null,
            $validatedData['address'] ?? null,
            $normalizedPhone
        );

        if (!$marketClassification['allowed']) {
            return redirect()->back()
                ->withInput($request->except(['attachment', '_psfm_company_website']))
                ->with('error_message', LeadMarket::rejectionMessage(app()->getLocale()));
        }

        $recentDuplicate = Contact::where(function ($query) use ($normalizedEmail, $normalizedPhone) {
            $query->where('email', $normalizedEmail)
                ->orWhere('phone', $normalizedPhone);
        })->where('created_at', '>=', now()->subMinutes(15))->exists();

        if ($recentDuplicate) {
            return redirect()->back()
                ->withInput($request->except(['attachment', '_psfm_company_website']))
                ->with('error_message', 'A similar enquiry was submitted recently. Please wait a few minutes before sending another request.');
        }

        if ($file = $request->file('attachment')) {
            $filePath = 'media/contact/';
            $fileName = PublicFormSecurity::safeUploadName($file->getClientOriginalName(), 'contact', $file->getClientOriginalExtension());
            $file->move($filePath, $fileName);
        }

        // Save the data to the database
        $contactForm = new Contact();
        $contactForm->name = $validatedData['name'] ?? null;
        $contactForm->email = $normalizedEmail;
        $contactForm->phone = $normalizedPhone;
        $contactForm->address = $validatedData['address'] ?? null;
        $contactForm->purpose = $validatedData['purpose'] ?? null;
        $contactForm->reason = $validatedData['reason'] ?? null;
        $contactForm->inquiry_category = $this->contactInquiryCategory($validatedData);
        $contactForm->source_page = $validatedData['source_page'] ?? url()->previous();
        $contactForm->service_slug = $validatedData['service_slug'] ?? null;
        $contactForm->spam_status = $leadAssessment['spam_status'];
        $contactForm->status = ($leadAssessment['hold'] ?? false)
            ? LeadStatus::CONTACT_SPAM
            : LeadStatus::CONTACT_PENDING;
        $contactForm->submitted_context = json_encode([
            'company_name' => $validatedData['company_name'] ?? null,
            'service_market' => $marketClassification['market'] ?? null,
            'market_label' => $marketClassification['label'] ?? null,
            'market_classification' => $marketClassification['classification'] ?? null,
            'site_type' => $validatedData['site_type'] ?? null,
            'manpower_quantity' => $validatedData['manpower_quantity'] ?? null,
            'ifm_scope_details' => $validatedData['ifm_scope_details'] ?? null,
            'preferred_start_date' => $validatedData['preferred_start_date'] ?? null,
            'contract_duration' => $validatedData['contract_duration'] ?? null,
            'urgency' => $validatedData['urgency'] ?? null,
            'engagement_type' => $validatedData['engagement_type'] ?? null,
            'lead_security_score' => $leadAssessment['score'] ?? 0,
            'lead_security_hold' => $leadAssessment['hold'] ?? false,
            'lead_security_reasons' => $leadAssessment['reasons'] ?? [],
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ], JSON_UNESCAPED_UNICODE);
        $contactForm->messages = collect([
            'Company Name: ' . ($validatedData['company_name'] ?? 'Not provided'),
            'Service Market: ' . ($marketClassification['label'] ?? 'Not provided'),
            'City / Site Location: ' . ($validatedData['address'] ?? 'Not provided'),
            'Required Service: ' . ($validatedData['reason'] ?? 'Not provided'),
            'Site / Facility Type: ' . ($validatedData['site_type'] ?? 'Not provided'),
            'Inquiry Category: ' . ($contactForm->inquiry_category ?? 'Not provided'),
            'Required Manpower Quantity: ' . ($validatedData['manpower_quantity'] ?? 'Not provided'),
            'Turnkey IFM Scope Details: ' . ($validatedData['ifm_scope_details'] ?? 'Not provided'),
            'Preferred Start Date: ' . ($validatedData['preferred_start_date'] ?? 'Not provided'),
            'Contract Duration: ' . ($validatedData['contract_duration'] ?? 'Not provided'),
            'Urgency / Tender Timeline: ' . ($validatedData['urgency'] ?? 'Not provided'),
            'Service Type: ' . ($validatedData['engagement_type'] ?? 'Not provided'),
            'Message: ' . ($validatedData['messages'] ?? 'Not provided'),
        ])->implode("\n");
        $contactForm->attachment = $fileName ?? null;
        $contactForm->save();

        if (!($leadAssessment['hold'] ?? false)) {
            PsfmNotificationMailer::notifyContact($contactForm);
        }

        app(LeadCaptureService::class)->captureContact($contactForm, $request, $validatedData);

        // Return success response or redirect
        return redirect()->back()->with('success_message', 'Your form has been submitted successfully.');
    }

    public function frontend_Faqs_Index()
    {
        # Faqs Data
        $faqs = Faq::where('status', 1)->get()->reject(function ($faq) {
            return $this->containsHiddenPublicTerm($faq->title)
                || $this->containsHiddenPublicTerm($faq->description);
        })->map(function ($faq) {
            $faq->title = $this->normalizeLegacyContactCopy($faq->title);
            $faq->description = $this->normalizeLegacyContactCopy($faq->description);

            return $faq;
        })->values();

        return view('frontend.pages.faqs', compact(
            'faqs'
        ));
    }

    public function frontend_PrivacyPolicy_Index()
    {
        # First Data
        $privacyPolicy = PrivacyPolicy::first();

        # Increment the views count
        $privacyPolicy?->increment('views');
        $privacyPolicy = $privacyPolicy ?: (object) ['description' => null];
        $privacyPolicy->description = $this->policyContent('privacy', $privacyPolicy->description);

        return view('frontend.pages.privacy-policy', compact(
            'privacyPolicy'
        ));
    }

    public function frontend_PaymentPolicy_Index()
    {
        # First Data
        $paymentPolicy = PaymentPolicy::first();

        # Increment the views count
        $paymentPolicy?->increment('views');
        $paymentPolicy = $paymentPolicy ?: (object) ['description' => null];
        $paymentPolicy->description = $this->policyContent('payment', $paymentPolicy->description);

        return view('frontend.pages.payment-policy', compact(
            'paymentPolicy'
        ));
    }

    public function frontend_Terms_Conditions_Index()
    {
        # First Data
        $termsCondition = TermsCondition::first();

        # Increment the views count
        $termsCondition?->increment('views');
        $termsCondition = $termsCondition ?: (object) ['description' => null];
        $termsCondition->description = $this->policyContent('terms', $termsCondition->description);

        return view('frontend.pages.terms-conditions', compact(
            'termsCondition'
        ));
    }

    public function frontend_Teams_Index()
    {
        # First Data
        $teams = Team::paginate(20);
        return view('frontend.pages.team', compact(
            'teams'
        ));
    }

    public function frontend_clients_Index()
    {
        # First Data
        $clients = Client::where('status', 1)->latest('id')->paginate(48);
        $clientMediaFiles = collect(\Illuminate\Support\Facades\File::isDirectory(base_path('media/client'))
            ? \Illuminate\Support\Facades\File::files(base_path('media/client'))
            : [])->map(fn ($file) => $file->getFilename());
        $clients->getCollection()->transform(function ($client) use ($clientMediaFiles) {
            $safeFilename = PublicMedia::safeFilename($client->image);
            $pathInfo = pathinfo($safeFilename ?? '');
            $webpFilename = ($pathInfo['filename'] ?? '') ? $pathInfo['filename'] . '.webp' : null;
            $preferredFilename = $webpFilename && ($pathInfo['extension'] ?? '') !== 'webp' && $clientMediaFiles->contains($webpFilename)
                ? $webpFilename
                : $safeFilename;

            $client->logo_url = $preferredFilename && $clientMediaFiles->contains($preferredFilename)
                ? $this->publicMediaAssetUrl('/media/client/' . PublicMedia::safeFilename($preferredFilename))
                : null;

            return $client;
        });

        return view('frontend.pages.clients', compact(
            'clients'
        ));
    }

    private function publicMediaAssetUrl(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $host = request()->getHost();

        if (Str::endsWith($host, '.premium-sa.com') && !in_array($host, ['www.premium-sa.com'], true)) {
            return 'https://www.premium-sa.com' . $path;
        }

        return asset($path);
    }

    public function frontend_reviews_Index()
    {
        $reviews = Review::where('status', 1)->latest('id')->paginate(20);
        $googleBusinessProfileUrl = config('psfm.reputation.google_business_profile_url');
        $googleReviewRequestUrl = config('psfm.reputation.google_review_request_url') ?: $googleBusinessProfileUrl;

        return view('frontend.pages.reviews', compact(
            'reviews',
            'googleBusinessProfileUrl',
            'googleReviewRequestUrl'
        ));
    }
}
