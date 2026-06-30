<?php

namespace App\Support;

use App\Models\PsfmAttendanceRecord;
use App\Models\PsfmComplianceDocument;
use App\Models\PsfmPayrollRun;
use App\Models\PortalRequest;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class PortalProfileSummary
{
    public function forUser(User $user): array
    {
        $type = $user->portal_type ?: 'customer';

        return [
            'type' => $type,
            'label' => $user->portalTypeLabel(),
            'headline' => $this->headline($user, $type),
            'summary' => $this->summary($user, $type),
            'metrics' => $this->metrics($user, $type),
            'records' => $this->records($user, $type),
            'actions' => $this->actions($type),
            'quick_links' => $this->quickLinks($type),
        ];
    }

    private function headline(User $user, string $type): string
    {
        return match ($type) {
            'employee' => 'Employee Operations Profile',
            'client' => 'Client Service Profile',
            'vendor' => 'Supplier & Vendor Management Profile',
            default => 'Customer Enquiry Profile',
        };
    }

    private function summary(User $user, string $type): string
    {
        return match ($type) {
            'employee' => 'View your PSFM employment profile, attendance signal, payroll status, and compliance reminders connected to the ERP record.',
            'client' => 'View your company profile, contract status, open service request counts, and PSFM coordination notes.',
            'vendor' => 'View supplier verification status, document readiness, compliance notes, and PSFM procurement coordination actions.',
            default => 'Use this portal to keep your profile ready for PSFM service enquiries, quotations, and communication follow-up.',
        };
    }

    private function metrics(User $user, string $type): array
    {
        if ($type === 'employee' && $user->psfmEmployee) {
            $employee = $user->psfmEmployee;
            $latestPayroll = $this->latestPayroll($employee->id);
            $latestAttendance = $this->latestAttendance($employee->id);

            return [
                ['label' => 'Employee ID', 'value' => $employee->employee_id ?: 'Not linked'],
                ['label' => 'Department', 'value' => $employee->department ?: $user->department ?: 'Not set'],
                ['label' => 'Attendance', 'value' => $latestAttendance?->attendance_status ?: $employee->attendance_status ?: 'Not marked'],
                ['label' => 'Payroll Status', 'value' => $latestPayroll?->payment_status ?: 'No payroll record'],
                ['label' => 'Leave Balance', 'value' => number_format((float) ($employee->leave_balance ?? 0), 1) . ' day(s)'],
                ['label' => 'Contract', 'value' => $employee->contract_status ?: 'Not set'],
            ];
        }

        if ($type === 'client' && $user->psfmClient) {
            $client = $user->psfmClient;

            return [
                ['label' => 'Client Code', 'value' => $client->client_code ?: 'Not linked'],
                ['label' => 'Company', 'value' => $client->company_name ?: $user->company_name ?: 'Not set'],
                ['label' => 'Sector', 'value' => $client->sector ?: 'Not set'],
                ['label' => 'Contract', 'value' => $client->contract_status ?: 'Not set'],
                ['label' => 'Open Requests', 'value' => (string) ($client->open_service_requests ?? 0)],
                ['label' => 'Work Orders', 'value' => (string) ($client->open_work_orders ?? 0)],
            ];
        }

        if ($type === 'vendor' && $user->psfmVendor) {
            $vendor = $user->psfmVendor;

            return [
                ['label' => 'Supplier Code', 'value' => $vendor->vendor_code ?: 'Not linked'],
                ['label' => 'Company', 'value' => $vendor->company_name ?: $user->company_name ?: 'Not set'],
                ['label' => 'Category', 'value' => $vendor->category ?: 'Not set'],
                ['label' => 'Verification', 'value' => $vendor->verification_status ?: 'Pending'],
                ['label' => 'Performance', 'value' => $vendor->performance_rating ? number_format((float) $vendor->performance_rating, 2) : 'Not rated'],
                ['label' => 'Status', 'value' => $vendor->status ?: 'Not set'],
            ];
        }

        return [
            ['label' => 'Account Type', 'value' => $user->portalTypeLabel()],
            ['label' => 'Company', 'value' => $user->organisation_name ?: $user->company_name ?: 'Not set'],
            ['label' => 'Phone', 'value' => $user->number ?: 'Not set'],
            ['label' => 'City', 'value' => $user->city ?: 'Not set'],
        ];
    }

    private function records(User $user, string $type): array
    {
        if ($type === 'employee' && $user->psfmEmployee) {
            $employee = $user->psfmEmployee;

            return [
                'payroll' => $this->hasTable('psfm_payroll_runs')
                    ? PsfmPayrollRun::where('employee_id', $employee->id)->latest('period_month')->take(4)->get()
                    : collect(),
                'attendance' => $this->hasTable('psfm_attendance_records')
                    ? PsfmAttendanceRecord::where('employee_id', $employee->id)->latest('work_date')->take(5)->get()
                    : collect(),
                'documents' => $this->hasTable('psfm_compliance_documents')
                    ? PsfmComplianceDocument::where('owner_type', 'employee')
                        ->where(function ($query) use ($employee) {
                            $query->where('owner_name', $employee->full_name)
                                ->orWhere('owner_name', $employee->employee_id);
                        })
                        ->latest('expiry_date')
                        ->take(5)
                        ->get()
                    : collect(),
            ];
        }

        if ($type === 'vendor' && $user->psfmVendor) {
            $vendor = $user->psfmVendor;
            $documents = collect($vendor->documents ?? [])
                ->map(function ($document, $key) {
                    if (is_array($document)) {
                        return [
                            'label' => $document['label'] ?? $document['type'] ?? (is_string($key) ? $key : 'Supplier Document'),
                            'status' => $document['status'] ?? 'on_file',
                            'expires_at' => $document['expires_at'] ?? $document['expiry_date'] ?? null,
                        ];
                    }

                    return [
                        'label' => is_string($key) ? $key : (string) $document,
                        'status' => 'on_file',
                        'expires_at' => null,
                    ];
                })
                ->values()
                ->take(6);

            return [
                'supplier_documents' => $documents,
                'supplier_requests' => $this->hasTable('portal_requests')
                    ? PortalRequest::where('user_id', $user->id)
                        ->where('portal_type', 'vendor')
                        ->latest('id')
                        ->take(6)
                        ->get()
                    : collect(),
            ];
        }

        return [];
    }

    private function actions(string $type): array
    {
        return match ($type) {
            'employee' => [
                'Keep your contact details updated for HR and operations.',
                'Contact HR if attendance, leave, or payroll status needs review.',
                'Renew documents before expiry and share updated copies with HR.',
            ],
            'client' => [
                'Keep company and contact details updated for service coordination.',
                'Use PSFM contact channels for quotation, work order, and contract review.',
                'Share site scope, photos, location, and urgency for faster review.',
            ],
            'vendor' => [
                'Keep CR, VAT, National Address, insurance, safety, contact, and document details current.',
                'Review verification status before submitting new coordination requests.',
                'Submit quotation updates and document renewals through the supplier request center.',
            ],
            default => [
                'Complete your profile before requesting quotations.',
                'Use WhatsApp or the contact form for urgent service enquiries.',
                'Add company, city, and phone details to improve follow-up quality.',
            ],
        };
    }

    private function quickLinks(string $type): array
    {
        $profile = [
            'label' => 'Update Profile',
            'description' => 'Keep contact, company, and coordination details current.',
            'route' => 'user_My_profile',
            'icon' => 'fa-user-pen',
        ];
        $contact = [
            'label' => 'Contact PSFM',
            'description' => 'Send a service, HR, procurement, or account coordination request.',
            'route' => 'frontend_Contact_Index',
            'icon' => 'fa-headset',
        ];

        return match ($type) {
            'employee' => [
                $profile,
                [
                    'label' => 'HR Support',
                    'description' => 'Escalate attendance, payroll, leave, or document updates.',
                    'route' => 'frontend_Contact_Index',
                    'icon' => 'fa-people-group',
                ],
                [
                    'label' => 'Career Desk',
                    'description' => 'Review PSFM recruitment and workforce opportunities.',
                    'route' => 'frontend_Careers_Index',
                    'icon' => 'fa-briefcase',
                ],
            ],
            'client' => [
                [
                    'label' => 'Service Catalogue',
                    'description' => 'Review PSFM hard and soft facility management services.',
                    'route' => 'frontend_Service_Index',
                    'icon' => 'fa-screwdriver-wrench',
                ],
                $contact,
                $profile,
            ],
            'vendor' => [
                [
                    'label' => 'Supplier & Vendor Registration',
                    'description' => 'Update supplier readiness, documents, compliance, and procurement details.',
                    'route' => 'frontend_Vendor_Registration_Create',
                    'icon' => 'fa-truck-ramp-box',
                ],
                [
                    'label' => 'Procurement Support',
                    'description' => 'Contact PSFM for verification, renewal, and supply coordination.',
                    'route' => 'frontend_Contact_Index',
                    'icon' => 'fa-file-signature',
                ],
                $profile,
            ],
            default => [
                [
                    'label' => 'Services',
                    'description' => 'Explore PSFM facility management services before requesting support.',
                    'route' => 'frontend_Service_Index',
                    'icon' => 'fa-screwdriver-wrench',
                ],
                $contact,
                $profile,
            ],
        };
    }

    private function latestPayroll(int $employeeId): ?PsfmPayrollRun
    {
        return $this->hasTable('psfm_payroll_runs')
            ? PsfmPayrollRun::where('employee_id', $employeeId)->latest('period_month')->first()
            : null;
    }

    private function latestAttendance(int $employeeId): ?PsfmAttendanceRecord
    {
        return $this->hasTable('psfm_attendance_records')
            ? PsfmAttendanceRecord::where('employee_id', $employeeId)->latest('work_date')->first()
            : null;
    }

    private function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable) {
            return false;
        }
    }
}
