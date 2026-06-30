<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Models\Country;
use App\Models\WebsiteInfo;
use App\Support\Branding;
use App\Support\EmailNotificationFailureLogger;
use App\Support\LeadCaptureService;
use App\Support\LeadSecurityService;
use App\Support\LeadStatus;
use App\Support\PublicFormSecurity;
use App\Support\PsfmNotificationMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File as FileFacade;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JobController extends Controller
{
    private const CAREER_UPLOAD_PATH = 'media/career-applications';

    public function frontend_Job_Index(Request $request)
    {
        $careerOpenings = CareerOpening::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $selectedOpening = null;
        if ($request->filled('opening')) {
            $selectedOpening = $careerOpenings->firstWhere('slug', $request->input('opening'));
        }

        $countries = Country::where('status', 1)->orderBy('country_name')->get();

        return view('frontend.job-apply.index', compact(
            'careerOpenings',
            'selectedOpening',
            'countries',
        ));
    }

    public function frontend_Job_Apply_Index(Request $request, LeadSecurityService $securityService)
    {
        if ($request->filled('_psfm_job_website')) {
            return redirect()->back()->with('success_message', 'Your application has been submitted successfully.');
        }

        $securityService->ensureRequestAllowed($request, 'career_application_submit');

        $rateKey = 'job-application:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            $seconds = RateLimiter::availableIn($rateKey);
            throw ValidationException::withMessages([
                'application' => "Too many applications were submitted. Please try again in {$seconds} seconds.",
            ]);
        }
        RateLimiter::hit($rateKey, 1800);
        $recaptcha = $securityService->verifyRecaptcha($request, 'psfm_career_application_submit');

        $validated = $request->validate([
            '_psfm_job_website' => ['nullable', 'prohibited'],
            'source_page' => ['nullable', 'string', 'max:255'],
            'career_opening_id' => ['required', Rule::exists('career_openings', 'id')->where('status', 1)],
            'name' => ['required', 'string', 'min:3', 'max:100', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::looksLikeName($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid applicant name.');
                }
            }],
            'email' => ['required', 'email:rfc,dns', 'max:150', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::isDisposableOrFakeEmail($value)) {
                    $fail('Please enter a valid email address.');
                }
            }],
            'phone' => ['required', 'string', 'max:30', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::isValidPhone($value)) {
                    $fail('Please enter a valid Saudi or international phone number.');
                }
            }],
            'alternative_phone' => ['nullable', 'string', 'max:30', function ($attribute, $value, $fail) {
                if ($value && !PublicFormSecurity::isValidPhone($value)) {
                    $fail('Please enter a valid alternative phone number.');
                }
            }],
            'gender' => 'nullable|max:50',
            'date_of_birth' => 'nullable|date',
            'father_name' => 'nullable|max:255',
            'mother_name' => 'nullable|max:255',
            'national_id' => 'nullable|max:255',
            'address' => 'nullable|string|max:150',
            'city' => ['required', 'string', 'min:3', 'max:150', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::isJunkText($value) || PublicFormSecurity::containsUrl($value)) {
                    $fail('Please enter a valid city or current location.');
                }
            }],
            'state' => 'nullable|max:255',
            'country' => ['required', 'string', 'max:150', Rule::exists('countries', 'country_name')->where('status', 1)],
            'postcode' => 'nullable|max:50',
            'job_id' => 'nullable|max:255',
            'expected_salary' => 'nullable|max:255',
            'experience_years' => ['required', 'numeric', 'min:0', 'max:50'],
            'current_position' => ['required', 'string', 'min:2', 'max:100', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsUrl($value) || PublicFormSecurity::isJunkText($value)) {
                    $fail('Please enter a valid current position.');
                }
            }],
            'current_company' => ['nullable', 'string', 'max:150', function ($attribute, $value, $fail) {
                if ($value && (PublicFormSecurity::containsUrl($value) || PublicFormSecurity::isJunkText($value))) {
                    $fail('Please enter a valid company name.');
                }
            }],
            'notice_period' => ['required', 'string', 'min:2', 'max:100', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsUrl($value) || PublicFormSecurity::isJunkText($value)) {
                    $fail('Please enter a valid notice period, for example Immediate, 15 days, 30 days or 60 days.');
                }
            }],
            'linkedin_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'cover_letter' => ['required', 'string', 'min:30', 'max:2000', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a useful cover note without spam links or repeated junk text.');
                }
            }],
            'skills' => 'nullable|string|max:5000',
            'education_details' => 'nullable|string|max:10000',
            'experience_details' => 'nullable|string|max:10000',
            'references' => 'nullable|string|max:5000',
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'resume_file' => ['required', File::types(['pdf', 'doc', 'docx'])->max(3 * 1024)],
            'additional_file' => ['nullable', File::types(['pdf', 'doc', 'docx'])->max(3 * 1024)],
        ], [
            '_psfm_job_website.prohibited' => 'Unable to submit this application. Please refresh the page and try again.',
            'career_opening_id.required' => 'Please select an active career opening.',
            'career_opening_id.exists' => 'Please select an active career opening.',
            'country.required' => 'Please select your country.',
            'country.exists' => 'Please select a valid country from the list.',
            'experience_years.required' => 'Please enter your years of experience.',
            'experience_years.numeric' => 'Years of experience must be a number.',
            'current_position.required' => 'Please enter your current position or the role that best matches your experience.',
            'notice_period.required' => 'Please enter your availability or notice period.',
            'photo.required' => 'Please upload a recent applicant photo.',
            'photo.image' => 'The applicant photo must be a valid image file.',
            'photo.mimes' => 'The applicant photo must be a JPEG, PNG, JPG or WEBP file.',
            'photo.max' => 'The applicant photo must not exceed 2 MB.',
            'resume_file.required' => 'Please upload your CV or resume.',
            'resume_file.max' => 'The CV or resume must not exceed 3 MB.',
        ]);

        $selectedOpening = CareerOpening::where('status', 1)->find($validated['career_opening_id']);
        if (!$selectedOpening) {
            throw ValidationException::withMessages([
                'career_opening_id' => 'Please select an active career opening.',
            ]);
        }

        $normalizedPhone = PublicFormSecurity::normalizePhone($validated['phone']);
        $normalizedEmail = strtolower($validated['email']);
        $leadAssessment = $securityService->assess($request, [
            'name' => $validated['name'] ?? '',
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
            'address' => trim(($validated['city'] ?? '') . ' ' . ($validated['country'] ?? '')),
            'reason' => $selectedOpening?->title ?? $validated['job_id'] ?? '',
            'message' => collect([
                $validated['cover_letter'] ?? '',
                $validated['skills'] ?? '',
                $validated['experience_details'] ?? '',
            ])->implode("\n"),
            'source_page' => $validated['source_page'] ?? '',
        ], null, 'career_application_security', $recaptcha);

        $recentDuplicate = ApplyJob::where(function ($query) use ($normalizedEmail, $normalizedPhone, $selectedOpening) {
            $query->where('email', $normalizedEmail)
                ->orWhere('phone', $normalizedPhone)
                ->orWhere('number', $normalizedPhone);
        })->where('career_opening_id', $selectedOpening->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->exists();

        if ($recentDuplicate) {
            throw ValidationException::withMessages([
                'application' => 'A similar application was submitted for this opening within the last 24 hours. Please wait before sending another application.',
            ]);
        }

        $websiteName = WebsiteInfo::first()->website_name ?? Branding::displayName();
        $applicationUploadPath = base_path(self::CAREER_UPLOAD_PATH);
        FileFacade::ensureDirectoryExists($applicationUploadPath);

        $photoFinal = null;
        if ($photo = $request->file('photo')) {
            $photoName = PublicFormSecurity::safeUploadName($photo->getClientOriginalName(), Str::slug($websiteName) . '-photo', $photo->getClientOriginalExtension());
            $photo->move($applicationUploadPath, $photoName);
            $photoFinal = $photoName;
        }

        $resumeFinal = null;
        if ($resume = $request->file('resume_file')) {
            $resumeName = PublicFormSecurity::safeUploadName($resume->getClientOriginalName(), Str::slug($websiteName) . '-resume', $resume->getClientOriginalExtension());
            $resume->move($applicationUploadPath, $resumeName);
            $resumeFinal = $resumeName;
        }

        $fileFinal = null;
        if ($file = $request->file('additional_file')) {
            $fileName = PublicFormSecurity::safeUploadName($file->getClientOriginalName(), Str::slug($websiteName) . '-file', $file->getClientOriginalExtension());
            $file->move($applicationUploadPath, $fileName);
            $fileFinal = $fileName;
        }

        $uuid = Branding::referencePrefix() . date('YmdHis') . Str::upper(Str::random(6));

        $application = ApplyJob::create([
            'ip' => $request->ip(),
            'source_page' => $validated['source_page'] ?? url()->previous(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'spam_status' => $leadAssessment['spam_status'] ?? 'clean',
            'user_id' => Auth::user()->id ?? null,
            'uuid' => $uuid,
            'career_opening_id' => $selectedOpening?->id,
            'job_post_id' => $selectedOpening?->id,
            'name' => $validated['name'],
            'email' => $normalizedEmail,
            'number' => $normalizedPhone,
            'phone' => $normalizedPhone,
            'alternative_phone' => !empty($validated['alternative_phone']) ? PublicFormSecurity::normalizePhone($validated['alternative_phone']) : null,
            'gender' => $validated['gender'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'father_name' => $validated['father_name'] ?? null,
            'mother_name' => $validated['mother_name'] ?? null,
            'national_id' => $validated['national_id'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'] ?? null,
            'country' => $validated['country'] ?? null,
            'postcode' => $validated['postcode'] ?? null,
            'job_id' => $selectedOpening?->reference_code ?? $request->job_id ?? $selectedOpening?->title,
            'expected_salary' => $validated['expected_salary'] ?? null,
            'experience_years' => $validated['experience_years'] ?? null,
            'current_position' => $validated['current_position'] ?? null,
            'current_company' => $validated['current_company'] ?? null,
            'notice_period' => $validated['notice_period'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'categories' => $selectedOpening?->title,
            'cover_letter' => $validated['cover_letter'],
            'skills' => $validated['skills'] ?? null,
            'education_details' => $validated['education_details'] ?? null,
            'experience_details' => $validated['experience_details'] ?? null,
            'references' => $validated['references'] ?? null,
            'description' => $validated['cover_letter'],
            'cv' => $resumeFinal,
            'photo' => $photoFinal,
            'resume_file' => $resumeFinal,
            'additional_file' => $fileFinal,
            'status' => ($leadAssessment['hold'] ?? false) ? LeadStatus::STATUS_SPAM : LeadStatus::STATUS_PENDING,
            'submitted_context' => [
                'lead_security_score' => $leadAssessment['score'] ?? 0,
                'lead_security_hold' => $leadAssessment['hold'] ?? false,
                'lead_security_reasons' => $leadAssessment['reasons'] ?? [],
                'locale' => app()->getLocale(),
                'submitted_from' => url()->current(),
            ],
        ]);

        if (!($leadAssessment['hold'] ?? false)) {
            PsfmNotificationMailer::notifyCareerApplication($application, $selectedOpening);
        }

        app(LeadCaptureService::class)->captureCareerApplication($application, $request, $selectedOpening);

        return redirect()->back()->with('success_message', 'Hello, ' . $validated['name'] . ' | Your job application has been submitted successfully.');
    }

    protected function notifyCareerApplicationTeam(ApplyJob $application, CareerOpening $opening): void
    {
        $recipient = config('psfm.contact.email');

        if (!$recipient) {
            return;
        }

        $subject = '[PSFM] New career application - ' . ($opening->title ?? $application->categories ?? 'Career Opening');
        $body = collect([
            'Opening: ' . ($opening->title ?? 'N/A'),
            'Reference: ' . ($opening->reference_code ?? $application->job_id ?? 'N/A'),
            'Applicant: ' . ($application->name ?? 'N/A'),
            'Email: ' . ($application->email ?? 'N/A'),
            'Phone: ' . ($application->phone ?? $application->number ?? 'N/A'),
            'City: ' . ($application->city ?? 'N/A'),
            'Current Company: ' . ($application->current_company ?? 'N/A'),
            'Current Position: ' . ($application->current_position ?? 'N/A'),
            'Experience: ' . ($application->experience_years ?? 'N/A'),
            'Notice Period: ' . ($application->notice_period ?? 'N/A'),
            'Source Page: ' . ($application->source_page ?? 'N/A'),
            'IP Address: ' . ($application->ip ?? 'N/A'),
            'Resume File: ' . ($application->resume_file ?? 'N/A'),
            '',
            'Cover Note:',
            $application->cover_letter ?? $application->description ?? '',
        ])->implode("\n");

        try {
            Mail::raw($body, function ($message) use ($recipient, $subject, $application) {
                $message->to($recipient)->subject($subject);

                if ($application->email) {
                    $message->replyTo($application->email, $application->name ?? null);
                }
            });
        } catch (\Throwable $exception) {
            EmailNotificationFailureLogger::record('job_application', $application->id, $recipient, $subject, $exception);
        }
    }
}
