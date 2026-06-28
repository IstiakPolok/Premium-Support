<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\PsfmWebsiteHealthAgentService;

class PsfmWebsiteHealthAgentController extends Controller
{
    public function index(PsfmWebsiteHealthAgentService $agent)
    {
        $snapshot = $agent->snapshot();
        $latestReview = $agent->latestReview();

        return view('backend.website-health-agent.index', compact('snapshot', 'latestReview'));
    }

    public function run(PsfmWebsiteHealthAgentService $agent)
    {
        $result = $agent->runReview();
        $message = $result['message'];

        if (!empty($result['openai_failure'])) {
            $message .= ' ' . $result['openai_failure'];
        }

        return redirect()
            ->route('backend_Website_Health_Agent_Index')
            ->with(($result['status'] ?? null) === 'completed' ? 'success_message' : 'warning_message', $message);
    }
}
