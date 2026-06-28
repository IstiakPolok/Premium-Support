<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\EmailNotificationFailure;
use App\Support\PsfmNotificationMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmailNotificationFailureController extends Controller
{
    public function index(Request $request): View
    {
        $query = EmailNotificationFailure::query()->latest('created_at');

        if ($request->filled('status')) {
            if ($request->input('status') === 'resolved') {
                $query->whereNotNull('resolved_at');
            } elseif ($request->input('status') === 'unresolved') {
                $query->whereNull('resolved_at');
            }
        }

        if ($request->filled('provider')) {
            $query->where('provider', $request->input('provider'));
        }

        $failures = $query->paginate(20)->withQueryString();

        $mailHealth = $this->mailHealth();
        $mailTestTypes = $this->mailTestTypes();
        $mailOperations = $this->mailOperations($mailHealth);
        $mailAutomationOptions = $this->mailAutomationOptions($mailOperations, $mailHealth);

        return view('backend.email-failures.index', compact(
            'failures',
            'mailHealth',
            'mailTestTypes',
            'mailOperations',
            'mailAutomationOptions'
        ));
    }

    public function test(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_type' => ['required', 'in:contact,service_booking,crm_lead,job_application,vendor_registration'],
        ]);

        $testType = $validated['test_type'];
        $recipient = match ($testType) {
            'contact' => config('psfm.mail_routing.contact_recipient'),
            'service_booking' => config('psfm.mail_routing.sales_recipient'),
            'crm_lead' => config('psfm.crm.lead_notification_recipient', 'sales@premium-sa.com'),
            'job_application' => config('psfm.mail_routing.careers_recipient'),
            'vendor_registration' => config('psfm.mail_routing.vendor_recipient'),
        };

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Mail test failed because the selected recipient is not configured correctly.');
        }

        $label = Str::headline($testType);
        $subject = '[PSFM Mail Health Test] ' . $label;
        $body = collect([
            'PSFM Mail Health Test',
            '---------------------',
            'Test Type: ' . $label,
            'Triggered From: Admin Email Failures / Mail Health screen',
            'Important: This is a safe routing test. It does not create a contact lead, service booking, job application, or vendor registration record.',
            'Time: ' . now()->format('Y-m-d H:i:s T'),
        ])->implode("\n");

        $cc = in_array($testType, ['service_booking', 'job_application', 'vendor_registration'], true)
            ? config('psfm.mail_routing.cc_recipient')
            : null;

        $success = PsfmNotificationMailer::sendWithFallback('mail_test_' . $testType, null, $recipient, $subject, $body, null, null, $cc);

        return redirect()
            ->back()
            ->with($success ? 'success' : 'error', $success
                ? $label . ' mail test sent successfully.'
                : $label . ' mail test failed. Check the latest failure entry below.');
    }

    public function retry(EmailNotificationFailure $failure): RedirectResponse
    {
        if ($failure->resolved_at) {
            return redirect()->back()->with('success', 'This email failure is already marked as resolved.');
        }

        $success = PsfmNotificationMailer::retryFailure($failure);

        if ($success) {
            return redirect()->back()->with('success', 'Email notification was retried successfully.');
        }

        return redirect()->back()->with('error', 'Retry failed. Check the latest failure entry for the provider error.');
    }

    public function clearOld(): RedirectResponse
    {
        $updated = EmailNotificationFailure::whereNull('resolved_at')
            ->whereDate('created_at', '<', today())
            ->update([
                'resolved_at' => now(),
                'resolved_by_provider' => 'admin_clear_old',
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', $updated . ' old email failure record(s) were marked as resolved. Today\'s monitoring records were kept.');
    }

    private function mailHealth(): array
    {
        return collect(['primary', 'backup'])->mapWithKeys(function (string $provider) {
            $config = PsfmNotificationMailer::providerConfig($provider);

            return [$provider => [
                'label' => Str::headline($provider) . ' SMTP',
                'configured' => PsfmNotificationMailer::providerIsConfigured($provider),
                'host' => $config['host'] ?: 'Not set',
                'port' => $config['port'] ?: 'Not set',
                'from_address' => $config['from_address'] ?: 'Not set',
            ]];
        })->all();
    }

    private function mailTestTypes(): array
    {
        return [
            'contact' => [
                'label' => 'Contact Form',
                'recipient' => config('psfm.mail_routing.contact_recipient'),
            ],
            'service_booking' => [
                'label' => 'Service Booking',
                'recipient' => config('psfm.mail_routing.sales_recipient'),
            ],
            'crm_lead' => [
                'label' => 'CRM Lead',
                'recipient' => config('psfm.crm.lead_notification_recipient', 'sales@premium-sa.com'),
            ],
            'job_application' => [
                'label' => 'Job Application',
                'recipient' => config('psfm.mail_routing.careers_recipient'),
            ],
            'vendor_registration' => [
                'label' => 'Vendor Registration',
                'recipient' => config('psfm.mail_routing.vendor_recipient'),
            ],
        ];
    }

    private function mailOperations(array $mailHealth): array
    {
        $unresolved = EmailNotificationFailure::whereNull('resolved_at')->count();
        $today = EmailNotificationFailure::whereDate('created_at', today())->count();
        $resolved = EmailNotificationFailure::whereNotNull('resolved_at')->count();
        $configuredProviders = collect($mailHealth)->filter(fn (array $health) => $health['configured'])->count();

        return [
            [
                'label' => 'Unresolved Failures',
                'value' => $unresolved,
                'description' => 'Email notifications still requiring retry, provider review, or manual follow-up.',
                'route' => route('backend_Email_Failures_Index', ['status' => 'unresolved']),
                'tone' => $unresolved > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Today Logged',
                'value' => $today,
                'description' => 'Notification failures captured today across contact, CRM, booking, HR, and vendor flows.',
                'route' => route('backend_Email_Failures_Index'),
                'tone' => $today > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Resolved Records',
                'value' => $resolved,
                'description' => 'Historical delivery failures already resolved or cleared for operations reporting.',
                'route' => route('backend_Email_Failures_Index', ['status' => 'resolved']),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'SMTP Providers Ready',
                'value' => $configuredProviders . ' / ' . count($mailHealth),
                'description' => 'Configured mail providers available for primary and fallback notification delivery.',
                'route' => route('backend_Email_Failures_Index'),
                'tone' => $configuredProviders === count($mailHealth) ? 'bg-success' : 'bg-danger',
            ],
        ];
    }

    private function mailAutomationOptions(array $mailOperations, array $mailHealth): array
    {
        $unresolved = (int) ($mailOperations[0]['value'] ?? 0);
        $today = (int) ($mailOperations[1]['value'] ?? 0);
        $missingProviders = collect($mailHealth)->reject(fn (array $health) => $health['configured'])->pluck('label')->implode(', ');

        return [
            [
                'title' => 'Critical lead notification protection',
                'description' => $unresolved > 0
                    ? 'Retry unresolved failures after confirming SMTP health. Leads remain in the CRM even when an email notification fails.'
                    : 'No unresolved notification failure is visible. Keep test buttons available for safe routing verification.',
            ],
            [
                'title' => 'Same-day mail monitoring',
                'description' => $today > 0
                    ? 'Review today\'s failures before clearing old records so active customer, HR, and vendor notifications are not missed.'
                    : 'No same-day failure has been logged. Continue monitoring after form or SMTP changes.',
            ],
            [
                'title' => 'Provider readiness',
                'description' => $missingProviders
                    ? 'Provider setup needs attention: ' . $missingProviders . '. Do not change SMTP provider without a separate approved configuration update.'
                    : 'Primary and backup SMTP providers are configured. Use targeted tests instead of broad live-form submissions.',
            ],
        ];
    }
}
