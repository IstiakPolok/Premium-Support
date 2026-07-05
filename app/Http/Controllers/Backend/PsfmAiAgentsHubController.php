<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AiDraftApprovalLog;
use App\Services\PsfmAiAgentsHubService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PsfmAiAgentsHubController extends Controller
{
    public function index(PsfmAiAgentsHubService $service)
    {
        $dashboard = $service->dashboard();

        return view('backend.ai-agents-hub.index', compact('dashboard'));
    }

    public function updateConnection(Request $request, string $channel, PsfmAiAgentsHubService $service)
    {
        abort_unless(in_array($channel, ['email', 'whatsapp'], true), 404);

        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'display_name' => ['nullable', 'string', 'max:120'],
            'destination' => ['nullable', 'string', 'max:180'],
            'reply_to' => ['nullable', 'string', 'max:180'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $service->updateConnection($channel, $validated + [
            'enabled' => $request->boolean('enabled'),
        ], optional(Auth::guard('admin')->user())->id);

        return redirect()
            ->route('backend_Ai_Agents_Hub_Index')
            ->with('success_message', ucfirst($channel) . ' manual connection settings updated.');
    }

    public function draft(Request $request, PsfmAiAgentsHubService $service)
    {
        $validated = $request->validate([
            'agent_key' => ['required', Rule::in($service->callableAgentKeys())],
            'draft_type' => ['nullable', Rule::in(['client_reply', 'quotation_draft', 'follow_up_message', 'hr_candidate_reply', 'complaint_response'])],
            'input' => ['required', 'string', 'max:6000'],
        ]);
        $validated['draft_type'] = $validated['draft_type'] ?? 'client_reply';

        $result = $service->draft(
            $validated['agent_key'],
            $validated['input'],
            optional(Auth::guard('admin')->user())->id
        );

        $this->recordDraftRequest($validated, $result);

        return redirect()
            ->route('backend_Ai_Agents_Hub_Index')
            ->with($result['ok'] ? 'success_message' : 'error_message', $result['message']);
    }

    private function recordDraftRequest(array $validated, array $result): void
    {
        if (!Schema::hasTable('ai_draft_approval_logs')) {
            return;
        }

        AiDraftApprovalLog::create([
            'draft_type' => $validated['draft_type'],
            'source_module' => 'ai_agents_hub',
            'status' => !empty($result['ok']) ? 'draft_requested' : 'draft_failed',
            'generated_by_admin_id' => optional(Auth::guard('admin')->user())->id,
            'generated_at' => now(),
            'draft_content' => $validated['input'],
            'metadata' => [
                'agent_key' => $validated['agent_key'],
                'result_message' => $result['message'] ?? null,
                'guardrail' => 'Workspace Agent call is draft-only. Admin must review, edit, approve, and send manually.',
            ],
        ]);
    }
}
