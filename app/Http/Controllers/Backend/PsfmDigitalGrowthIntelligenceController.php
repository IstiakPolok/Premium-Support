<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\PsfmDigitalGrowthIntelligenceService;
use Illuminate\Support\Facades\Auth;

class PsfmDigitalGrowthIntelligenceController extends Controller
{
    public function index(PsfmDigitalGrowthIntelligenceService $service)
    {
        $dashboard = $service->dashboard();

        return view('backend.digital-growth-intelligence.index', compact('dashboard'));
    }

    public function run(PsfmDigitalGrowthIntelligenceService $service)
    {
        $result = $service->runAudit(optional(Auth::guard('admin')->user())->id);

        return redirect()
            ->route('backend_Digital_Growth_Intelligence_Index')
            ->with(($result['status'] ?? null) === 'completed' ? 'success_message' : 'warning_message', $result['message']);
    }
}
