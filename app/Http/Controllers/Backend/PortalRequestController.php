<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PortalRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortalRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = PortalRequest::query()
            ->with(['user', 'reviewer'])
            ->latest();

        if ($request->filled('portal_type') && $request->portal_type !== 'all') {
            $query->where('portal_type', $request->portal_type);
        }

        if ($request->filled('request_type') && $request->request_type !== 'all') {
            $query->where('request_type', $request->request_type);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('approval_role') && $request->approval_role !== 'all') {
            $query->where('approval_role', $request->approval_role);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($scope) use ($search) {
                $scope->where('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhere('document_type', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    });
            });
        }

        $portalRequests = $query->paginate(20)->withQueryString();

        $stats = [
            'submitted' => PortalRequest::where('status', 'submitted')->count(),
            'employee' => PortalRequest::where('portal_type', 'employee')->count(),
            'vendor' => PortalRequest::where('portal_type', 'vendor')->count(),
            'needs_review' => PortalRequest::whereIn('status', ['submitted', 'in_review', 'needs_information'])->count(),
            'role_counts' => PortalRequest::query()
                ->selectRaw('approval_role, count(*) as total')
                ->whereIn('status', ['submitted', 'in_review', 'needs_information'])
                ->groupBy('approval_role')
                ->pluck('total', 'approval_role')
                ->all(),
        ];

        return view('backend.portal-requests.index', [
            'portalRequests' => $portalRequests,
            'stats' => $stats,
            'requestTypeOptions' => PortalRequest::typeOptions(),
            'statusOptions' => PortalRequest::STATUS_OPTIONS,
            'approvalRoles' => PortalRequest::APPROVAL_ROLES,
        ]);
    }

    public function queue(Request $request, string $approvalRole): RedirectResponse
    {
        abort_unless(array_key_exists($approvalRole, PortalRequest::APPROVAL_ROLES), 404);

        return redirect()->route('backend_Portal_Requests_Index', array_merge(
            $request->only(['portal_type', 'request_type', 'status', 'search']),
            ['approval_role' => $approvalRole]
        ));
    }

    public function update(Request $request, PortalRequest $portalRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(PortalRequest::STATUS_OPTIONS))],
            'approval_role' => ['nullable', 'string', Rule::in(array_keys(PortalRequest::APPROVAL_ROLES))],
            'priority' => ['nullable', 'string', Rule::in(['normal', 'high', 'urgent'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $admin = Auth::guard('admin')->user();
        $nextApprovalRole = $validated['approval_role'] ?: $portalRequest->approval_role;

        $portalRequest->appendApprovalHistory([
            'status' => $validated['status'],
            'approval_role' => $nextApprovalRole,
            'priority' => $validated['priority'] ?? $portalRequest->priority,
            'note' => $validated['admin_note'] ?? null,
            'actor_type' => 'admin',
            'actor_id' => $admin?->id,
            'actor_name' => $admin?->name ?: $admin?->email,
            'created_at' => now()->toIso8601String(),
        ]);

        $portalRequest->forceFill([
            'status' => $validated['status'],
            'approval_stage' => $validated['status'],
            'approval_role' => $nextApprovalRole,
            'priority' => $validated['priority'] ?? $portalRequest->priority,
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by_admin_id' => $admin?->id,
            'reviewed_at' => now(),
        ])->save();

        $filters = collect((array) $request->input('filters', []))
            ->only(['portal_type', 'request_type', 'status', 'approval_role', 'search'])
            ->filter(fn ($value) => filled($value))
            ->all();

        return redirect()
            ->route('backend_Portal_Requests_Index', $filters)
            ->with('success_message', 'Portal request review status has been updated.');
    }
}
