@extends('backend.layouts.master')

@section('content')
    <style>
        .campaign-studio {
            min-height: calc(100vh - 84px);
            background: #f5f7fb;
            color: #102033;
            padding: 22px;
        }

        .campaign-studio * {
            letter-spacing: 0;
        }

        .campaign-topbar,
        .studio-panel,
        .studio-result-card,
        .studio-empty,
        .studio-alert {
            border: 1px solid #e3e8ef;
            border-radius: 8px;
            background: #ffffff;
        }

        .campaign-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 18px;
            box-shadow: 0 14px 34px rgba(15, 31, 52, 0.05);
        }

        .campaign-title {
            margin: 0;
            font-size: 22px;
            line-height: 1.2;
            font-weight: 800;
            color: #0a1628;
        }

        .campaign-subtitle {
            margin: 5px 0 0;
            color: #637083;
            font-size: 13px;
        }

        .studio-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #415168;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .studio-status-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #e21f26;
            box-shadow: 0 0 0 5px rgba(226, 31, 38, 0.1);
        }

        .studio-status-dot.is-ready {
            background: #198754;
            box-shadow: 0 0 0 5px rgba(25, 135, 84, 0.12);
        }

        .studio-health-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .studio-health-item {
            border: 1px solid #e3e8ef;
            border-radius: 7px;
            background: #fff;
            padding: 10px 12px;
        }

        .studio-health-label {
            display: block;
            color: #637083;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .studio-health-value {
            display: block;
            margin-top: 4px;
            color: #102033;
            font-size: 13px;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .studio-tracking-note {
            margin-top: 8px;
            color: #637083;
            font-size: 12px;
            line-height: 1.45;
        }

        .studio-shell {
            display: grid;
            grid-template-columns: minmax(320px, 390px) minmax(0, 1fr);
            gap: 18px;
            margin-top: 18px;
        }

        .studio-panel {
            padding: 18px;
            box-shadow: 0 14px 34px rgba(15, 31, 52, 0.05);
        }

        .studio-panel h2,
        .studio-results h2 {
            margin: 0 0 14px;
            font-size: 15px;
            color: #0a1628;
            font-weight: 800;
        }

        .studio-field {
            margin-bottom: 14px;
        }

        .studio-field label,
        .studio-group-label {
            display: block;
            margin-bottom: 7px;
            color: #25364d;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .studio-field textarea,
        .studio-field input {
            width: 100%;
            border: 1px solid #d8e0ea;
            border-radius: 7px;
            color: #102033;
            font-size: 14px;
            line-height: 1.45;
            padding: 11px 12px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .studio-field textarea:focus,
        .studio-field input:focus {
            border-color: #e21f26;
            box-shadow: 0 0 0 4px rgba(226, 31, 38, 0.08);
        }

        .studio-field textarea {
            resize: vertical;
            min-height: 90px;
        }

        .studio-segments,
        .studio-channels {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .studio-choice {
            position: relative;
        }

        .studio-choice input {
            position: absolute;
            inset: 0;
            opacity: 0;
            pointer-events: none;
        }

        .studio-choice span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            border: 1px solid #d8e0ea;
            border-radius: 7px;
            background: #fff;
            color: #415168;
            font-size: 13px;
            font-weight: 800;
            padding: 8px 11px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .studio-choice input:checked + span {
            border-color: #e21f26;
            background: #fff1f2;
            color: #b8151b;
        }

        .studio-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
        }

        .studio-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 42px;
            border: 0;
            border-radius: 7px;
            background: #e21f26;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            padding: 10px 16px;
            transition: transform 0.15s ease, background 0.15s ease, opacity 0.15s ease;
        }

        .studio-button:hover {
            background: #c91b22;
            color: #fff;
            transform: translateY(-1px);
        }

        .studio-button-secondary {
            background: #111827;
        }

        .studio-button-secondary:hover {
            background: #000;
        }

        .studio-button:disabled {
            opacity: 0.65;
            transform: none;
            cursor: not-allowed;
        }

        .studio-muted {
            color: #6f7b8d;
            font-size: 12px;
            line-height: 1.45;
        }

        .studio-results {
            min-width: 0;
        }

        .studio-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .studio-result-card,
        .studio-empty,
        .studio-alert {
            padding: 16px;
            box-shadow: 0 12px 28px rgba(15, 31, 52, 0.04);
        }

        .studio-result-card h3 {
            margin: 0 0 10px;
            color: #0a1628;
            font-size: 14px;
            font-weight: 900;
        }

        .studio-result-card p,
        .studio-result-card li {
            color: #415168;
            font-size: 14px;
            line-height: 1.55;
        }

        .studio-result-card ul,
        .studio-result-card ol {
            margin: 0;
            padding-left: 18px;
        }

        .studio-wide {
            grid-column: 1 / -1;
        }

        .studio-copy-list {
            display: grid;
            gap: 10px;
        }

        .studio-copy-item {
            border: 1px solid #edf1f6;
            border-radius: 7px;
            padding: 12px;
            background: #fbfcfe;
        }

        .studio-copy-item strong {
            display: block;
            margin-bottom: 6px;
            color: #102033;
            font-size: 14px;
        }

        .studio-score-row {
            display: grid;
            grid-template-columns: minmax(120px, 160px) minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .studio-score-box {
            border: 1px solid #ffd1d5;
            border-radius: 8px;
            background: #fff7f7;
            padding: 14px;
            text-align: center;
        }

        .studio-score-value {
            display: block;
            color: #e21f26;
            font-size: 34px;
            line-height: 1;
            font-weight: 900;
        }

        .studio-score-label {
            display: block;
            margin-top: 6px;
            color: #6f1d22;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .studio-kpi-list,
        .studio-channel-list,
        .studio-handoff-list {
            display: grid;
            gap: 10px;
        }

        .studio-kpi {
            border: 1px solid #edf1f6;
            border-radius: 7px;
            background: #fbfcfe;
            padding: 10px 12px;
        }

        .studio-kpi span,
        .studio-channel-item span {
            display: block;
            color: #637083;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .studio-kpi strong,
        .studio-channel-item strong {
            display: block;
            margin-top: 4px;
            color: #102033;
            font-size: 14px;
            line-height: 1.45;
        }

        .studio-channel-item {
            border: 1px solid #edf1f6;
            border-radius: 7px;
            background: #fbfcfe;
            padding: 12px;
        }

        .studio-handoff-item {
            border: 1px solid #f1d3d6;
            border-radius: 7px;
            background: #fff8f8;
            padding: 12px;
        }

        .studio-handoff-item span {
            display: block;
            color: #9f141a;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .studio-handoff-item strong {
            display: block;
            margin-top: 4px;
            color: #102033;
            font-size: 14px;
            line-height: 1.45;
        }

        .studio-handoff-item p {
            margin: 6px 0 0;
            color: #415168;
        }

        .studio-channel-item p {
            margin: 6px 0 0;
        }

        .studio-post-draft {
            border: 1px solid #edf1f6;
            border-radius: 7px;
            background: #fbfcfe;
            padding: 12px;
        }

        .studio-post-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
        }

        .studio-post-platform {
            color: #637083;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .studio-post-title {
            display: block;
            margin-top: 3px;
            color: #102033;
            font-size: 14px;
            font-weight: 900;
            line-height: 1.35;
        }

        .studio-copy-button {
            border: 1px solid #d8e0ea;
            border-radius: 6px;
            background: #fff;
            color: #415168;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 9px;
        }

        .studio-approval-note {
            width: 100%;
            min-height: 190px;
            border: 1px solid #d8e0ea;
            border-radius: 7px;
            background: #fbfcfe;
            color: #25364d;
            font-size: 13px;
            line-height: 1.55;
            padding: 12px;
            resize: vertical;
        }

        .studio-post-body {
            white-space: pre-wrap;
        }

        .studio-image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .studio-image-frame {
            overflow: hidden;
            border: 1px solid #edf1f6;
            border-radius: 8px;
            background: #f7f9fc;
        }

        .studio-image-frame img {
            display: block;
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
        }

        .studio-image-frame figcaption {
            padding: 10px;
            color: #637083;
            font-size: 12px;
            line-height: 1.4;
        }

        .studio-empty {
            min-height: 420px;
            display: grid;
            place-items: center;
            text-align: center;
        }

        .studio-empty-icon {
            width: 54px;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #fff1f2;
            color: #e21f26;
            font-size: 22px;
            margin-bottom: 14px;
        }

        .studio-alert {
            border-color: #ffd1d5;
            background: #fff7f7;
            color: #9f141a;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .studio-warning {
            border: 1px solid #ffe0a3;
            border-radius: 8px;
            background: #fffaf0;
            color: #7a5200;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
            padding: 12px 14px;
        }

        .studio-skeleton {
            display: grid;
            gap: 14px;
        }

        .studio-skeleton-line {
            min-height: 64px;
            border-radius: 8px;
            background: linear-gradient(90deg, #eef2f7 0%, #f8fafc 50%, #eef2f7 100%);
            background-size: 180% 100%;
            animation: studio-shimmer 1.2s ease-in-out infinite;
        }

        @keyframes studio-shimmer {
            0% {
                background-position: 100% 0;
            }

            100% {
                background-position: -100% 0;
            }
        }

        @media (max-width: 1100px) {
            .studio-shell {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .campaign-studio {
                padding: 14px;
            }

            .campaign-topbar,
            .studio-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .studio-grid {
                grid-template-columns: 1fr;
            }

            .studio-score-row {
                grid-template-columns: 1fr;
            }

            .studio-health-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $studioReady = $campaignStudioHealth['ready'] && $canGenerateCampaigns;
        $metaPixelEnabled = filter_var($psfmTracking['meta_pixel_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $gtmEnabled = filter_var($psfmTracking['gtm_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $metaPixelId = trim((string) ($psfmTracking['meta_pixel_id'] ?? ''));
        $gtmWebContainerId = trim((string) ($psfmTracking['gtm_web_container_id'] ?? ''));
    @endphp

    <div class="campaign-studio">
        <div class="campaign-topbar">
            <div>
                <h1 class="campaign-title">Campaign Concept Studio</h1>
                <p class="campaign-subtitle">Generate campaign concepts, copy variants, launch tasks, image prompts, and direction images from one controlled admin workspace.</p>
            </div>
            <div class="studio-status">
                <span class="studio-status-dot {{ $studioReady ? 'is-ready' : '' }}"></span>
                {{ $studioReady ? 'Ready to generate' : 'Configuration review needed' }}
            </div>
        </div>

        <div class="studio-health-grid" aria-label="Campaign Studio health">
            <div class="studio-health-item">
                <span class="studio-health-label">Studio</span>
                <span class="studio-health-value">{{ $campaignStudioHealth['enabled'] ? 'Enabled' : 'Disabled' }}</span>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">API key</span>
                <span class="studio-health-value">{{ $campaignStudioHealth['api_key_configured'] ? 'Configured' : 'Missing' }}</span>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">Text model</span>
                <span class="studio-health-value">{{ $campaignStudioHealth['text_model'] }}</span>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">Image model</span>
                <span class="studio-health-value">{{ $campaignStudioHealth['image_model'] }} / {{ $campaignStudioHealth['image_count'] }} image{{ $campaignStudioHealth['image_count'] === 1 ? '' : 's' }}</span>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">Meta Pixel</span>
                <span class="studio-health-value">{{ $metaPixelEnabled && $metaPixelId ? $metaPixelId : 'Not active' }}</span>
                <div class="studio-tracking-note">Website lead tracking for Meta campaigns.</div>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">GTM Web</span>
                <span class="studio-health-value">{{ $gtmEnabled && $gtmWebContainerId ? $gtmWebContainerId : 'Not active' }}</span>
                <div class="studio-tracking-note">Kept enabled for future measurement workflows.</div>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">Primary Events</span>
                <span class="studio-health-value">Lead / Contact / Career</span>
                <div class="studio-tracking-note">Use Lead, Contact, and SubmitApplication in Meta campaign review.</div>
            </div>
            <div class="studio-health-item">
                <span class="studio-health-label">Dataset Fit</span>
                <span class="studio-health-value">Service leads</span>
                <div class="studio-tracking-note">No product catalog, shop, order, or delivery framing.</div>
            </div>
        </div>

        <div class="studio-panel mt-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div>
                    <h2>OpenAI Connection Readiness</h2>
                    <p class="studio-muted mb-0">
                        Server-side readiness check for Campaign Studio generation. This panel does not call OpenAI, spend tokens, publish content, or expose API keys.
                    </p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if ($canGenerateCampaigns && \Illuminate\Support\Facades\Route::has('backend_Campaign_Studio_Test_Connection'))
                        <form action="{{ route('backend_Campaign_Studio_Test_Connection') }}" method="POST" class="mb-0">
                            @csrf
                            <button class="studio-button studio-button-secondary" type="submit" onclick="return confirm('Run a minimal OpenAI connection test? This will not generate campaign copy, create images, publish content, expose API keys, or connect external accounts.')">
                                <i class="fa-solid fa-plug-circle-check"></i>
                                Test OpenAI Connection
                            </button>
                        </form>
                    @endif
                    <span class="badge bg-{{ $campaignStudioHealth['tone'] }}">{{ $campaignStudioHealth['status'] }}</span>
                </div>
            </div>
            <div class="studio-health-grid mt-3" aria-label="Campaign Studio connection readiness">
                <div class="studio-health-item">
                    <span class="studio-health-label">Connection Readiness Score</span>
                    <span class="studio-health-value">{{ $campaignStudioHealth['readiness_scorecard']['score'] }}/100 - {{ $campaignStudioHealth['readiness_scorecard']['label'] }}</span>
                    <div class="studio-tracking-note">{{ $campaignStudioHealth['readiness_scorecard']['next_step'] }}</div>
                </div>
                @foreach ($campaignStudioHealth['connection_checks'] as $check)
                    <div class="studio-health-item">
                        <span class="studio-health-label">{{ $check['label'] }}</span>
                        <span class="studio-health-value">{{ $check['status'] }}</span>
                        <div class="studio-tracking-note">{{ $check['detail'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="studio-health-item mt-3">
                <span class="studio-health-label">Connection Evidence</span>
                <span class="studio-health-value">{{ $campaignStudioHealth['latest_connection_test']['status_label'] }}</span>
                <div class="studio-tracking-note">
                    {{ $campaignStudioHealth['latest_connection_test']['detail'] }}
                    @if ($campaignStudioHealth['latest_connection_test']['checked_at'])
                        Checked at {{ $campaignStudioHealth['latest_connection_test']['checked_at'] }} Asia/Riyadh.
                    @endif
                </div>
            </div>
            <div class="studio-health-item mt-3">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                    <div>
                        <span class="studio-health-label">Campaign Studio Connection Proof Pack</span>
                        <span class="studio-health-value">{{ $campaignStudioHealth['connection_proof_pack']['status'] }}</span>
                    </div>
                    <span class="badge bg-{{ $campaignStudioHealth['connection_proof_pack']['tone'] }}">
                        {{ $campaignStudioHealth['connection_proof_pack']['status'] }}
                    </span>
                </div>
                <div class="studio-tracking-note">{{ $campaignStudioHealth['connection_proof_pack']['summary'] }}</div>
                <div class="studio-tracking-note">
                    <strong>Latest proof:</strong> {{ $campaignStudioHealth['connection_proof_pack']['latest_proof'] }}
                    @if ($campaignStudioHealth['connection_proof_pack']['checked_at'])
                        Checked at {{ $campaignStudioHealth['connection_proof_pack']['checked_at'] }} Asia/Riyadh.
                    @endif
                </div>
                <div class="studio-health-grid mt-3" aria-label="Campaign Studio proof details">
                    @foreach ($campaignStudioHealth['connection_proof_pack']['verified_items'] as $item)
                        <div class="studio-health-item">
                            <span class="studio-health-label">{{ $item['label'] }}</span>
                            <span class="studio-health-value">{{ $item['status'] }}</span>
                            <div class="studio-tracking-note">{{ $item['proof'] }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="studio-health-grid mt-3" aria-label="Campaign Studio next actions">
                    @foreach ($campaignStudioHealth['connection_proof_pack']['next_actions'] as $action)
                        <div class="studio-health-item">
                            <span class="studio-health-label">{{ $action['owner'] }}</span>
                            <span class="studio-health-value">{{ $action['label'] }}</span>
                            <div class="studio-tracking-note">{{ $action['detail'] }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="studio-tracking-note text-danger">
                    <strong>Guardrail:</strong> {{ $campaignStudioHealth['connection_proof_pack']['guardrail'] }}
                </div>
            </div>
            <p class="studio-tracking-note mb-0">
                {{ $campaignStudioHealth['readiness_scorecard']['guardrail'] }} A minimal live API request happens only when an authorized admin clicks Test OpenAI Connection. Full campaign copy and image generation happen only from Generate Campaign. Generated outputs stay internal and require management approval before public use.
            </p>
        </div>

        @if (!$canGenerateCampaigns)
            <div class="studio-warning mt-3">This admin account can view Campaign Studio but cannot generate campaigns. Ask a super admin to grant Campaign Studio generation access.</div>
        @elseif (!$campaignStudioHealth['enabled'])
            <div class="studio-warning mt-3">Campaign Studio is disabled in the Laravel environment settings.</div>
        @elseif (!$campaignStudioHealth['api_key_configured'])
            <div class="studio-warning mt-3">Campaign Studio needs an OpenAI API key in the server environment before real campaign generation can run.</div>
        @endif

        <div class="studio-panel mt-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div>
                    <h2>Post Approval Workflow</h2>
                    <p class="studio-muted mb-0">
                        Prepare internal approval items for Google Business Profile, LinkedIn, website/news support, and WhatsApp campaign copy before any manual public posting.
                    </p>
                </div>
                @if ($canPreparePostApprovalPacket && \Illuminate\Support\Facades\Route::has('backend_Automation_Center_Social_Posts_Approval_Packet'))
                    <form action="{{ route('backend_Automation_Center_Social_Posts_Approval_Packet') }}" method="POST" class="mb-0">
                        @csrf
                        <button class="studio-button" type="submit" onclick="return confirm('Prepare internal Google Business and social post approval items only? This will not publish posts, connect accounts, send messages, or change Google Business Profile data.')">
                            <i class="fa-solid fa-clipboard-check"></i>
                            Prepare Post Approval Packet
                        </button>
                    </form>
                @else
                    <span class="studio-muted">Automation Center manage access is required to prepare approval packets.</span>
                @endif
            </div>
            <p class="studio-muted mt-3 mb-0">
                This workflow is internal only. It does not publish Google Business posts, social posts, WhatsApp messages, reviews, ratings, location edits, or external account changes.
            </p>
        </div>

        <div class="studio-panel mt-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div>
                    <h2>Campaign Approval Command Panel</h2>
                    <p class="studio-muted mb-0">
                        Management handoff for reviewed campaign packs, approval packets, and manual publishing evidence.
                    </p>
                </div>
                <span class="badge bg-{{ $campaignStudioHealth['approval_command_panel']['tone'] }}">
                    {{ $campaignStudioHealth['approval_command_panel']['status'] }}
                </span>
            </div>
            <div class="studio-health-grid mt-3" aria-label="Campaign approval command panel">
                <div class="studio-health-item">
                    <span class="studio-health-label">Approval readiness</span>
                    <span class="studio-health-value">{{ $campaignStudioHealth['approval_command_panel']['score'] }}/100</span>
                    <div class="studio-tracking-note">{{ $campaignStudioHealth['approval_command_panel']['next_step'] }}</div>
                </div>
                @foreach ($campaignStudioHealth['approval_command_panel']['steps'] as $step)
                    <div class="studio-health-item">
                        <span class="studio-health-label">{{ $step['label'] }}</span>
                        <span class="studio-health-value">{{ $step['status'] }}</span>
                        <div class="studio-tracking-note">
                            <strong>{{ $step['owner'] }}:</strong> {{ $step['detail'] }}
                            <br>
                            <strong>Proof:</strong> {{ $step['proof'] }}
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="studio-tracking-note mb-0 mt-3">
                {{ $campaignStudioHealth['approval_command_panel']['guardrail'] }}
            </p>
        </div>

        <div class="studio-shell">
            <section class="studio-panel" aria-label="Campaign input">
                <h2>Campaign Brief</h2>
                <form id="campaignStudioForm">
                    <div class="studio-field">
                        <label for="brief">Short brief</label>
                        <textarea id="brief" name="brief" required placeholder="Example: Launch PSFM monthly HVAC maintenance contracts for commercial buildings in Jeddah."></textarea>
                    </div>

                    <div class="studio-field">
                        <label for="target_audience">Target audience</label>
                        <input id="target_audience" name="target_audience" required placeholder="Facility managers, hotel GMs, procurement teams">
                    </div>

                    <div class="studio-field">
                        <label for="product_details">Service offer details</label>
                        <textarea id="product_details" name="product_details" required placeholder="Core service, city coverage, proof points, quotation requirements, lead type, and preferred call to action."></textarea>
                    </div>

                    <div class="studio-field">
                        <span class="studio-group-label">Tone</span>
                        <div class="studio-segments">
                            @foreach (['premium' => 'Premium', 'corporate' => 'Corporate', 'bold' => 'Bold', 'warm' => 'Warm', 'technical' => 'Technical'] as $value => $label)
                                <label class="studio-choice">
                                    <input type="radio" name="tone" value="{{ $value }}" @checked($value === 'premium')>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="studio-field">
                        <span class="studio-group-label">Channels</span>
                        <div class="studio-channels">
                            @foreach (['Google Business Profile', 'Meta Ads', 'LinkedIn', 'Google Ads', 'Email', 'Website', 'WhatsApp', 'Print'] as $channel)
                                <label class="studio-choice">
                                    <input type="checkbox" name="channels[]" value="{{ $channel }}" @checked(in_array($channel, ['Google Business Profile', 'Website', 'WhatsApp'], true))>
                                    <span>{{ $channel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="studio-actions">
                        <button type="submit" class="studio-button" id="studioSubmit" @disabled(!$studioReady)>
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            Generate Campaign
                        </button>
                        <span class="studio-muted">API key stays on the Laravel server. This page only sends the brief fields.</span>
                    </div>
                    <p class="studio-muted mt-3 mb-0">
                        Google Business Profile, social, website, and WhatsApp drafts are generated for manual approval only. Campaign Studio does not publish posts, send messages, change Google profile data, or connect external social accounts.
                    </p>
                </form>
            </section>

            <section class="studio-results" aria-label="Campaign results">
                <div id="studioError" class="studio-alert" style="display: none;"></div>
                <div id="studioOutput">
                    <div class="studio-empty">
                        <div>
                            <div class="studio-empty-icon">
                                <i class="fa-solid fa-bullseye"></i>
                            </div>
                            <h2>Ready for a campaign direction</h2>
                            <p class="studio-muted mb-0">Enter a focused brief and generate a complete launch-ready concept package for the marketing team.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
        (() => {
            const form = document.getElementById('campaignStudioForm');
            const output = document.getElementById('studioOutput');
            const errorBox = document.getElementById('studioError');
            const submit = document.getElementById('studioSubmit');
            const endpoint = @json(route('backend_Campaign_Studio_Generate'));
            const csrfToken = @json(csrf_token());

            const escapeHtml = (value) => String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.style.display = 'block';
            };

            const clearError = () => {
                errorBox.textContent = '';
                errorBox.style.display = 'none';
            };

            const setLoading = () => {
                output.innerHTML = `
                    <div class="studio-skeleton">
                        <div class="studio-skeleton-line"></div>
                        <div class="studio-skeleton-line"></div>
                        <div class="studio-skeleton-line"></div>
                        <div class="studio-skeleton-line"></div>
                    </div>
                `;
            };

            const listItems = (items, ordered = false) => {
                const tag = ordered ? 'ol' : 'ul';
                return `<${tag}>${(items || []).map((item) => `<li>${escapeHtml(item)}</li>`).join('')}</${tag}>`;
            };

            const renderChannelPlan = (items) => {
                if (!(items || []).length) {
                    return '<p class="studio-muted mb-0">No channel plan returned. Review the selected channels and regenerate.</p>';
                }

                return `<div class="studio-channel-list">
                    ${(items || []).map((item) => `
                        <div class="studio-channel-item">
                            <span>${escapeHtml(item.channel)}</span>
                            <strong>${escapeHtml(item.objective)}</strong>
                            <p>${escapeHtml(item.recommended_message)}</p>
                            <p class="studio-muted mb-0">Tracking: ${escapeHtml(item.tracking_event || 'Review manually')}</p>
                        </div>
                    `).join('')}
                </div>`;
            };

            const postText = (item) => [
                item.title,
                '',
                item.body,
                '',
                item.cta ? `CTA: ${item.cta}` : '',
            ].filter(Boolean).join('\n');

            const approvalHandoffText = (data, input) => {
                const postSummary = (data.post_drafts || [])
                    .map((item) => `${item.platform || 'Channel'}: ${item.title || 'Untitled'} | CTA: ${item.cta || 'Review CTA'}`)
                    .join('\n');
                const riskSummary = (data.risk_guardrails || []).join('; ') || 'Review claims, availability wording, images, and CTA before external use.';
                const missingInputs = (data.missing_inputs || []).join('; ') || 'No major missing inputs flagged by Campaign Studio. Human approval still required.';

                return [
                    'Campaign Studio Approval Evidence',
                    `Brief: ${input.brief || 'Not recorded'}`,
                    `Target audience: ${input.target_audience || 'Not recorded'}`,
                    `Service/offer: ${input.product_details || 'Not recorded'}`,
                    `Tone: ${input.tone || 'premium'}`,
                    `Channels: ${(input.channels || []).join(', ') || 'Not recorded'}`,
                    `Readiness score: ${data.readiness_score ?? 0}/100`,
                    `Strategic angle: ${data.strategic_angle || 'Review required'}`,
                    `Primary CTA: ${data.primary_cta || 'Review required'}`,
                    `Next best action: ${data.next_best_action || 'Review required'}`,
                    '',
                    'Post/channel drafts prepared:',
                    postSummary || 'No post drafts returned.',
                    '',
                    `Risk guardrails: ${riskSummary}`,
                    `Missing inputs: ${missingInputs}`,
                    '',
                    'Approval decision needed: management must review claim safety, service scope, city coverage, image suitability, CTA, target URL, and final preview before any Google Business, LinkedIn, WhatsApp, website/news, email, ad, or print use.',
                    'Guardrail: Laravel/Campaign Studio does not publish externally, send messages, connect accounts, create backlinks, change Google Business Profile, or spend ad budget.',
                ].join('\n');
            };

            const renderPostDrafts = (items) => {
                if (!(items || []).length) {
                    return '<p class="studio-muted mb-0">No post drafts returned. Regenerate after selecting a public channel such as Google Ads, Website, LinkedIn, WhatsApp, or Meta Ads.</p>';
                }

                return `<div class="studio-copy-list">
                    ${(items || []).map((item, index) => `
                        <div class="studio-post-draft">
                            <div class="studio-post-head">
                                <div>
                                    <span class="studio-post-platform">${escapeHtml(item.platform)}</span>
                                    <strong class="studio-post-title">${escapeHtml(item.title)}</strong>
                                </div>
                                <button class="studio-copy-button" type="button" data-copy-post="${index}">
                                    <i class="fa-solid fa-copy"></i> Copy
                                </button>
                            </div>
                            <p class="studio-post-body mb-2">${escapeHtml(item.body)}</p>
                            <p class="mb-2"><strong>CTA:</strong> ${escapeHtml(item.cta)}</p>
                            <p class="studio-muted mb-0"><strong>Approval note:</strong> ${escapeHtml(item.approval_note)}</p>
                        </div>
                    `).join('')}
                </div>`;
            };

            const renderResults = (data, input) => {
                const warnings = (data.warnings || []).length
                    ? `<div class="studio-warning">${(data.warnings || []).map((warning) => escapeHtml(warning)).join('<br>')}</div>`
                    : '';
                const copyVariants = (data.copy_variants || []).map((item) => `
                    <div class="studio-copy-item">
                        <strong>${escapeHtml(item.headline)}</strong>
                        <p class="mb-0">${escapeHtml(item.body)}</p>
                    </div>
                `).join('');

                const imagePrompts = listItems(data.image_prompts || []);
                const approvalNote = approvalHandoffText(data, input);

                const images = (data.images || []).length
                    ? `<div class="studio-image-grid">
                        ${(data.images || []).map((image) => `
                            <figure class="studio-image-frame">
                                <img src="${escapeHtml(image.data_url)}" alt="Generated campaign direction">
                                <figcaption>${escapeHtml(image.prompt)}</figcaption>
                            </figure>
                        `).join('')}
                    </div>`
                    : '<p class="studio-muted mb-0">Image prompts were created, but no generated images were returned. Check the image model, account access, or rate limits.</p>';

                output.innerHTML = `
                    ${warnings}
                    <div class="studio-grid">
                        <article class="studio-result-card studio-wide">
                            <h3>Campaign Readiness</h3>
                            <div class="studio-score-row">
                                <div class="studio-score-box">
                                    <span class="studio-score-value">${escapeHtml(data.readiness_score ?? 0)}</span>
                                    <span class="studio-score-label">Readiness Score</span>
                                </div>
                                <div class="studio-kpi-list">
                                    <div class="studio-kpi">
                                        <span>Strategic angle</span>
                                        <strong>${escapeHtml(data.strategic_angle)}</strong>
                                    </div>
                                    <div class="studio-kpi">
                                        <span>Primary CTA</span>
                                        <strong>${escapeHtml(data.primary_cta)}</strong>
                                    </div>
                                    <div class="studio-kpi">
                                        <span>Next best action</span>
                                        <strong>${escapeHtml(data.next_best_action)}</strong>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="studio-result-card studio-wide">
                            <h3>Campaign Concept</h3>
                            <p class="mb-0">${escapeHtml(data.concept)}</p>
                        </article>
                        <article class="studio-result-card">
                            <h3>Audience Pain Points</h3>
                            ${listItems(data.audience_pain_points || [])}
                        </article>
                        <article class="studio-result-card">
                            <h3>Headline and Body Variants</h3>
                            <div class="studio-copy-list">${copyVariants}</div>
                        </article>
                        <article class="studio-result-card studio-wide">
                            <h3>Channel Plan</h3>
                            ${renderChannelPlan(data.channel_plan || [])}
                        </article>
                        <article class="studio-result-card studio-wide">
                            <h3>Google Business and Social Post Drafts</h3>
                            ${renderPostDrafts(data.post_drafts || [])}
                            <p class="studio-muted mt-3 mb-0">Drafts are for manual approval only. Laravel does not publish Google Business, social, WhatsApp, email, or ad content automatically.</p>
                        </article>
                        <article class="studio-result-card studio-wide">
                            <h3>Campaign Approval Handoff</h3>
                            <div class="studio-handoff-list">
                                <div class="studio-handoff-item">
                                    <span>Step 1</span>
                                    <strong>Prepare approval packet</strong>
                                    <p>Use the Post Approval Workflow button to create internal approval items for Google Business Profile, LinkedIn, website/news support, and WhatsApp.</p>
                                </div>
                                <div class="studio-handoff-item">
                                    <span>Step 2</span>
                                    <strong>Management review before launch</strong>
                                    <p>Confirm service scope, CTA, image suitability, missing inputs, risk guardrails, and channel-specific wording before any manual publishing.</p>
                                </div>
                                <div class="studio-handoff-item">
                                    <span>Step 3</span>
                                    <strong>Chrome / Google manual publish</strong>
                                    <p>Publish only from the correct logged-in Google Business or social account after final preview. Laravel does not connect accounts or publish externally.</p>
                                </div>
                                <div class="studio-handoff-item">
                                    <span>Step 4</span>
                                    <strong>Record evidence after publishing</strong>
                                    <p>Save the public URL, screenshot reference, publisher, date, CTA, and follow-up note in Automation Center evidence log.</p>
                                </div>
                            </div>
                        </article>
                        <article class="studio-result-card studio-wide">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                                <div>
                                    <h3>Automation Center Approval Note</h3>
                                    <p class="studio-muted mb-2">Copy this into the Automation Center evidence log after management review. It is internal proof only and does not publish externally.</p>
                                </div>
                                <button class="studio-copy-button" type="button" data-copy-approval-note>
                                    <i class="fa-solid fa-copy"></i> Copy Approval Note
                                </button>
                            </div>
                            <textarea class="studio-approval-note" readonly>${escapeHtml(approvalNote)}</textarea>
                        </article>
                        <article class="studio-result-card">
                            <h3>Measurement Plan</h3>
                            ${listItems(data.measurement_plan || [], true)}
                        </article>
                        <article class="studio-result-card">
                            <h3>Risk Guardrails</h3>
                            ${listItems(data.risk_guardrails || [])}
                        </article>
                        <article class="studio-result-card">
                            <h3>Missing Inputs Before Launch</h3>
                            ${(data.missing_inputs || []).length ? listItems(data.missing_inputs || []) : '<p class="studio-muted mb-0">No major missing inputs were flagged. Keep human approval before launch.</p>'}
                        </article>
                        <article class="studio-result-card">
                            <h3>Launch Checklist</h3>
                            ${listItems(data.launch_checklist || [], true)}
                        </article>
                        <article class="studio-result-card">
                            <h3>Image Prompts</h3>
                            ${imagePrompts}
                        </article>
                        <article class="studio-result-card">
                            <h3>Generated Images</h3>
                            ${images}
                        </article>
                    </div>
                `;

                output.querySelectorAll('[data-copy-post]').forEach((button) => {
                    button.addEventListener('click', async () => {
                        const index = Number(button.getAttribute('data-copy-post'));
                        const item = (data.post_drafts || [])[index];

                        if (!item || !navigator.clipboard) {
                            return;
                        }

                        await navigator.clipboard.writeText(postText(item));
                        button.textContent = 'Copied';

                        window.setTimeout(() => {
                            button.innerHTML = '<i class="fa-solid fa-copy"></i> Copy';
                        }, 1600);
                    });
                });

                const approvalNoteButton = output.querySelector('[data-copy-approval-note]');
                if (approvalNoteButton) {
                    approvalNoteButton.addEventListener('click', async () => {
                        if (!navigator.clipboard) {
                            return;
                        }

                        await navigator.clipboard.writeText(approvalNote);
                        approvalNoteButton.textContent = 'Copied';

                        window.setTimeout(() => {
                            approvalNoteButton.innerHTML = '<i class="fa-solid fa-copy"></i> Copy Approval Note';
                        }, 1600);
                    });
                }
            };

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearError();
                submit.disabled = true;
                setLoading();

                const formData = new FormData(form);
                const payload = {
                    brief: formData.get('brief'),
                    target_audience: formData.get('target_audience'),
                    product_details: formData.get('product_details'),
                    tone: formData.get('tone'),
                    channels: formData.getAll('channels[]'),
                };

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const contentType = response.headers.get('content-type') || '';
                    const data = contentType.includes('application/json')
                        ? await response.json()
                        : { message: await response.text() };

                    if (!response.ok) {
                        const validationMessage = data.errors
                            ? Object.values(data.errors).flat().join(' ')
                            : (data.message || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();

                        if (response.status === 419) {
                            throw new Error('Your admin session security token expired. Refresh the page and try again.');
                        }

                        if (response.status === 403) {
                            throw new Error('This admin account does not have permission to generate campaigns.');
                        }

                        throw new Error(validationMessage || `Campaign Studio could not complete the request. Server status: ${response.status}.`);
                    }

                    renderResults(data, payload);
                } catch (error) {
                    showError(error.message || 'Campaign Studio could not complete the request.');
                    output.innerHTML = `
                        <div class="studio-empty">
                            <div>
                                <div class="studio-empty-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                <h2>Generation paused</h2>
                                <p class="studio-muted mb-0">Review the message above, adjust the brief, or confirm the OpenAI environment settings.</p>
                            </div>
                        </div>
                    `;
                } finally {
                    submit.disabled = false;
                }
            });
        })();
    </script>
@endsection
