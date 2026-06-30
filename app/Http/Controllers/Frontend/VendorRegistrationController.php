<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Models\VendorRegistration;
use App\Models\WebsiteInfo;
use App\Support\LeadCaptureService;
use App\Support\LeadSecurityService;
use App\Support\PublicFormSecurity;
use App\Support\PsfmNotificationMailer;
use App\Support\PsfmSubmissionQuality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File as FileFacade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;

class VendorRegistrationController extends Controller
{
    public function create()
    {
        $websiteInfo = WebsiteInfo::first();
        $supplierCategories = VendorRegistration::supplierCategories();
        $vendorSections = PageSection::activeFor('vendors_registration');

        if ($vendorSections->isEmpty()) {
            $vendorSections = PageSection::activeFor('vendors');
        }

        return view('frontend.pages.vendors-registration', compact(
            'websiteInfo',
            'supplierCategories',
            'vendorSections',
        ));
    }

    public function store(Request $request, LeadSecurityService $securityService)
    {
        if ($request->filled('_psfm_vendor_website')) {
            return redirect()->back()->with('success_message', 'Your vendor registration has been submitted successfully.');
        }

        $securityService->ensureRequestAllowed($request, 'vendor_registration_submit');

        $rateKey = 'vendor-registration:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 4)) {
            $seconds = RateLimiter::availableIn($rateKey);
            throw ValidationException::withMessages([
                'vendor' => "Too many vendor registrations were submitted. Please try again in {$seconds} seconds.",
            ]);
        }
        RateLimiter::hit($rateKey, 3600);
        $recaptcha = $securityService->verifyRecaptcha($request, 'psfm_vendor_registration_submit');

        $supplierCategories = VendorRegistration::supplierCategories();
        $documentRules = fn () => ['nullable', File::types(['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'])->max(5 * 1024)];
        $requiredDocumentRules = fn () => ['required', File::types(['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'])->max(5 * 1024)];
        $documentFields = VendorRegistration::fileFields();

        $validated = $request->validate([
            '_psfm_vendor_website' => ['nullable', 'prohibited'],
            'source_page' => ['nullable', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'min:2', 'max:180', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::looksLikeName($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid company name.');
                }
            }],
            'contact_person' => ['required', 'string', 'min:3', 'max:120', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::looksLikeName($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid contact person name.');
                }
            }],
            'email' => ['required', 'email:rfc,dns', 'max:150', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::isDisposableOrFakeEmail($value)) {
                    $fail('Please enter a valid business email address.');
                }
            }],
            'phone' => ['required', 'string', 'max:50', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::isValidPhone($value)) {
                    $fail('Please enter a valid Saudi or international phone number.');
                }
            }],
            'city' => ['required', 'string', 'min:3', 'max:150', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid city or operating location.');
                }
            }],
            'supplier_category' => ['required', Rule::in($supplierCategories)],
            'service_scope' => ['required', 'string', 'min:10', 'max:1500', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a useful vendor service or material scope.');
                }
            }],
            'message' => ['required', 'string', 'min:20', 'max:2500', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter useful registration details without repeated junk text.');
                }
            }],
            'cr_number' => ['nullable', 'string', 'max:80'],
            'vat_number' => ['nullable', 'string', 'max:80'],
            'website' => ['nullable', 'url', 'max:255'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:100'],
            'team_size' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'coverage_cities' => ['nullable', 'string', 'max:1000'],
            'company_profile_file' => $requiredDocumentRules(),
            'cr_certificate_file' => $requiredDocumentRules(),
            'bank_account_file' => $requiredDocumentRules(),
            'saudization_certificate_file' => $requiredDocumentRules(),
            'owner_id_file' => $requiredDocumentRules(),
            'vat_certificate_file' => $documentRules(),
        ], [
            '_psfm_vendor_website.prohibited' => 'Unable to submit this vendor registration. Please refresh the page and try again.',
            'company_profile_file.required' => __('site.vendor_registration.validation.company_profile_required'),
            'company_profile_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'company_profile_file.max' => __('site.vendor_registration.validation.file_size'),
            'cr_certificate_file.required' => __('site.vendor_registration.validation.cr_certificate_required'),
            'cr_certificate_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'cr_certificate_file.max' => __('site.vendor_registration.validation.file_size'),
            'bank_account_file.required' => __('site.vendor_registration.validation.bank_account_required'),
            'bank_account_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'bank_account_file.max' => __('site.vendor_registration.validation.file_size'),
            'saudization_certificate_file.required' => __('site.vendor_registration.validation.saudization_certificate_required'),
            'saudization_certificate_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'saudization_certificate_file.max' => __('site.vendor_registration.validation.file_size'),
            'owner_id_file.required' => __('site.vendor_registration.validation.owner_id_required'),
            'owner_id_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'owner_id_file.max' => __('site.vendor_registration.validation.file_size'),
            'vat_certificate_file.mimes' => __('site.vendor_registration.validation.file_type'),
            'vat_certificate_file.max' => __('site.vendor_registration.validation.file_size'),
        ], [
            'company_profile_file' => $documentFields['company_profile_file'],
            'cr_certificate_file' => $documentFields['cr_certificate_file'],
            'bank_account_file' => $documentFields['bank_account_file'],
            'saudization_certificate_file' => $documentFields['saudization_certificate_file'],
            'owner_id_file' => $documentFields['owner_id_file'],
            'vat_certificate_file' => $documentFields['vat_certificate_file'],
        ]);

        $normalizedPhone = PublicFormSecurity::normalizePhone($validated['phone']);
        $normalizedEmail = strtolower($validated['email']);
        $companyName = trim($validated['company_name']);
        $leadAssessment = $securityService->assess($request, [
            'name' => $validated['contact_person'] ?? '',
            'company_name' => $companyName,
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
            'address' => $validated['city'] ?? '',
            'reason' => $validated['supplier_category'] ?? '',
            'message' => collect([$validated['service_scope'] ?? '', $validated['message'] ?? ''])->implode("\n"),
            'source_page' => $validated['source_page'] ?? '',
        ], null, 'vendor_registration_security', $recaptcha);

        $recentDuplicate = VendorRegistration::where(function ($query) use ($normalizedEmail, $normalizedPhone, $companyName) {
            $query->where('email', $normalizedEmail)
                ->orWhere('phone', $normalizedPhone)
                ->orWhere('company_name', $companyName);
        })->where('created_at', '>=', now()->subDay())->exists();

        if ($recentDuplicate) {
            return redirect()->back()
                ->withInput($request->except(array_merge(array_keys(VendorRegistration::fileFields()), ['_psfm_vendor_website'])))
                ->with('error_message', 'A similar vendor registration was submitted recently. Please wait before sending another registration.');
        }

        $uploadedFiles = [];
        $uploadPath = 'media/vendor-registration/';
        FileFacade::ensureDirectoryExists($uploadPath);

        foreach (VendorRegistration::fileFields() as $field => $label) {
            if ($file = $request->file($field)) {
                $uploadedFiles[$field] = PublicFormSecurity::safeUploadName(
                    $file->getClientOriginalName(),
                    'vendor-' . Str::slug($companyName) . '-' . Str::slug($label),
                    $file->getClientOriginalExtension()
                );
                $file->move($uploadPath, $uploadedFiles[$field]);
            }
        }

        $quality = PsfmSubmissionQuality::vendorRegistration($validated, $uploadedFiles, $leadAssessment);

        $registrationPayload = [
            'company_name' => $companyName,
            'contact_person' => $validated['contact_person'],
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
            'city' => $validated['city'],
            'supplier_category' => $validated['supplier_category'],
            'service_scope' => $validated['service_scope'],
            'message' => $validated['message'],
            'cr_number' => $validated['cr_number'] ?? null,
            'vat_number' => $validated['vat_number'] ?? null,
            'website' => $validated['website'] ?? null,
            'years_experience' => $validated['years_experience'] ?? null,
            'team_size' => $validated['team_size'] ?? null,
            'coverage_cities' => $validated['coverage_cities'] ?? null,
            'company_profile_file' => $uploadedFiles['company_profile_file'] ?? null,
            'cr_certificate_file' => $uploadedFiles['cr_certificate_file'] ?? null,
            'bank_account_file' => $uploadedFiles['bank_account_file'] ?? null,
            'saudization_certificate_file' => $uploadedFiles['saudization_certificate_file'] ?? null,
            'owner_id_file' => $uploadedFiles['owner_id_file'] ?? null,
            'vat_certificate_file' => $uploadedFiles['vat_certificate_file'] ?? null,
            'status' => ($leadAssessment['hold'] ?? false) ? VendorRegistration::STATUS_SPAM : VendorRegistration::STATUS_NEW,
            'source_page' => $validated['source_page'] ?? url()->previous(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'submitted_context' => [
                'locale' => app()->getLocale(),
                'submitted_from' => url()->current(),
                'lead_security_score' => $leadAssessment['score'] ?? 0,
                'lead_security_hold' => $leadAssessment['hold'] ?? false,
                'lead_security_reasons' => $leadAssessment['reasons'] ?? [],
            ],
        ];

        if (Schema::hasColumn('vendor_registrations', 'supplier_score')) {
            $registrationPayload['supplier_score'] = $quality['score'];
        }
        if (Schema::hasColumn('vendor_registrations', 'review_checklist')) {
            $registrationPayload['review_checklist'] = $quality['checklist'];
        }
        if (Schema::hasColumn('vendor_registrations', 'validation_score')) {
            $registrationPayload['validation_score'] = $quality['score'];
        }
        if (Schema::hasColumn('vendor_registrations', 'validation_flags')) {
            $registrationPayload['validation_flags'] = $quality['flags'];
        }
        if (Schema::hasColumn('vendor_registrations', 'activity_history')) {
            $registrationPayload['activity_history'] = [[
                'type' => 'created',
                'title' => 'Vendor registration submitted',
                'description' => 'Public supplier registration captured for admin review.',
                'metadata' => ['quality_score' => $quality['score']],
                'admin_id' => null,
                'created_at' => now()->toDateTimeString(),
            ]];
        }

        $vendorRegistration = VendorRegistration::create($registrationPayload);

        if (!($leadAssessment['hold'] ?? false)) {
            PsfmNotificationMailer::notifyVendorRegistration($vendorRegistration);
        }

        app(LeadCaptureService::class)->captureVendorRegistration($vendorRegistration, $request);

        return redirect()->back()->with('success_message', 'Your vendor registration has been submitted successfully. PSFM will review your supplier profile and contact you if there is a suitable requirement.');
    }
}
