<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PsfmQaCycle;
use App\Models\PsfmQaCycleCheck;
use App\Support\PsfmQaHubExporter;
use App\Support\PsfmQaHubService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class PsfmQaHubController extends Controller
{
    public function index(PsfmQaHubService $qaHub)
    {
        $admin = Auth::guard('admin')->user();
        $cycles = PsfmQaCycle::with(['checks' => fn ($query) => $query->latest('checked_at')])
            ->latest('id')
            ->paginate(12);
        $summary = $qaHub->summary();
        $recentSyncs = \App\Models\PsfmQaExternalSync::with('cycle')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('backend.qa-hub.index', compact('admin', 'cycles', 'summary', 'recentSyncs'));
    }

    public function storeCycle(Request $request, PsfmQaHubService $qaHub)
    {
        $validated = $request->validate([
            'task_title' => ['required', 'string', 'max:180'],
            'subsystem' => ['required', 'string', 'max:120'],
            'completed_fixes' => ['nullable', 'string', 'max:5000'],
            'duplicate_summary' => ['nullable', 'string', 'max:5000'],
            'speed_media_summary' => ['nullable', 'string', 'max:5000'],
            'export_summary' => ['nullable', 'string', 'max:5000'],
            'crm_seo_campaign_status' => ['nullable', 'string', 'max:5000'],
            'connector_sync_status' => ['nullable', 'string', 'max:5000'],
            'particl_notes' => ['nullable', 'string', 'max:5000'],
            'approval_requirements' => ['nullable', 'string', 'max:5000'],
            'next_safe_step' => ['nullable', 'string', 'max:5000'],
            'daily_assistant_summary' => ['nullable', 'string', 'max:5000'],
            'safe_improvement_list' => ['nullable', 'string', 'max:5000'],
            'risk_flags' => ['nullable', 'string', 'max:5000'],
        ]);

        $cycle = $qaHub->createCycle($validated, Auth::guard('admin')->user());

        return redirect()
            ->route('backend_Qa_Hub_Index')
            ->with('success_message', 'QA cycle created: ' . $cycle->cycle_uid . '. Record first and second checks before completion.');
    }

    public function recordCheck(Request $request, PsfmQaCycle $cycle, PsfmQaHubService $qaHub)
    {
        $validated = $request->validate([
            'check_stage' => ['required', Rule::in(PsfmQaCycleCheck::STAGES)],
            'result' => ['required', Rule::in(PsfmQaCycleCheck::RESULTS)],
            'summary' => ['required', 'string', 'max:6000'],
            'issues_found' => ['nullable', 'string', 'max:6000'],
            'duplicates_detected' => ['nullable', 'string', 'max:6000'],
            'safe_improvements' => ['nullable', 'string', 'max:6000'],
            'risky_actions' => ['nullable', 'string', 'max:6000'],
            'approval_required' => ['nullable', 'boolean'],
            'next_safe_step' => ['nullable', 'string', 'max:6000'],
        ]);

        $check = $qaHub->recordCheck($cycle, $validated, Auth::guard('admin')->user());

        return redirect()
            ->route('backend_Qa_Hub_Index')
            ->with('success_message', 'QA ' . str_replace('_', ' ', $check->check_stage) . ' recorded for ' . $cycle->cycle_uid . '.');
    }

    public function export(PsfmQaCycle $cycle, string $format, PsfmQaHubExporter $exporter): Response
    {
        abort_unless(in_array($format, PsfmQaHubExporter::FORMATS, true), 404);

        $filename = $exporter->filename($cycle, $format);
        $exporter->log($cycle, $format, $filename, count($exporter->rows($cycle)), Auth::guard('admin')->user());

        return match ($format) {
            'xlsx' => $exporter->xlsx($cycle, $filename),
            'docx' => $exporter->docx($cycle, $filename),
            'pdf' => $exporter->pdf($cycle, $filename),
            default => $exporter->csv($cycle, $filename),
        };
    }

    public function syncNotion(Request $request, PsfmQaCycle $cycle, PsfmQaHubService $qaHub)
    {
        $validated = $request->validate([
            'approval_phrase' => ['required', 'string', 'max:120'],
        ]);

        $sync = $qaHub->syncNotion($cycle, Auth::guard('admin')->user(), $validated['approval_phrase']);

        return redirect()
            ->route('backend_Qa_Hub_Index')
            ->with($sync->status === 'synced' ? 'success_message' : 'error_message', $sync->response_summary);
    }
}
