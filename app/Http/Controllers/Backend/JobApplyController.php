<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Support\LeadFollowUp;
use App\Support\LeadStatus;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobApplyController extends Controller
{
    private const APPLICATION_FILE_DIRECTORIES = [
        'media/career-applications',
        'media/job-applie',
    ];

    public function backend_Job_Apply_Index(Request $request)
    {
        return $this->renderApplicationIndex($this->applicationQuery($request));
    }

    public function backend_Job_Apply_Active(Request $request)
    {
        return $this->renderApplicationIndex($this->applicationQuery($request, '1'));
    }

    public function backend_Job_Apply_Pending(Request $request)
    {
        return $this->renderApplicationIndex($this->applicationQuery($request, '2'));
    }

    public function backend_Job_Apply_Drafts(Request $request)
    {
        return $this->renderApplicationIndex($this->applicationQuery($request, '0'));
    }

    public function backend_Job_Apply_Search(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::in(array_merge(['all'], array_keys($this->applicationStatusLabels())))],
            'career_opening_id' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:150'],
            'has_documents' => ['nullable', 'boolean'],
            'follow_up' => ['nullable', 'boolean'],
        ]);

        return $this->renderApplicationIndex($this->applicationQuery($request));
    }

    public function backend_Job_Apply_View($id)
    {
        $application = ApplyJob::with('careerOpening')->find($id);
        if (!$application) {
            abort(404);
        }
        $statusLabels = $this->applicationStatusLabels();
        $leadStatusLabels = LeadStatus::numericLabels();

        return view('backend.job-apply.booking-view', compact(
            'application',
            'statusLabels',
            'leadStatusLabels',
        ));
    }

    public function backend_Job_Apply_Status(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->applicationStatusLabels()))],
        ]);

        ApplyJob::where('id', $id)->update([
            'status' => $validated['status'],
            'spam_status' => $validated['status'] === '9' ? 'spam' : 'clean',
        ]);
        return redirect()->back()->with('success_message', 'Application status updated successfully.');
    }

    public function backend_Job_Apply_Bulk_Action(Request $request)
    {
        $validated = $request->validate([
            'application_ids' => ['required', 'array', 'min:1'],
            'application_ids.*' => ['integer', 'exists:apply_jobs,id'],
            'bulk_action' => ['required', Rule::in([
                'mark_pending',
                'mark_contacted',
                'mark_shortlisted',
                'mark_not_selected',
                'mark_spam',
                'delete',
            ])],
        ]);

        $applications = ApplyJob::whereIn('id', $validated['application_ids'])->get();

        if ($validated['bulk_action'] === 'delete') {
            foreach ($applications as $application) {
                $this->deleteApplicationFiles($application);
                $application->delete();
            }

            return redirect()->back()->with('success_message', $applications->count() . ' career application(s) deleted successfully.');
        }

        $status = $this->bulkActionStatus($validated['bulk_action']);
        $count = ApplyJob::whereIn('id', $validated['application_ids'])->update([
            'status' => $status,
            'spam_status' => $status === LeadStatus::STATUS_SPAM ? 'spam' : 'clean',
        ]);

        $statusLabel = $this->applicationStatusLabels()[$status] ?? 'updated';

        return redirect()->back()->with('success_message', "{$count} career application(s) moved to {$statusLabel}.");
    }

    public function backend_Job_Apply_Destory($id)
    {

        # Find Job Apply
        $jobApply = ApplyJob::findOrFail($id);

        $this->deleteApplicationFiles($jobApply);

        # Delete Record
        $jobApply->delete();
        return redirect()->back()->with('success_message', 'Job application deleted successfully.');
    }

    private function deleteApplicationFiles(ApplyJob $jobApply): void
    {
        $this->deleteApplicationFile($jobApply->photo);
        $this->deleteApplicationFile($jobApply->resume_file);
        $this->deleteApplicationFile($jobApply->additional_file);
    }

    private function deleteApplicationFile(?string $filename): void
    {
        if (!$filename || $filename === 'default.png') {
            return;
        }

        $safeFilename = basename($filename);
        if ($safeFilename === '' || $safeFilename !== $filename) {
            return;
        }

        foreach (self::APPLICATION_FILE_DIRECTORIES as $directory) {
            $path = base_path($directory) . DIRECTORY_SEPARATOR . $safeFilename;
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }

    private function renderApplicationIndex($applications)
    {
        $applicationCount = ApplyJob::count();
        $activeApplications = ApplyJob::where('status', 1)->count();
        $pendingApplications = ApplyJob::where('status', LeadStatus::STATUS_PENDING)->count();
        $draftApplications = ApplyJob::where('status', 0)->count();
        $spamApplications = ApplyJob::where('status', LeadStatus::STATUS_SPAM)->count();
        $followUpApplications = LeadFollowUp::jobApplicationQuery()->count();
        $statusLabels = $this->applicationStatusLabels();
        $leadStatusLabels = LeadStatus::numericLabels();
        $leadStatusCounts = collect($leadStatusLabels)
            ->mapWithKeys(fn ($label, $status) => [$status => ApplyJob::where('status', $status)->count()])
            ->all();
        $careerOpenings = CareerOpening::orderBy('title')
            ->get(['id', 'title', 'reference_code', 'department']);
        $cityOptions = ApplyJob::whereNotNull('city')
            ->where('city', '<>', '')
            ->distinct()
            ->orderBy('city')
            ->limit(75)
            ->pluck('city');
        $hrIntelligence = $this->hrIntelligence(
            $applicationCount,
            $pendingApplications,
            $followUpApplications,
            $spamApplications
        );
        $hrAutomationOptions = $this->hrAutomationOptions(
            $pendingApplications,
            $followUpApplications,
            $spamApplications
        );

        return view('backend.job-apply.booking', compact(
            'applications',
            'applicationCount',
            'activeApplications',
            'pendingApplications',
            'draftApplications',
            'spamApplications',
            'followUpApplications',
            'statusLabels',
            'leadStatusLabels',
            'leadStatusCounts',
            'careerOpenings',
            'cityOptions',
            'hrIntelligence',
            'hrAutomationOptions',
        ));
    }

    private function applicationQuery(Request $request, ?string $fixedStatus = null)
    {
        $query = ApplyJob::with('careerOpening');

        if ($request->boolean('follow_up')) {
            $query->where('status', 2)
                ->where('created_at', '<=', LeadFollowUp::cutoff());
        } elseif ($fixedStatus !== null) {
            $query->where('status', $fixedStatus);
        } elseif ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('uuid', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('job_id', 'like', "%{$search}%")
                    ->orWhere('categories', 'like', "%{$search}%")
                    ->orWhere('current_position', 'like', "%{$search}%")
                    ->orWhere('current_company', 'like', "%{$search}%")
                    ->orWhere('skills', 'like', "%{$search}%")
                    ->orWhere('cover_letter', 'like', "%{$search}%")
                    ->orWhere('resume_file', 'like', "%{$search}%")
                    ->orWhereHas('careerOpening', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('department', 'like', "%{$search}%")
                            ->orWhere('reference_code', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('career_opening_id') && $request->input('career_opening_id') !== 'all') {
            $query->where('career_opening_id', $request->input('career_opening_id'));
        }

        if ($request->filled('city') && $request->input('city') !== 'all') {
            $query->where('city', $request->input('city'));
        }

        if ($request->boolean('has_documents')) {
            $query->where(function ($query) {
                $query->whereNotNull('resume_file')
                    ->orWhereNotNull('cv')
                    ->orWhereNotNull('photo')
                    ->orWhereNotNull('additional_file');
            });
        }

        return $query->latest('created_at')->latest('id')->paginate(10)->withQueryString();
    }

    private function applicationStatusLabels(): array
    {
        return [
            '0' => 'Draft / Incomplete',
            '1' => 'Shortlisted / Active',
            LeadStatus::STATUS_PENDING => 'Pending HR Review',
            LeadStatus::STATUS_CONTACTED => 'Contacted',
            LeadStatus::STATUS_QUOTED => 'Interview / Offer Review',
            LeadStatus::STATUS_CONFIRMED => 'Selected',
            LeadStatus::STATUS_COMPLETED => 'Closed / Hired',
            LeadStatus::STATUS_CANCELLED => 'Not Selected',
            LeadStatus::STATUS_SPAM => 'Spam / Invalid',
        ];
    }

    private function bulkActionStatus(string $action): string
    {
        return match ($action) {
            'mark_pending' => LeadStatus::STATUS_PENDING,
            'mark_contacted' => LeadStatus::STATUS_CONTACTED,
            'mark_shortlisted' => '1',
            'mark_not_selected' => LeadStatus::STATUS_CANCELLED,
            default => LeadStatus::STATUS_SPAM,
        };
    }

    private function hrIntelligence(int $total, int $pending, int $followUp, int $spam): array
    {
        return [
            [
                'label' => 'Applicant Pipeline',
                'value' => $total,
                'description' => 'All career applications captured through the PSFM recruitment forms.',
                'route' => route('backend_Job_Apply_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Needs Screening',
                'value' => $pending,
                'description' => 'Pending candidates requiring HR review, role fit, and document screening.',
                'route' => route('backend_Job_Apply_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Follow-up Queue',
                'value' => $followUp,
                'description' => 'Older pending candidates that need HR communication or shortlist decision.',
                'route' => route('backend_Job_Apply_Index', ['follow_up' => 1]),
                'tone' => $followUp > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Spam Review',
                'value' => $spam,
                'description' => 'Suspicious or mismatched applications kept visible for HR review.',
                'route' => route('backend_Job_Apply_Search', ['status' => LeadStatus::STATUS_SPAM]),
                'tone' => $spam > 0 ? 'bg-dark' : 'bg-success',
            ],
        ];
    }

    private function hrAutomationOptions(int $pending, int $followUp, int $spam): array
    {
        return [
            [
                'title' => 'HR screening discipline',
                'description' => $pending > 0
                    ? 'Screen pending applications for role fit, contact validity, location, and document completeness before shortlisting.'
                    : 'No pending HR backlog. Keep new candidates moving through review, shortlist, or close status.',
            ],
            [
                'title' => 'Candidate communication',
                'description' => $followUp > 0
                    ? 'Use WhatsApp or email to update older pending candidates and avoid silent recruitment delays.'
                    : 'Follow-up queue is clear. Continue using approved HR response wording for candidate updates.',
            ],
            [
                'title' => 'Recruitment quality control',
                'description' => $spam > 0
                    ? 'Review spam-marked applications before deletion; keep uncertain records separated for audit safety.'
                    : 'Spam review is clean. Continue validating Saudi phone numbers, emails, attachments, and duplicate applicants.',
            ],
        ];
    }
}
