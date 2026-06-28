@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-lg-flex align-items-center justify-content-between gap-3">
                    <div>
                        <span class="text-uppercase text-muted small fw-bold">PSFM AI Operations</span>
                        <h1 class="mb-1 h2 fw-bold">Website Health Agent</h1>
                        <p class="text-muted mb-0">Review-first agent for admin route safety, SEO automation readiness, English/Arabic content opportunities, and Saudi market positioning drafts.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                        <form action="{{ route('backend_Website_Health_Agent_Run') }}" method="POST" class="mb-0">
                            @csrf
                            <button class="btn btn-primary" type="submit">
                                <i class="fa-solid fa-stethoscope me-2"></i>Run Review-First Scan
                            </button>
                        </form>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Seo_Automation_Index') }}">
                            <i class="fa-solid fa-magnifying-glass-chart me-2"></i>SEO Automation
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Automation_Center_Index') }}">
                            <i class="fa-solid fa-bolt me-2"></i>Automation Center
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="text-muted">Readiness score</span>
                                <strong class="display-6 d-block">{{ $snapshot['score'] }}%</strong>
                                <span class="badge bg-{{ $snapshot['tone'] }}">{{ $snapshot['status'] }}</span>
                            </div>
                            <span class="agent-icon"><i class="fa-solid fa-brain"></i></span>
                        </div>
                        <p class="mt-3 mb-0 text-muted">{{ $snapshot['summary'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">AI configuration</span>
                        <h2 class="h4 mt-2 mb-2">{{ $snapshot['ai_configured'] ? 'OpenAI ready' : 'Rule fallback active' }}</h2>
                        <p class="text-muted mb-0">{{ $snapshot['ai_configured'] ? 'Approved AI recommendations can run with admin review.' : 'The agent can still produce rule-based recommendations until OPENAI_API_KEY is configured.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Agent mode</span>
                        <h2 class="h4 mt-2 mb-2">{{ $snapshot['agent_contract']['mode'] }}</h2>
                        <p class="text-muted mb-0">No public publish, URL, sitemap, robots, cache, backlink, email, delete, or deployment action is allowed from this agent.</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($latestReview)
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h2 class="h5 mb-0">Latest Agent Review</h2>
                        <small class="text-muted">{{ $latestReview['created_at'] }}</small>
                    </div>
                    <span class="badge bg-{{ $latestReview['status'] === 'completed' ? 'success' : 'warning' }}">{{ strtoupper($latestReview['status']) }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $latestReview['message'] }}</p>
                    @if (!empty($latestReview['recommendation']['executive_summary']))
                        <div class="alert alert-light border mb-0">
                            <strong>Executive summary:</strong>
                            {{ $latestReview['recommendation']['executive_summary'] }}
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Route and Click Path Readiness</h2>
                        <small class="text-muted">Route-name safety only. No live form submission or publish action.</small>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Surface</th>
                                    <th>Scope</th>
                                    <th>Status</th>
                                    <th>Next step</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($snapshot['route_checks'] as $check)
                                    <tr>
                                        <td>
                                            <strong>{{ $check['label'] }}</strong>
                                            <span class="d-block small text-muted">{{ $check['route'] }}</span>
                                        </td>
                                        <td>{{ $check['scope'] }}</td>
                                        <td><span class="badge bg-{{ $check['tone'] }}">{{ $check['status'] }}</span></td>
                                        <td class="small text-muted">{{ $check['next_step'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">SEO and AI Safety Signals</h2>
                        <small class="text-muted">Signals for admin review before scaling automation.</small>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($snapshot['seo_signals'] as $signal)
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="d-flex justify-content-between gap-2 mb-2">
                                            <strong>{{ $signal['label'] }}</strong>
                                            <span class="badge bg-{{ $signal['tone'] }}">{{ $signal['status'] }}</span>
                                        </div>
                                        <p class="small text-muted mb-0">{{ $signal['detail'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Saudi Market Copy Drafts</h2>
                        <small class="text-muted">Draft-only wording for management review. URLs and canonicals stay unchanged.</small>
                    </div>
                    <div class="card-body">
                        <div class="vstack gap-3">
                            @foreach ($snapshot['draft_copy'] as $draft)
                                <div class="border rounded p-3">
                                    <strong class="d-block mb-2">{{ $draft['surface'] }}</strong>
                                    <p class="mb-1"><span class="text-muted">EN:</span> {{ $draft['english'] }}</p>
                                    <p class="mb-1" dir="rtl"><span class="text-muted">AR:</span> {{ $draft['arabic'] }}</p>
                                    <small class="text-muted">{{ $draft['review_note'] }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Review Guardrails</h2>
                        <small class="text-muted">Controls that keep the agent safe for PSFM operations.</small>
                    </div>
                    <div class="card-body">
                        <ul class="mb-4">
                            @foreach ($snapshot['guardrails'] as $guardrail)
                                <li class="mb-2">{{ $guardrail }}</li>
                            @endforeach
                        </ul>
                        <h3 class="h6">Recommended next actions</h3>
                        <ul class="mb-0">
                            @foreach ($snapshot['next_actions'] as $action)
                                <li class="mb-2">{{ $action }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Specialized Assistant Coverage</h2>
                    <small class="text-muted">Recommended PSFM admin assistants. Every workflow is review-first and approval-controlled.</small>
                </div>
                <span class="badge bg-light text-dark border">{{ count($snapshot['assistant_recommendations'] ?? []) }} review workflows</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($snapshot['assistant_recommendations'] ?? [] as $assistant)
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <strong class="d-block">{{ $assistant['name'] }}</strong>
                                        <span class="small text-muted">{{ $assistant['owner'] }}</span>
                                    </div>
                                    <span class="badge bg-light text-dark border">Review-first</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $assistant['workflow'] }}</p>
                                <p class="small mb-2"><strong>Approval:</strong> {{ $assistant['approval'] }}</p>
                                <p class="small mb-3"><strong>Guardrail:</strong> {{ $assistant['guardrail'] }}</p>
                                @if (!empty($assistant['route']) && \Illuminate\Support\Facades\Route::has($assistant['route']))
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route($assistant['route']) }}">
                                        Open related admin area
                                    </a>
                                @else
                                    <span class="badge bg-light text-dark border">Route review needed</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <style>
        .agent-icon {
            align-items: center;
            background: #0f172a;
            border-radius: 50%;
            color: #fff;
            display: inline-flex;
            height: 44px;
            justify-content: center;
            width: 44px;
        }

        @media (max-width: 575.98px) {
            .table {
                min-width: 640px;
            }
        }
    </style>
@endsection
