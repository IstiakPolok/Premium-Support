<?php

namespace App\Support;

use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Models\Contact;
use App\Models\EmailNotificationFailure;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\VendorRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PsfmNotificationMailer
{
    public static function notifyContact(Contact $contact): bool
    {
        if (self::contactIsHeld($contact)) {
            Log::info('PSFM contact email held for spam/admin review.', [
                'contact_id' => $contact->id,
                'spam_status' => $contact->spam_status,
                'status' => $contact->status,
            ]);

            return false;
        }

        $adminSent = self::sendContactAdmin($contact);
        $replySent = self::sendContactAutoReply($contact);

        return $adminSent && $replySent;
    }

    public static function notifyServiceBooking(ServiceBooking $booking, ?Service $service = null): bool
    {
        $service ??= $booking->service_id ? Service::find($booking->service_id) : null;

        $adminSent = self::sendServiceBookingAdmin($booking, $service);
        $replySent = self::sendServiceBookingAutoReply($booking, $service);

        return $adminSent && $replySent;
    }

    public static function notifyCareerApplication(ApplyJob $application, ?CareerOpening $opening = null): bool
    {
        $opening ??= $application->careerOpening;

        $adminSent = self::sendCareerApplicationAdmin($application, $opening);
        $replySent = self::sendCareerApplicationAutoReply($application, $opening);

        return $adminSent && $replySent;
    }

    public static function notifyVendorRegistration(VendorRegistration $registration): bool
    {
        $adminSent = self::sendVendorRegistrationAdmin($registration);
        $replySent = self::sendVendorRegistrationAutoReply($registration);

        return $adminSent && $replySent;
    }

    public static function retryFailure(EmailNotificationFailure $failure): bool
    {
        $success = match ($failure->form_type) {
            'contact' => ($record = Contact::find($failure->record_id)) ? self::sendContactAdmin($record) : false,
            'contact_autoreply' => ($record = Contact::find($failure->record_id)) ? self::sendContactAutoReply($record) : false,
            'service_booking' => ($record = ServiceBooking::find($failure->record_id)) ? self::sendServiceBookingAdmin($record) : false,
            'service_booking_autoreply' => ($record = ServiceBooking::find($failure->record_id)) ? self::sendServiceBookingAutoReply($record) : false,
            'job_application' => ($record = ApplyJob::find($failure->record_id)) ? self::sendCareerApplicationAdmin($record) : false,
            'job_application_autoreply' => ($record = ApplyJob::find($failure->record_id)) ? self::sendCareerApplicationAutoReply($record) : false,
            'vendor_registration' => ($record = VendorRegistration::find($failure->record_id)) ? self::sendVendorRegistrationAdmin($record) : false,
            'vendor_registration_autoreply' => ($record = VendorRegistration::find($failure->record_id)) ? self::sendVendorRegistrationAutoReply($record) : false,
            default => false,
        };

        $failure->forceFill([
            'retry_attempts' => (int) $failure->retry_attempts + 1,
            'last_retry_at' => now(),
        ]);

        if ($success) {
            $failure->resolved_at = now();
            $failure->resolved_by_provider = 'retry';
        }

        $failure->save();

        return $success;
    }

    protected static function sendContactAdmin(Contact $contact): bool
    {
        if (self::contactIsHeld($contact)) {
            return false;
        }

        $isWebsiteAssistantLead = self::isWebsiteAssistantContact($contact);
        $recipient = $isWebsiteAssistantLead
            ? config('psfm.mail_routing.website_assistant_recipient')
            : config('psfm.mail_routing.contact_recipient');

        if (!self::validEmail($recipient)) {
            return false;
        }

        if ($isWebsiteAssistantLead) {
            $subject = 'New Website Enquiry - PSFM AI Assistant';
            $body = self::websiteAssistantContactBody($contact);
        } else {
            $subject = '[PSFM] New Contact Enquiry - ' . ($contact->name ?? 'Website Lead');
            $body = self::adminBody('Contact Form Enquiry', [
                'Lead Type' => Str::headline($contact->inquiry_category ?? 'contact'),
                'Name' => $contact->name,
                'Phone' => $contact->phone,
                'Email' => $contact->email,
                'Service / Category' => $contact->reason,
                'Purpose' => $contact->purpose,
                'Message / Details' => $contact->messages,
                'Submitted Time' => self::submittedTime($contact->created_at),
                'Source Page' => self::cleanPageUrl($contact->source_page),
                'Admin Panel Link' => self::adminUrl('backend_Contact_View', $contact),
            ]);
        }

        return self::sendWithFallback('contact', $contact->id, $recipient, $subject, $body, $contact->email, $contact->name);
    }

    protected static function sendContactAutoReply(Contact $contact): bool
    {
        if (self::contactIsHeld($contact)) {
            return false;
        }

        if (!self::validEmail($contact->email)) {
            return false;
        }

        $body = self::lines([
            'Dear ' . ($contact->name ?: 'Client') . ',',
            '',
            'Thank you for contacting Premium Support Facility Management Ltd (PSFM).',
            'We have received your enquiry and our team will contact you shortly.',
            '',
            'Call: +966 12 696 9308',
            'WhatsApp: +966 51 050 2530',
            'Website: ' . config('psfm.contact.website', 'www.premium-sa.com'),
            '',
            'Best regards,',
            'PSFM Team',
        ]);

        return self::sendWithFallback('contact_autoreply', $contact->id, $contact->email, 'Thank You for Contacting PSFM', $body);
    }

    protected static function sendServiceBookingAdmin(ServiceBooking $booking, ?Service $service = null): bool
    {
        $recipient = config('psfm.mail_routing.sales_recipient');
        $cc = self::ccRecipients();

        if (!self::validEmail($recipient)) {
            return false;
        }

        $service ??= $booking->service_id ? Service::find($booking->service_id) : null;
        $serviceName = $booking->service_name ?? $service?->title ?? 'Service';
        $subject = '[PSFM] New Service Booking - ' . $serviceName;
        $body = self::adminBody('Service Booking Lead', [
            'Lead Type' => 'Service Booking',
            'Name' => $booking->name,
            'Phone' => $booking->number,
            'Email' => $booking->email,
            'Service / Job / Category' => $serviceName,
            'Service Slug' => $service?->slug,
            'Company' => $booking->categories,
            'City / Site Location' => $booking->address,
            'Message / Details' => $booking->description,
            'Submitted Time' => self::submittedTime($booking->created_at),
            'Source Page' => self::cleanPageUrl($booking->source_page),
            'Admin Panel Link' => self::adminUrl('backend_Service_Booking_View', $booking),
        ]);

        return self::sendWithFallback('service_booking', $booking->id, $recipient, $subject, $body, $booking->email, $booking->name, $cc);
    }

    protected static function sendServiceBookingAutoReply(ServiceBooking $booking, ?Service $service = null): bool
    {
        if (!self::validEmail($booking->email)) {
            return false;
        }

        $service ??= $booking->service_id ? Service::find($booking->service_id) : null;
        $serviceName = $booking->service_name ?? $service?->title ?? 'requested service';
        $body = self::lines([
            'Dear ' . ($booking->name ?: 'Client') . ',',
            '',
            'Thank you for choosing Premium Support Facility Management Ltd (PSFM).',
            'We have received your service booking request for ' . $serviceName . '.',
            'Our team will review your request and contact you shortly.',
            '',
            'For urgent assistance:',
            'WhatsApp: +966 51 050 2530',
            '',
            'Best regards,',
            'PSFM Team',
        ]);

        return self::sendWithFallback('service_booking_autoreply', $booking->id, $booking->email, 'PSFM Service Booking Received', $body);
    }

    protected static function sendCareerApplicationAdmin(ApplyJob $application, ?CareerOpening $opening = null): bool
    {
        $recipient = config('psfm.mail_routing.careers_recipient');
        $cc = self::ccRecipients();

        if (!self::validEmail($recipient)) {
            return false;
        }

        $opening ??= $application->careerOpening;
        $jobTitle = $opening?->title ?? $application->categories ?? 'Career Opening';
        $subject = '[PSFM] New Job Application - ' . $jobTitle;
        $body = self::adminBody('Career Application', [
            'Lead Type' => 'Job Application',
            'Name' => $application->name,
            'Phone' => $application->phone ?? $application->number,
            'Email' => $application->email,
            'Service / Job / Category' => $jobTitle,
            'Reference' => $opening?->reference_code ?? $application->job_id,
            'City' => $application->city,
            'Current Company' => $application->current_company,
            'Current Position' => $application->current_position,
            'Experience' => $application->experience_years,
            'Message / Details' => $application->cover_letter ?? $application->description,
            'Submitted Time' => self::submittedTime($application->created_at),
            'Source Page' => self::cleanPageUrl($application->source_page),
            'Admin Panel Link' => self::adminUrl('backend_Job_Apply_View', $application),
        ]);

        return self::sendWithFallback('job_application', $application->id, $recipient, $subject, $body, $application->email, $application->name, $cc);
    }

    protected static function sendCareerApplicationAutoReply(ApplyJob $application, ?CareerOpening $opening = null): bool
    {
        if (!self::validEmail($application->email)) {
            return false;
        }

        $opening ??= $application->careerOpening;
        $jobTitle = $opening?->title ?? $application->categories ?? 'selected role';
        $body = self::lines([
            'Dear ' . ($application->name ?: 'Applicant') . ',',
            '',
            'Thank you for applying to Premium Support Facility Management Ltd (PSFM).',
            'We have received your application for ' . $jobTitle . '.',
            'Our HR team will review your profile and contact shortlisted candidates.',
            '',
            'Best regards,',
            'PSFM HR Team',
        ]);

        return self::sendWithFallback('job_application_autoreply', $application->id, $application->email, 'PSFM Job Application Received', $body);
    }

    protected static function sendVendorRegistrationAdmin(VendorRegistration $registration): bool
    {
        $recipient = config('psfm.mail_routing.vendor_recipient');
        $cc = self::ccRecipients();

        if (!self::validEmail($recipient)) {
            return false;
        }

        $subject = '[PSFM] New Vendor Registration - ' . ($registration->company_name ?? 'Supplier');
        $body = self::adminBody('Vendor Registration', [
            'Company' => $registration->company_name,
            'Contact Person' => $registration->contact_person,
            'Phone' => $registration->phone,
            'Email' => $registration->email,
            'City / Location' => $registration->city,
            'Supplier Category' => $registration->supplier_category,
            'Service / Material Scope' => $registration->service_scope,
            'CR Number' => $registration->cr_number,
            'VAT Number' => $registration->vat_number,
            'Website' => $registration->website,
            'Years Experience' => $registration->years_experience,
            'Team Size' => $registration->team_size,
            'Coverage Cities' => $registration->coverage_cities,
            'Message / Details' => $registration->message,
            'Submitted Time' => self::submittedTime($registration->created_at),
            'Source Page' => self::cleanPageUrl($registration->source_page),
            'Admin Panel Link' => self::adminUrl('backend_Vendor_Registrations_View', $registration),
        ]);

        return self::sendWithFallback('vendor_registration', $registration->id, $recipient, $subject, $body, $registration->email, $registration->contact_person, $cc);
    }

    protected static function sendVendorRegistrationAutoReply(VendorRegistration $registration): bool
    {
        if (!self::validEmail($registration->email)) {
            return false;
        }

        $body = self::lines([
            'Dear ' . ($registration->contact_person ?: 'Vendor Partner') . ',',
            '',
            'Thank you for registering your company with Premium Support Facility Management Ltd (PSFM).',
            'We have received your vendor profile for ' . ($registration->supplier_category ?: 'supplier review') . '.',
            'Our team will review your submitted scope and contact you if there is a suitable requirement.',
            '',
            'Call: +966 12 696 9308',
            'WhatsApp: +966 51 050 2530',
            'Website: ' . config('psfm.contact.website', 'www.premium-sa.com'),
            '',
            'Best regards,',
            'PSFM Procurement / Vendor Review Team',
        ]);

        return self::sendWithFallback('vendor_registration_autoreply', $registration->id, $registration->email, 'PSFM Vendor Registration Received', $body);
    }

    public static function sendWithFallback(
        string $formType,
        ?int $recordId,
        string $recipient,
        string $subject,
        string $body,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
        array|string|null $cc = null
    ): bool {
        $cc = $formType === 'crm_lead' ? [] : self::normalizeRecipients($cc);

        if (self::attemptProvider('primary', $formType, $recordId, $recipient, $subject, $body, $replyToEmail, $replyToName, $cc)) {
            return true;
        }

        return self::attemptProvider('backup', $formType, $recordId, $recipient, $subject, $body, $replyToEmail, $replyToName, $cc);
    }

    protected static function attemptProvider(
        string $provider,
        string $formType,
        ?int $recordId,
        string $recipient,
        string $subject,
        string $body,
        ?string $replyToEmail,
        ?string $replyToName,
        array $cc = []
    ): bool {
        $config = self::providerConfig($provider);

        if (!self::providerIsConfigured($provider)) {
            EmailNotificationFailureLogger::record(
                $formType,
                $recordId,
                $recipient,
                $subject,
                new \RuntimeException(Str::headline($provider) . ' SMTP is not configured.'),
                $provider,
                $config
            );

            return false;
        }

        try {
            Mail::mailer($config['mailer'])->raw($body, function ($message) use ($recipient, $subject, $replyToEmail, $replyToName, $config, $cc) {
                $message->from($config['from_address'], $config['from_name'])
                    ->to($recipient)
                    ->subject($subject);

                if (!empty($cc)) {
                    $message->cc($cc);
                }

                if ($replyToEmail) {
                    $message->replyTo($replyToEmail, $replyToName);
                }
            });

            Log::info('PSFM email notification sent.', [
                'provider' => $provider,
                'form_type' => $formType,
                'record_id' => $recordId,
                'recipient' => $recipient,
                'cc' => $cc,
            ]);

            return true;
        } catch (\Throwable $exception) {
            EmailNotificationFailureLogger::record($formType, $recordId, $recipient, $subject, $exception, $provider, $config);

            return false;
        }
    }

    public static function providerIsConfigured(string $provider): bool
    {
        $config = self::providerConfig($provider);

        foreach (['host', 'port', 'username', 'password', 'from_address'] as $key) {
            if (empty($config[$key]) || str_contains((string) $config[$key], '_HERE')) {
                return false;
            }
        }

        return true;
    }

    public static function providerConfig(string $provider): array
    {
        if ($provider === 'backup') {
            return [
                'mailer' => 'backup_smtp',
                'host' => (string) config('mail.mailers.backup_smtp.host'),
                'port' => (string) config('mail.mailers.backup_smtp.port'),
                'username' => (string) config('mail.mailers.backup_smtp.username'),
                'password' => (string) config('mail.mailers.backup_smtp.password'),
                'from_address' => (string) config('mail.backup_from.address'),
                'from_name' => (string) config('mail.backup_from.name'),
            ];
        }

        return [
            'mailer' => 'smtp',
            'host' => (string) config('mail.mailers.smtp.host'),
            'port' => (string) config('mail.mailers.smtp.port'),
            'username' => (string) config('mail.mailers.smtp.username'),
            'password' => (string) config('mail.mailers.smtp.password'),
            'from_address' => (string) config('mail.from.address'),
            'from_name' => (string) config('mail.from.name'),
        ];
    }

    protected static function adminBody(string $title, array $fields): string
    {
        return self::lines([
            $title,
            str_repeat('-', strlen($title)),
            ...collect($fields)
                ->filter(fn ($value) => filled($value))
                ->map(fn ($value, $label) => $label . ': ' . $value)
                ->values()
                ->all(),
        ]);
    }

    protected static function submittedTime($value): string
    {
        return $value ? $value->timezone(config('app.timezone'))->format('Y-m-d H:i:s T') : now()->format('Y-m-d H:i:s T');
    }

    protected static function adminUrl(string $route, object $model): ?string
    {
        try {
            return route($route, $model);
        } catch (\Throwable) {
            return null;
        }
    }

    protected static function ccRecipients(): array
    {
        return self::normalizeRecipients(config('psfm.mail_routing.cc_recipient'));
    }

    protected static function cleanPageUrl(?string $url): ?string
    {
        if (!is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false || empty($parts['host'])) {
            return $url;
        }

        $query = [];
        parse_str($parts['query'] ?? '', $query);
        $blocked = ['qa', 'test', 'debug', 'tokencheck', 'debug_submit', 'liveqa'];
        $query = collect($query)
            ->reject(fn ($value, $key) => in_array(Str::lower((string) $key), $blocked, true) || Str::startsWith(Str::lower((string) $key), ['qa_', 'test_', 'debug_']))
            ->all();

        $clean = ($parts['scheme'] ?? 'https') . '://' . $parts['host'];
        $clean .= isset($parts['port']) ? ':' . $parts['port'] : '';
        $clean .= $parts['path'] ?? '/';
        $clean .= $query ? '?' . http_build_query($query) : '';
        $clean .= isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return $clean;
    }

    protected static function contactIsHeld(Contact $contact): bool
    {
        return $contact->spam_status === 'spam' || $contact->status === LeadStatus::CONTACT_SPAM;
    }

    protected static function isWebsiteAssistantContact(Contact $contact): bool
    {
        return in_array($contact->inquiry_category, ['Website AI Assistant Lead', 'AI Assistant Lead'], true);
    }

    protected static function websiteAssistantContactBody(Contact $contact): string
    {
        $context = self::decodeSubmittedContext($contact->submitted_context);
        $contactPerson = $context['contact_person'] ?? $contact->name;
        $companyName = $context['company_name'] ?? $contact->name;

        return self::adminBody('New Website Enquiry - PSFM AI Assistant', [
            'Company Name' => $companyName,
            'Contact Person' => $contactPerson,
            'Mobile' => $context['mobile'] ?? $contact->phone,
            'Email' => $contact->email,
            'Required Service' => $context['required_service'] ?? $contact->reason,
            'Project Location' => $context['project_location'] ?? $contact->address,
            'Site Type / Sector' => $context['site_type'] ?? null,
            'Manpower Quantity or Scope' => $context['manpower_quantity_or_scope'] ?? ($context['manpower_quantity'] ?? null),
            'Duty Hours / Shift' => $context['duty_hours'] ?? null,
            'Expected Start Date' => $context['expected_start_date'] ?? ($context['preferred_start_date'] ?? null),
            'Contract Duration' => $context['contract_duration'] ?? null,
            'IFM Scope / Special Requirements' => $context['special_requirements'] ?? null,
            'Conversation Summary' => $context['conversation_summary'] ?? null,
            'Submission Date' => self::submittedTime($contact->created_at),
            'Source Page' => self::cleanPageUrl($contact->source_page),
            'Admin Panel Link' => self::adminUrl('backend_Contact_View', $contact),
        ]);
    }

    protected static function decodeSubmittedContext(mixed $context): array
    {
        if (is_array($context)) {
            return $context;
        }

        if (is_string($context) && trim($context) !== '') {
            $decoded = json_decode($context, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    protected static function normalizeRecipients(array|string|null $recipients): array
    {
        return collect(Arr::wrap($recipients))
            ->flatMap(fn ($recipient) => explode(',', (string) $recipient))
            ->map(fn ($recipient) => trim($recipient))
            ->filter(fn ($recipient) => self::validEmail($recipient))
            ->unique()
            ->values()
            ->all();
    }

    protected static function validEmail(?string $email): bool
    {
        return is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    protected static function lines(array $lines): string
    {
        return collect($lines)->map(fn ($line) => (string) $line)->implode("\n");
    }
}
