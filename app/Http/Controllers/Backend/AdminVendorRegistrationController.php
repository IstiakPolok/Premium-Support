<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PsfmVendor;
use App\Models\VendorRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminVendorRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $vendorWorkflowCapabilities = $this->vendorWorkflowCapabilities();
        $query = VendorRegistration::query();

        if ($vendorWorkflowCapabilities['assigned_reviewer']) {
            $query->with('assignedReviewer');
        }
        if ($vendorWorkflowCapabilities['erp_vendor_link']) {
            $query->with('erpVendor');
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->input('erp_sync') === 'linked' && $vendorWorkflowCapabilities['erp_vendor_link']) {
            $query->whereNotNull('psfm_vendor_id');
        }

        if ($request->input('erp_sync') === 'approved_missing' && $vendorWorkflowCapabilities['erp_vendor_link']) {
            $query->where('status', VendorRegistration::STATUS_APPROVED)->whereNull('psfm_vendor_id');
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($query) use ($search) {
                $query->where('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('supplier_category', 'like', "%{$search}%")
                    ->orWhere('service_scope', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest('created_at')->latest('id')->paginate(15)->withQueryString();
        $statusLabels = VendorRegistration::statusLabels();
        $statusCounts = collect($statusLabels)
            ->mapWithKeys(fn ($label, $status) => [$status => VendorRegistration::where('status', $status)->count()])
            ->all();
        $totalCount = VendorRegistration::count();
        $vendorIntelligence = $this->vendorIntelligence($totalCount, $statusCounts);
        $vendorAutomationOptions = $this->vendorAutomationOptions($statusCounts);

        return view('backend.vendor-registrations.index', compact(
            'registrations',
            'statusLabels',
            'statusCounts',
            'totalCount',
            'vendorIntelligence',
            'vendorAutomationOptions',
            'vendorWorkflowCapabilities',
        ));
    }

    public function view(VendorRegistration $vendorRegistration)
    {
        $vendorRegistration->loadMissing('erpVendor');
        $statusLabels = VendorRegistration::statusLabels();
        $vendorWorkflowCapabilities = $this->vendorWorkflowCapabilities();
        $admins = $vendorWorkflowCapabilities['assigned_reviewer']
            ? Admin::orderBy('name')->get(['id', 'name', 'email'])
            : collect();
        $reviewChecklistLabels = VendorRegistration::reviewChecklistLabels();

        return view('backend.vendor-registrations.view', compact(
            'vendorRegistration',
            'statusLabels',
            'admins',
            'reviewChecklistLabels',
            'vendorWorkflowCapabilities',
        ));
    }

    public function status(Request $request, VendorRegistration $vendorRegistration)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(VendorRegistration::statusLabels()))],
        ]);

        $payload = ['status' => $validated['status']];
        if (Schema::hasColumn('vendor_registrations', 'reviewed_at')) {
            $payload['reviewed_at'] = now();
        }

        $vendorRegistration->update($payload);

        $syncMessage = null;
        if ($validated['status'] === VendorRegistration::STATUS_APPROVED) {
            $syncMessage = $this->syncRegistrationToErpVendor($vendorRegistration);
        }

        if (Schema::hasColumn('vendor_registrations', 'activity_history')) {
            $vendorRegistration->appendActivity(
                'status',
                'Supplier status updated',
                'Status changed to ' . (VendorRegistration::statusLabels()[$validated['status']] ?? $validated['status']) . '.',
                ['status' => $validated['status']],
                Auth::guard('admin')->id()
            );
        }

        return redirect()->back()->with('success_message', $syncMessage ?: 'Vendor registration status updated successfully.');
    }

    public function syncToErp(Request $request, VendorRegistration $vendorRegistration)
    {
        if (in_array($vendorRegistration->status, [VendorRegistration::STATUS_REJECTED, VendorRegistration::STATUS_SPAM], true)) {
            return redirect()
                ->back()
                ->with('error_message', 'Rejected or spam supplier registrations cannot be added to ERP Vendor Management.');
        }

        if ($vendorRegistration->status !== VendorRegistration::STATUS_APPROVED) {
            $payload = ['status' => VendorRegistration::STATUS_APPROVED];
            if (Schema::hasColumn('vendor_registrations', 'reviewed_at')) {
                $payload['reviewed_at'] = now();
            }

            $vendorRegistration->update($payload);
        }

        return redirect()->back()->with('success_message', $this->syncRegistrationToErpVendor($vendorRegistration));
    }

    public function workflow(Request $request, VendorRegistration $vendorRegistration)
    {
        $vendorWorkflowCapabilities = $this->vendorWorkflowCapabilities();

        if (! $vendorWorkflowCapabilities['workflow_form']) {
            return redirect()
                ->back()
                ->with('error_message', 'Vendor review workflow fields are not available yet. Please run the latest database migration and clear cache.');
        }

        $validated = $request->validate([
            'assigned_reviewer_id' => ['nullable', 'integer', 'exists:admins,id'],
            'follow_up_date' => ['nullable', 'date'],
            'supplier_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'review_checklist' => ['nullable', 'array'],
            'review_checklist.*' => ['nullable', 'in:1,on,true'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $payload = [];
        foreach (['assigned_reviewer_id', 'follow_up_date', 'supplier_score', 'internal_notes'] as $field) {
            $capabilityKey = $field === 'assigned_reviewer_id' ? 'assigned_reviewer' : $field;

            if ($vendorWorkflowCapabilities[$capabilityKey] ?? false) {
                $payload[$field] = $validated[$field] ?? null;
            }
        }

        if ($vendorWorkflowCapabilities['review_checklist']) {
            $payload['review_checklist'] = collect(VendorRegistration::reviewChecklistLabels())
                ->mapWithKeys(fn ($label, $key) => [$key => isset($validated['review_checklist'][$key])])
                ->all();
        }
        if ($vendorWorkflowCapabilities['reviewed_at']) {
            $payload['reviewed_at'] = now();
        }

        $vendorRegistration->update($payload);

        if ($vendorWorkflowCapabilities['activity_history']) {
            $vendorRegistration->appendActivity(
                'workflow',
                'Supplier review updated',
                'Reviewer, score, checklist or internal notes were updated.',
                array_intersect_key($payload, array_flip(['assigned_reviewer_id', 'follow_up_date', 'supplier_score'])),
                Auth::guard('admin')->id()
            );
        }

        return redirect()->back()->with('success_message', 'Vendor review workflow updated successfully.');
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'registration_ids' => ['required', 'array', 'min:1'],
            'registration_ids.*' => ['integer', 'exists:vendor_registrations,id'],
            'bulk_action' => ['required', Rule::in(['mark_spam', 'delete'])],
        ]);

        $query = VendorRegistration::whereIn('id', $validated['registration_ids']);

        if ($validated['bulk_action'] === 'delete') {
            $registrations = $query->get();

            foreach ($registrations as $registration) {
                $this->deleteRegistrationFiles($registration);
                $registration->delete();
            }

            return redirect()->back()->with('success_message', $registrations->count() . ' vendor registration(s) deleted successfully.');
        }

        $count = $query->update(['status' => VendorRegistration::STATUS_SPAM]);

        return redirect()->back()->with('success_message', "{$count} vendor registration(s) marked as spam.");
    }

    public function destroy(VendorRegistration $vendorRegistration)
    {
        $this->deleteRegistrationFiles($vendorRegistration);
        $vendorRegistration->delete();

        return redirect()->route('backend_Vendor_Registrations_Index')->with('success_message', 'Vendor registration deleted successfully.');
    }

    private function deleteRegistrationFiles(VendorRegistration $registration): void
    {
        foreach (array_keys(VendorRegistration::fileFields()) as $field) {
            $fileName = $registration->{$field};

            if ($fileName && File::exists('media/vendor-registration/' . $fileName)) {
                File::delete('media/vendor-registration/' . $fileName);
            }
        }
    }

    private function vendorIntelligence(int $totalCount, array $statusCounts): array
    {
        $newCount = (int) ($statusCounts[VendorRegistration::STATUS_NEW] ?? 0);
        $reviewCount = (int) ($statusCounts[VendorRegistration::STATUS_UNDER_REVIEW] ?? 0);
        $approvedCount = (int) ($statusCounts[VendorRegistration::STATUS_APPROVED] ?? 0);
        $spamCount = (int) ($statusCounts[VendorRegistration::STATUS_SPAM] ?? 0);

        return [
            [
                'label' => 'Supplier Pipeline',
                'value' => $totalCount,
                'description' => 'All vendor registrations available for sourcing and compliance review.',
                'route' => route('backend_Vendor_Registrations_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'New Suppliers',
                'value' => $newCount,
                'description' => 'New suppliers awaiting category fit and document checks.',
                'route' => route('backend_Vendor_Registrations_Index', ['status' => VendorRegistration::STATUS_NEW]),
                'tone' => $newCount > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Under Review',
                'value' => $reviewCount,
                'description' => 'Supplier profiles currently in compliance or capability review.',
                'route' => route('backend_Vendor_Registrations_Index', ['status' => VendorRegistration::STATUS_UNDER_REVIEW]),
                'tone' => $reviewCount > 0 ? 'bg-info text-dark' : 'bg-success',
            ],
            [
                'label' => 'Approved Network',
                'value' => $approvedCount,
                'description' => 'Approved suppliers that can support PSFM operational requirements.',
                'route' => route('backend_Vendor_Registrations_Index', ['status' => VendorRegistration::STATUS_APPROVED]),
                'tone' => 'bg-success',
            ],
            [
                'label' => 'Spam / Mismatch',
                'value' => $spamCount,
                'description' => 'Records kept out of the supplier pipeline until reviewed.',
                'route' => route('backend_Vendor_Registrations_Index', ['status' => VendorRegistration::STATUS_SPAM]),
                'tone' => $spamCount > 0 ? 'bg-dark' : 'bg-success',
            ],
        ];
    }

    private function vendorAutomationOptions(array $statusCounts): array
    {
        $newCount = (int) ($statusCounts[VendorRegistration::STATUS_NEW] ?? 0);
        $reviewCount = (int) ($statusCounts[VendorRegistration::STATUS_UNDER_REVIEW] ?? 0);
        $spamCount = (int) ($statusCounts[VendorRegistration::STATUS_SPAM] ?? 0);

        return [
            [
                'title' => 'Supplier prequalification queue',
                'description' => $newCount > 0
                    ? 'Review new suppliers by category, Saudi coverage, CR/VAT documents, and operational fit before approval.'
                    : 'No new supplier backlog. Keep future submissions moving through under-review before approval.',
            ],
            [
                'title' => 'Compliance review discipline',
                'description' => $reviewCount > 0
                    ? 'Use reviewer assignment, supplier score, and checklist fields to complete open supplier reviews.'
                    : 'Under-review queue is clear. Retain checklist evidence for each approved supplier.',
            ],
            [
                'title' => 'Vendor spam safety',
                'description' => $spamCount > 0
                    ? 'Keep spam and mismatched suppliers separate from approved sourcing lists unless manually restored.'
                    : 'Supplier spam queue is clean. Continue checking suspicious links, duplicate contacts, and weak company data.',
            ],
        ];
    }

    private function vendorWorkflowCapabilities(): array
    {
        $columns = [
            'assigned_reviewer' => Schema::hasColumn('vendor_registrations', 'assigned_reviewer_id'),
            'follow_up_date' => Schema::hasColumn('vendor_registrations', 'follow_up_date'),
            'internal_notes' => Schema::hasColumn('vendor_registrations', 'internal_notes'),
            'supplier_score' => Schema::hasColumn('vendor_registrations', 'supplier_score'),
            'review_checklist' => Schema::hasColumn('vendor_registrations', 'review_checklist'),
            'validation_score' => Schema::hasColumn('vendor_registrations', 'validation_score'),
            'validation_flags' => Schema::hasColumn('vendor_registrations', 'validation_flags'),
            'activity_history' => Schema::hasColumn('vendor_registrations', 'activity_history'),
            'reviewed_at' => Schema::hasColumn('vendor_registrations', 'reviewed_at'),
            'erp_vendor_link' => Schema::hasColumn('vendor_registrations', 'psfm_vendor_id') && Schema::hasTable('psfm_vendors'),
        ];

        $columns['workflow_form'] = $columns['assigned_reviewer']
            && $columns['follow_up_date']
            && $columns['internal_notes']
            && $columns['supplier_score']
            && $columns['review_checklist'];

        $columns['quality_review'] = $columns['validation_score'] || $columns['validation_flags'];

        return $columns;
    }

    private function syncRegistrationToErpVendor(VendorRegistration $registration): string
    {
        if (!Schema::hasTable('psfm_vendors') || !Schema::hasColumn('vendor_registrations', 'psfm_vendor_id')) {
            return 'Vendor approved. ERP vendor sync is unavailable until the latest migration is complete.';
        }

        $registration->refresh();
        if ($registration->psfm_vendor_id && PsfmVendor::whereKey($registration->psfm_vendor_id)->exists()) {
            return 'Vendor registration is already linked to ERP Vendor Management.';
        }

        $vendor = $this->findExistingErpVendor($registration);
        $created = false;

        if (!$vendor) {
            $vendor = PsfmVendor::create([
                'vendor_code' => $this->nextVendorCode(),
                'company_name' => $registration->company_name,
                'category' => $registration->supplier_category,
                'contact_person' => $registration->contact_person,
                'phone' => $registration->phone,
                'email' => $registration->email,
                'cr_number' => $registration->cr_number,
                'vat_number' => $registration->vat_number,
                'verification_status' => 'approved',
                'documents' => $this->registrationDocuments($registration),
                'status' => 'active',
                'notes' => $this->erpVendorNotes($registration),
            ]);
            $created = true;
        } else {
            $update = [
                'verification_status' => 'approved',
                'status' => $vendor->status ?: 'active',
                'documents' => $this->mergeVendorDocuments($vendor, $registration),
            ];

            foreach ([
                'category' => $registration->supplier_category,
                'contact_person' => $registration->contact_person,
                'phone' => $registration->phone,
                'email' => $registration->email,
                'cr_number' => $registration->cr_number,
                'vat_number' => $registration->vat_number,
            ] as $field => $value) {
                if (blank($vendor->{$field}) && filled($value)) {
                    $update[$field] = $value;
                }
            }

            if (blank($vendor->notes)) {
                $update['notes'] = $this->erpVendorNotes($registration);
            }

            $vendor->update($update);
        }

        $registration->forceFill(['psfm_vendor_id' => $vendor->id])->save();

        if (Schema::hasColumn('vendor_registrations', 'activity_history')) {
            $registration->appendActivity(
                'erp_vendor',
                $created ? 'ERP vendor created' : 'ERP vendor linked',
                ($created ? 'Created' : 'Linked') . ' ERP Vendor Management record: ' . $vendor->vendor_code . '.',
                ['psfm_vendor_id' => $vendor->id, 'vendor_code' => $vendor->vendor_code],
                Auth::guard('admin')->id()
            );
        }

        return $created
            ? 'Vendor approved and added to ERP Vendor Management.'
            : 'Vendor approved and linked to the existing ERP vendor record.';
    }

    private function findExistingErpVendor(VendorRegistration $registration): ?PsfmVendor
    {
        if (filled($registration->cr_number)) {
            $vendor = PsfmVendor::where('cr_number', $registration->cr_number)->first();
            if ($vendor) {
                return $vendor;
            }
        }

        if (filled($registration->email)) {
            $vendor = PsfmVendor::where('email', $registration->email)->first();
            if ($vendor) {
                return $vendor;
            }
        }

        return PsfmVendor::whereRaw('LOWER(company_name) = ?', [Str::lower(trim((string) $registration->company_name))])->first();
    }

    private function nextVendorCode(): string
    {
        $prefix = 'PV-' . now()->format('Y') . '-';

        for ($i = 1; $i <= 9999; $i++) {
            $code = $prefix . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            if (!PsfmVendor::where('vendor_code', $code)->exists()) {
                return $code;
            }
        }

        return 'PV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }

    private function registrationDocuments(VendorRegistration $registration): array
    {
        return collect(VendorRegistration::fileFields())
            ->mapWithKeys(function ($label, $field) use ($registration) {
                return filled($registration->{$field})
                    ? [$field => [
                        'label' => $label,
                        'file' => $registration->{$field},
                        'source' => 'vendor_registration',
                        'vendor_registration_id' => $registration->id,
                        'linked_at' => now()->toDateTimeString(),
                    ]]
                    : [];
            })
            ->all();
    }

    private function mergeVendorDocuments(PsfmVendor $vendor, VendorRegistration $registration): array
    {
        return array_replace($vendor->documents ?: [], $this->registrationDocuments($registration));
    }

    private function erpVendorNotes(VendorRegistration $registration): string
    {
        return trim(implode("\n\n", array_filter([
            'Source: Approved vendor registration #' . $registration->id,
            'Service scope: ' . $registration->service_scope,
            'Coverage cities: ' . $registration->coverage_cities,
            'Vendor message: ' . $registration->message,
        ])));
    }
}
