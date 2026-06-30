<?php

namespace App\Services;

use App\Models\SeoGenerationLog;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class CampaignStudioService
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function health(): array
    {
        $enabled = (bool) config('campaign_studio.enabled');
        $apiKeyConfigured = filled(config('campaign_studio.api_key'));
        $endpoint = (string) config('campaign_studio.endpoint');
        $textModel = (string) config('campaign_studio.text_model', 'gpt-5.5');
        $imageModel = (string) config('campaign_studio.image_model', 'gpt-image-2');
        $timeout = (int) config('campaign_studio.timeout', 45);
        $imageCount = (int) config('campaign_studio.image_count', 2);
        $ready = $enabled && $apiKeyConfigured && filled($endpoint) && filled($textModel);
        $latestConnectionTest = $this->latestConnectionTest();
        $connectionPassed = ($latestConnectionTest['status'] ?? null) === 'passed';
        $readinessScore = 0;
        $readinessScore += $enabled ? 20 : 0;
        $readinessScore += $apiKeyConfigured ? 25 : 0;
        $readinessScore += filled($endpoint) ? 15 : 0;
        $readinessScore += filled($textModel) ? 15 : 0;
        $readinessScore += $connectionPassed ? 25 : 0;

        if ($connectionPassed) {
            $readinessLabel = 'Connection Verified';
            $readinessTone = 'success';
            $readinessNextStep = 'Generate a reviewed campaign pack, then prepare approval packets for manual Google Business, LinkedIn, website, WhatsApp, or sales use.';
        } elseif ($ready) {
            $readinessLabel = 'Test Required';
            $readinessTone = 'warning';
            $readinessNextStep = 'Run Test OpenAI Connection to record live proof before relying on Campaign Studio generation.';
        } else {
            $readinessLabel = 'Configuration Required';
            $readinessTone = 'danger';
            $readinessNextStep = 'Complete server configuration, especially the OpenAI API key, before generation.';
        }

        return [
            'ready' => $ready,
            'status' => $ready ? 'Connected' : 'Configuration Review',
            'tone' => $ready ? 'success' : 'warning',
            'readiness_scorecard' => [
                'score' => max(0, min(100, $readinessScore)),
                'label' => $readinessLabel,
                'tone' => $readinessTone,
                'next_step' => $readinessNextStep,
                'guardrail' => 'Campaign Studio prepares review-first assets only. It does not publish posts, send messages, connect social accounts, expose API keys, or change public website content.',
            ],
            'approval_command_panel' => $this->approvalCommandPanel($connectionPassed, $readinessScore, $ready),
            'connection_proof_pack' => $this->connectionProofPack($latestConnectionTest, $connectionPassed, $ready),
            'enabled' => (bool) config('campaign_studio.enabled'),
            'api_key_configured' => $apiKeyConfigured,
            'endpoint' => $endpoint,
            'text_model' => $textModel,
            'image_model' => $imageModel,
            'image_count' => $imageCount,
            'timeout' => $timeout,
            'latest_connection_test' => $latestConnectionTest,
            'connection_checks' => [
                [
                    'label' => 'Studio switch',
                    'status' => $enabled ? 'Enabled' : 'Disabled',
                    'tone' => $enabled ? 'success' : 'danger',
                    'detail' => $enabled
                        ? 'Campaign Studio is enabled in Laravel configuration.'
                        : 'Enable CAMPAIGN_STUDIO_ENABLED before campaign generation.',
                ],
                [
                    'label' => 'OpenAI API key',
                    'status' => $apiKeyConfigured ? 'Configured' : 'Missing',
                    'tone' => $apiKeyConfigured ? 'success' : 'warning',
                    'detail' => $apiKeyConfigured
                        ? 'Server environment contains an API key. The key value is never displayed in admin.'
                        : 'Add OPENAI_API_KEY in the premium-sa.com server environment before generating.',
                ],
                [
                    'label' => 'Responses endpoint',
                    'status' => filled($endpoint) ? 'Configured' : 'Missing',
                    'tone' => filled($endpoint) ? 'success' : 'warning',
                    'detail' => filled($endpoint)
                        ? $endpoint
                        : 'Set OPENAI_RESPONSES_ENDPOINT or use the default OpenAI Responses endpoint.',
                ],
                [
                    'label' => 'Model routing',
                    'status' => filled($textModel) ? 'Ready' : 'Review',
                    'tone' => filled($textModel) ? 'success' : 'warning',
                    'detail' => "Text: {$textModel}; image: {$imageModel}; timeout: {$timeout}s; image count: {$imageCount}.",
                ],
                [
                    'label' => 'Live connection proof',
                    'status' => $latestConnectionTest['status_label'],
                    'tone' => $latestConnectionTest['tone'],
                    'detail' => $latestConnectionTest['detail'],
                ],
                [
                    'label' => 'Approval guardrail',
                    'status' => 'Human approval',
                    'tone' => 'dark',
                    'detail' => 'Generated copy, images, GBP/social posts, WhatsApp messages, and ads require manual approval before use.',
                ],
            ],
        ];
    }

    private function approvalCommandPanel(bool $connectionPassed, int $readinessScore, bool $ready): array
    {
        $status = $ready ? 'Ready for reviewed generation' : 'Connection proof required';
        $tone = $connectionPassed ? 'success' : ($ready ? 'warning' : 'warning');

        return [
            'score' => max(0, min(100, $readinessScore)),
            'status' => $status,
            'tone' => $tone,
            'next_step' => $connectionPassed
                ? 'Generate one campaign pack, review claims, then prepare approval packets for manual Google Business, LinkedIn, website/news, WhatsApp, email, or sales use.'
                : ($ready
                    ? 'Run the minimal connection test, then generate one campaign pack for management review before any manual public use.'
                    : 'Complete Campaign Studio configuration before relying on generated campaign packs.'),
            'guardrail' => 'Command panel is internal only. It does not publish Google Business posts, send WhatsApp or email messages, connect social accounts, spend ad budget, create backlinks, or change website content.',
            'steps' => [
                [
                    'label' => 'Generate reviewed pack',
                    'owner' => 'Marketing / Sales',
                    'status' => $connectionPassed ? 'Available' : 'Wait for proof',
                    'tone' => $connectionPassed ? 'success' : 'secondary',
                    'detail' => 'Use one focused brief for a PSFM service, audience, and channel mix. Keep generated copy internal.',
                    'proof' => 'Campaign output with concept, CTA, channel plan, post drafts, risks, and missing inputs.',
                ],
                [
                    'label' => 'Management approval',
                    'owner' => 'Management',
                    'status' => 'Required',
                    'tone' => 'danger',
                    'detail' => 'Review service scope, city claims, availability wording, images, and CTA before external use.',
                    'proof' => 'Approved copy, owner, final CTA, target page, and any image approval note.',
                ],
                [
                    'label' => 'Prepare approval packet',
                    'owner' => 'Admin / Marketing',
                    'status' => 'Manual packet',
                    'tone' => 'primary',
                    'detail' => 'Create internal approval items for Google Business Profile, LinkedIn, website/news, and WhatsApp where relevant.',
                    'proof' => 'Approval packet in Automation Center with platform, copy, CTA, owner, and guardrail.',
                ],
                [
                    'label' => 'Manual publishing evidence',
                    'owner' => 'Publisher',
                    'status' => 'External action',
                    'tone' => 'dark',
                    'detail' => 'Publish only from the correct logged-in Google/social/account after final preview and approval.',
                    'proof' => 'Public URL or screenshot, account used, date/time, and next follow-up evidence.',
                ],
            ],
        ];
    }

    private function connectionProofPack(array $latestConnectionTest, bool $connectionPassed, bool $ready): array
    {
        $status = $connectionPassed ? 'Verified' : ($ready ? 'Proof required' : 'Configuration required');
        $tone = $connectionPassed ? 'success' : ($ready ? 'warning' : 'danger');

        return [
            'status' => $status,
            'tone' => $tone,
            'summary' => $connectionPassed
                ? 'Campaign Studio has a recorded live OpenAI connection test and can be used for reviewed internal campaign generation.'
                : ($ready
                    ? 'Campaign Studio configuration is present, but management still needs a live connection test before relying on generated assets.'
                    : 'Campaign Studio is not fully configured for live AI generation yet.'),
            'latest_proof' => $latestConnectionTest['detail'] ?? 'No live connection proof is available yet.',
            'checked_at' => $latestConnectionTest['checked_at'] ?? null,
            'verified_items' => [
                [
                    'label' => 'Server configuration',
                    'status' => $ready ? 'Ready' : 'Needs setup',
                    'tone' => $ready ? 'success' : 'warning',
                    'proof' => $ready
                        ? 'Campaign Studio is enabled with endpoint, text model, and server-side API key presence.'
                        : 'Confirm CAMPAIGN_STUDIO_ENABLED, OPENAI_API_KEY, endpoint, model, and timeout in server environment.',
                ],
                [
                    'label' => 'Live API proof',
                    'status' => $connectionPassed ? 'Passed' : 'Not passed',
                    'tone' => $connectionPassed ? 'success' : 'secondary',
                    'proof' => $connectionPassed
                        ? ($latestConnectionTest['detail'] ?? 'Latest live connection test passed.')
                        : 'Run the minimal Test OpenAI Connection action before relying on campaign generation.',
                ],
                [
                    'label' => 'Generation boundary',
                    'status' => 'Review-first',
                    'tone' => 'dark',
                    'proof' => 'Campaign Studio can prepare copy, channel plans, image prompts, and direction images for internal approval only.',
                ],
                [
                    'label' => 'External publishing',
                    'status' => 'Manual only',
                    'tone' => 'danger',
                    'proof' => 'Google Business, LinkedIn, WhatsApp, website publishing, ads, and email use require human approval and logged proof.',
                ],
            ],
            'next_actions' => [
                [
                    'label' => $connectionPassed ? 'Generate one reviewed PSFM campaign pack' : 'Record connection proof',
                    'owner' => 'Marketing / Admin',
                    'detail' => $connectionPassed
                        ? 'Use one focused Jeddah service brief, review all claims, and keep the output internal.'
                        : 'Run Test OpenAI Connection, then confirm the success message and log timestamp.',
                ],
                [
                    'label' => 'Prepare approval packet',
                    'owner' => 'Management / Marketing',
                    'detail' => 'Move only approved copy into Google Business, LinkedIn, website/news, WhatsApp, or sales follow-up packets.',
                ],
                [
                    'label' => 'Record manual publishing evidence',
                    'owner' => 'Publisher',
                    'detail' => 'After external manual publishing, record public URL or screenshot, account used, date/time, CTA, and follow-up date.',
                ],
            ],
            'guardrail' => 'Connection proof pack is read-only. It does not call OpenAI, generate copy, create images, publish content, connect accounts, expose API keys, or modify public website content.',
        ];
    }

    public function generate(array $input): array
    {
        if (!config('campaign_studio.enabled')) {
            throw new RuntimeException('Campaign Studio is not enabled.');
        }

        if (blank(config('campaign_studio.api_key'))) {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $campaign = $this->generateText($input);
        $imageResult = $this->generateImages($campaign['image_prompts'] ?? [], $input);
        $campaign['images'] = $imageResult['images'];

        if ($imageResult['warning'] !== null) {
            $campaign['warnings'] = [$imageResult['warning']];
        }

        return $campaign;
    }

    public function testConnection(): array
    {
        if (!config('campaign_studio.enabled')) {
            throw new RuntimeException('Campaign Studio is not enabled.');
        }

        if (blank(config('campaign_studio.api_key'))) {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $payload = $this->openAi->create([
            'model' => config('campaign_studio.text_model', 'gpt-5.5'),
            'instructions' => 'You are a connection tester. Return only JSON confirming the API call works. Do not create marketing copy.',
            'input' => 'Return {"status":"ok","message":"Campaign Studio OpenAI connection verified for PSFM admin."}',
            'text' => $this->openAi->jsonSchemaTextFormat('campaign_studio_connection_test', [
                'type' => 'object',
                'additionalProperties' => false,
                'properties' => [
                    'status' => ['type' => 'string'],
                    'message' => ['type' => 'string'],
                ],
                'required' => ['status', 'message'],
            ]),
        ], null, $this->openAiOptions('campaign_studio_connection_test'));

        if ($payload === null) {
            throw new RuntimeException($this->openAiFailureMessage(
                'OpenAI connection test failed. Check the API key, model access, endpoint, timeout, or account limits.'
            ));
        }

        $decoded = $this->openAi->structuredOutput($payload) ?? [];

        if (($decoded['status'] ?? null) !== 'ok') {
            throw new RuntimeException('OpenAI connection test returned an unexpected response.');
        }

        return [
            'status' => 'ok',
            'message' => Str::limit((string) ($decoded['message'] ?? 'Campaign Studio OpenAI connection verified.'), 180, ''),
            'model' => (string) config('campaign_studio.text_model', 'gpt-5.5'),
            'endpoint' => (string) config('campaign_studio.endpoint'),
            'checked_at' => now()->timezone('Asia/Riyadh')->format('Y-m-d H:i'),
        ];
    }

    public function recordConnectionTest(string $status, string $message, array $context = []): void
    {
        if (!Schema::hasTable('seo_generation_logs')) {
            return;
        }

        SeoGenerationLog::create([
            'action' => 'campaign_studio_connection_test',
            'status' => $status,
            'message' => Str::limit($message, 500, ''),
            'context' => array_merge([
                'model' => (string) config('campaign_studio.text_model', 'gpt-5.5'),
                'endpoint' => (string) config('campaign_studio.endpoint'),
                'guardrail' => 'Connection test only. No campaign copy, image generation, public post, message send, connector action, or API key exposure.',
            ], $context),
        ]);
    }

    public function latestConnectionTest(): array
    {
        $log = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'campaign_studio_connection_test')->latest('id')->first()
            : null;

        if (!$log) {
            return [
                'status' => 'not_recorded',
                'status_label' => 'Not tested',
                'tone' => 'secondary',
                'checked_at' => null,
                'message' => 'No live Campaign Studio connection test has been recorded yet.',
                'detail' => 'Use Test OpenAI Connection after configuring the API key to record management evidence.',
            ];
        }

        $passed = $log->status === 'passed';
        $checkedAt = $log->created_at?->timezone('Asia/Riyadh')->format('Y-m-d H:i');

        return [
            'status' => $log->status,
            'status_label' => $passed ? 'Passed' : 'Needs review',
            'tone' => $passed ? 'success' : 'warning',
            'checked_at' => $checkedAt,
            'message' => $log->message ?: 'Campaign Studio connection test recorded.',
            'detail' => trim(($passed ? 'Latest test passed' : 'Latest test needs review') . ($checkedAt ? " at {$checkedAt} Asia/Riyadh." : '.') . ' ' . ($log->message ?: '')),
            'context' => (array) ($log->context ?? []),
        ];
    }

    private function generateText(array $input): array
    {
        $payload = $this->openAi->create([
            'model' => config('campaign_studio.text_model', 'gpt-5.5'),
            'instructions' => $this->instructions(),
            'input' => $this->campaignInput($input),
            'text' => $this->openAi->jsonSchemaTextFormat('campaign_concept_studio_output', $this->schema()),
        ], null, $this->openAiOptions('campaign_studio_text_generation'));

        if ($payload === null) {
            Log::warning('Campaign Studio text generation failed');

            throw new RuntimeException($this->openAiFailureMessage(
                'The campaign concept could not be generated. Please try again shortly.'
            ));
        }

        $decoded = $this->openAi->structuredOutput($payload) ?? [];

        if (!$this->isValidCampaignOutput($decoded)) {
            Log::warning('Campaign Studio returned an invalid text payload', [
                'payload' => Str::limit(json_encode($payload), 1000, ''),
            ]);

            throw new RuntimeException('The campaign concept response was incomplete. Please try again.');
        }

        return [
            'concept' => Str::limit(trim($decoded['concept']), 1200, ''),
            'readiness_score' => max(0, min(100, (int) ($decoded['readiness_score'] ?? 0))),
            'strategic_angle' => Str::limit(trim((string) ($decoded['strategic_angle'] ?? '')), 700, ''),
            'primary_cta' => Str::limit(trim((string) ($decoded['primary_cta'] ?? '')), 160, ''),
            'next_best_action' => Str::limit(trim((string) ($decoded['next_best_action'] ?? '')), 220, ''),
            'audience_pain_points' => array_slice($this->stringList($decoded['audience_pain_points'] ?? []), 0, 6),
            'copy_variants' => array_slice($decoded['copy_variants'], 0, 3),
            'channel_plan' => array_slice($this->channelPlan($decoded['channel_plan'] ?? []), 0, 7),
            'post_drafts' => array_slice($this->postDrafts($decoded['post_drafts'] ?? []), 0, 6),
            'measurement_plan' => array_slice($this->stringList($decoded['measurement_plan'] ?? []), 0, 8),
            'risk_guardrails' => array_slice($this->stringList($decoded['risk_guardrails'] ?? []), 0, 8),
            'missing_inputs' => array_slice($this->stringList($decoded['missing_inputs'] ?? []), 0, 8),
            'launch_checklist' => array_slice($decoded['launch_checklist'], 0, 10),
            'image_prompts' => array_slice($decoded['image_prompts'], 0, 4),
        ];
    }

    private function generateImages(array $prompts, array $input): array
    {
        $images = [];
        $failedAttempts = 0;
        $limit = max(0, min((int) config('campaign_studio.image_count', 2), count($prompts)));

        foreach (array_slice($prompts, 0, $limit) as $prompt) {
            try {
                $payload = $this->openAi->create([
                    'model' => config('campaign_studio.text_model', 'gpt-5.5'),
                    'input' => $this->imageInput($prompt, $input),
                    'tools' => [[
                        'type' => 'image_generation',
                        'model' => config('campaign_studio.image_model', 'gpt-image-2'),
                        'size' => config('campaign_studio.image_size', '1024x1024'),
                        'quality' => config('campaign_studio.image_quality', 'medium'),
                    ]],
                ], null, $this->openAiOptions('campaign_studio_image_generation'));

                if ($payload === null) {
                    Log::warning('Campaign Studio image generation failed');
                    $failedAttempts++;

                    continue;
                }

                $image = $this->extractImage($payload);

                if ($image !== null) {
                    $images[] = [
                        'prompt' => $prompt,
                        'data_url' => 'data:image/png;base64,' . $image,
                    ];
                }
                if ($image === null) {
                    $failedAttempts++;
                }
            } catch (\Throwable $exception) {
                $failedAttempts++;
                Log::warning('Campaign Studio image generation exception', [
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return [
            'images' => $images,
            'warning' => $this->imageWarning($limit, count($images), $failedAttempts),
        ];
    }

    private function imageWarning(int $requested, int $generated, int $failedAttempts): ?string
    {
        if ($requested <= 0 || $failedAttempts <= 0) {
            return null;
        }

        if ($generated === 0) {
            return 'Campaign copy was generated, but image generation did not return usable images. ' . $this->openAiFailureMessage('Check image model access, account limits, or API response logs.');
        }

        return 'Campaign copy was generated, but only ' . $generated . ' of ' . $requested . ' requested image(s) returned usable output. Review image model access, account limits, or API response logs before publishing.';
    }

    private function openAiFailureMessage(string $fallback): string
    {
        $failure = $this->openAi->lastFailure();

        if (!$failure) {
            return $fallback;
        }

        if (($failure['type'] ?? null) === 'configuration') {
            return (string) ($failure['message'] ?? 'OPENAI_API_KEY is not configured.');
        }

        if (($failure['type'] ?? null) === 'transport') {
            return 'OpenAI could not be reached from the server. Check outbound network access, DNS, firewall rules, and the configured Responses endpoint.';
        }

        $status = (int) ($failure['status'] ?? 0);
        $body = strtolower((string) ($failure['body'] ?? ''));
        $json = (array) ($failure['json'] ?? []);
        $errorCode = strtolower((string) data_get($json, 'error.code', ''));
        $errorMessage = strtolower((string) data_get($json, 'error.message', ''));
        $combined = trim($errorCode . ' ' . $errorMessage . ' ' . $body);

        if ($status === 401 || str_contains($combined, 'invalid_api_key')) {
            return 'OpenAI request is not authenticated. Check the server OPENAI_API_KEY value and project scope.';
        }

        if (str_contains($combined, 'insufficient_quota') || str_contains($combined, 'quota') || str_contains($combined, 'credits') || str_contains($combined, 'billing')) {
            return 'OpenAI API quota, credits, or spend limit appears exhausted. Review API billing and organization limits before generating again.';
        }

        if ($status === 429 || str_contains($combined, 'rate_limit')) {
            return 'OpenAI rate limit reached. Wait briefly, reduce generation volume, and retry.';
        }

        if ($status === 403 || str_contains($combined, 'model_not_found') || str_contains($combined, 'permission') || str_contains($combined, 'access')) {
            return 'OpenAI request reached the API, but the configured key, project, organization, or model access needs review.';
        }

        if ($status >= 500) {
            return 'OpenAI returned a temporary server error. Retry after a short wait and review API status if it continues.';
        }

        if ($status > 0) {
            return "OpenAI request failed with HTTP {$status}. Check the API key, endpoint, model, project, and account limits.";
        }

        return $fallback;
    }

    private function instructions(): string
    {
        return <<<'PROMPT'
You are a senior GCC marketing strategist and creative director.
Create practical, premium campaign output for B2B and service-led marketing teams.
Keep wording concise, conversion-focused, culturally suitable for Saudi Arabia and GCC markets, and ready for human-reviewed marketing execution.
For PSFM, frame campaigns around facility management, manpower supply, cleaning, housekeeping, HVAC, electrical, plumbing, civil works, renovation, contracting, vendor enquiries, and career enquiries.
The audience includes commercial, industrial, hospitality, construction, retail, residential compound, and corporate decision-makers in Saudi Arabia.
Support English and Arabic content direction where useful, but keep outputs inside the requested JSON schema.
Do not describe PSFM as a product seller, shop, ecommerce store, order platform, or delivery business.
Do not invent regulated claims, official partnerships, client names, guaranteed results, prices, employment guarantees, visa promises, or approvals.
Do not generate auto-backlink plans, mass outreach, public publishing instructions, route/canonical changes, duplicate low-quality content, or unsupported SEO guarantees.
Generated output is draft material only; recommend missing inputs and approval steps before any public use.
Return only JSON that matches the requested schema.
PROMPT;
    }

    private function campaignInput(array $input): string
    {
        return json_encode([
            'campaign_brief' => $input['brief'],
            'target_audience' => $input['target_audience'],
            'service_offer_details' => $input['product_details'],
            'tone' => $input['tone'],
            'channels' => array_values($input['channels']),
            'psfm_tracking' => [
                'meta_pixel' => '1630089517701183',
                'gtm_web_container' => 'GTM-MS6TGLWB',
                'primary_events' => ['Lead', 'Contact', 'SubmitApplication'],
            ],
            'requirements' => [
                'concise_campaign_concept',
                'exactly_three_headline_body_copy_variants',
                'launch_checklist',
                'image_prompts_for_campaign_direction',
                'include_meta_ads_launch_notes_when_meta_ads_is_selected',
                'readiness_score_from_0_to_100',
                'strategic_angle_for_sales_and_management',
                'primary_cta_and_next_best_action',
                'channel_plan_for_selected_channels_only',
                'google_business_and_social_post_drafts_for_manual_approval',
                'measurement_plan_with_psfm_events',
                'risk_guardrails_for_claim_safety',
                'missing_inputs_to_collect_before_launch',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function imageInput(string $prompt, array $input): string
    {
        return collect([
            'Generate one polished campaign direction image for this marketing campaign.',
            'Use the image prompt as the primary creative direction.',
            'Avoid fake logos, unreadable small text, public authority seals, government marks, or unverifiable claims.',
            'Campaign brief: ' . $input['brief'],
            'Audience: ' . $input['target_audience'],
            'Service offer details: ' . $input['product_details'],
            'Tone: ' . $input['tone'],
            'Channels: ' . implode(', ', $input['channels']),
            'Image prompt: ' . $prompt,
        ])->implode("\n");
    }

    private function schema(): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'concept' => [
                    'type' => 'string',
                    'description' => 'A concise campaign concept in 2 to 4 sentences.',
                ],
                'readiness_score' => [
                    'type' => 'integer',
                    'description' => 'Campaign readiness score from 0 to 100 based on brief completeness, channel fit, offer clarity, and measurement readiness.',
                    'minimum' => 0,
                    'maximum' => 100,
                ],
                'strategic_angle' => [
                    'type' => 'string',
                    'description' => 'The management-level strategic angle behind the campaign.',
                ],
                'primary_cta' => [
                    'type' => 'string',
                    'description' => 'The recommended primary call to action for the campaign.',
                ],
                'next_best_action' => [
                    'type' => 'string',
                    'description' => 'The single next action the PSFM team should take before launch.',
                ],
                'audience_pain_points' => [
                    'type' => 'array',
                    'description' => 'Key pain points the campaign should address for the target audience.',
                    'items' => ['type' => 'string'],
                ],
                'copy_variants' => [
                    'type' => 'array',
                    'description' => 'Exactly three campaign copy options.',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'headline' => ['type' => 'string'],
                            'body' => ['type' => 'string'],
                        ],
                        'required' => ['headline', 'body'],
                    ],
                ],
                'channel_plan' => [
                    'type' => 'array',
                    'description' => 'One practical channel plan item for each selected campaign channel.',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'channel' => ['type' => 'string'],
                            'objective' => ['type' => 'string'],
                            'recommended_message' => ['type' => 'string'],
                            'tracking_event' => ['type' => 'string'],
                        ],
                        'required' => ['channel', 'objective', 'recommended_message', 'tracking_event'],
                    ],
                ],
                'post_drafts' => [
                    'type' => 'array',
                    'description' => 'Manual approval post drafts for Google Business Profile and selected social or owned channels. Include Google Business Profile whenever local service relevance is present.',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'platform' => ['type' => 'string'],
                            'title' => ['type' => 'string'],
                            'body' => ['type' => 'string'],
                            'cta' => ['type' => 'string'],
                            'approval_note' => ['type' => 'string'],
                        ],
                        'required' => ['platform', 'title', 'body', 'cta', 'approval_note'],
                    ],
                ],
                'measurement_plan' => [
                    'type' => 'array',
                    'description' => 'Measurement and reporting steps using PSFM lead events where relevant.',
                    'items' => ['type' => 'string'],
                ],
                'risk_guardrails' => [
                    'type' => 'array',
                    'description' => 'Claim-safety and approval guardrails before launch.',
                    'items' => ['type' => 'string'],
                ],
                'missing_inputs' => [
                    'type' => 'array',
                    'description' => 'Information the team should collect before campaign launch. Use an empty array only if the brief is complete.',
                    'items' => ['type' => 'string'],
                ],
                'launch_checklist' => [
                    'type' => 'array',
                    'description' => 'Practical launch tasks for the marketing team.',
                    'items' => ['type' => 'string'],
                ],
                'image_prompts' => [
                    'type' => 'array',
                    'description' => 'Image generation prompts aligned to the campaign direction.',
                    'items' => ['type' => 'string'],
                ],
            ],
            'required' => [
                'concept',
                'readiness_score',
                'strategic_angle',
                'primary_cta',
                'next_best_action',
                'audience_pain_points',
                'copy_variants',
                'channel_plan',
                'post_drafts',
                'measurement_plan',
                'risk_guardrails',
                'missing_inputs',
                'launch_checklist',
                'image_prompts',
            ],
        ];
    }

    private function extractImage(array $payload): ?string
    {
        foreach ((array) Arr::get($payload, 'output', []) as $item) {
            if (Arr::get($item, 'type') === 'image_generation_call' && is_string(Arr::get($item, 'result'))) {
                return $this->normalizeImageData(Arr::get($item, 'result'));
            }
        }

        return $this->extractImageFromTree($payload);
    }

    private function extractImageFromTree(mixed $value): ?string
    {
        if (!is_array($value)) {
            return null;
        }

        foreach (['b64_json', 'image_base64', 'base64', 'result'] as $key) {
            if (is_string($value[$key] ?? null)) {
                $image = $this->normalizeImageData($value[$key]);

                if ($image !== null) {
                    return $image;
                }
            }
        }

        foreach ($value as $child) {
            $image = $this->extractImageFromTree($child);

            if ($image !== null) {
                return $image;
            }
        }

        return null;
    }

    private function normalizeImageData(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, 'data:image/')) {
            $value = Str::after($value, 'base64,');
        }

        return preg_match('/^[A-Za-z0-9+\/=\r\n]+$/', $value) === 1 ? $value : null;
    }

    private function isValidCampaignOutput(array $decoded): bool
    {
        return is_string($decoded['concept'] ?? null)
            && is_numeric($decoded['readiness_score'] ?? null)
            && is_string($decoded['strategic_angle'] ?? null)
            && is_string($decoded['primary_cta'] ?? null)
            && is_string($decoded['next_best_action'] ?? null)
            && is_array($decoded['audience_pain_points'] ?? null)
            && count((array) ($decoded['copy_variants'] ?? [])) >= 3
            && count((array) ($decoded['channel_plan'] ?? [])) > 0
            && count((array) ($decoded['post_drafts'] ?? [])) > 0
            && is_array($decoded['measurement_plan'] ?? null)
            && is_array($decoded['risk_guardrails'] ?? null)
            && is_array($decoded['missing_inputs'] ?? null)
            && count((array) ($decoded['launch_checklist'] ?? [])) > 0
            && count((array) ($decoded['image_prompts'] ?? [])) > 0;
    }

    private function stringList(array $items): array
    {
        return array_values(array_filter(array_map(
            fn ($item) => Str::limit(trim((string) $item), 240, ''),
            $items
        )));
    }

    private function channelPlan(array $items): array
    {
        return array_values(array_filter(array_map(function ($item) {
            if (!is_array($item)) {
                return null;
            }

            return [
                'channel' => Str::limit(trim((string) ($item['channel'] ?? '')), 80, ''),
                'objective' => Str::limit(trim((string) ($item['objective'] ?? '')), 180, ''),
                'recommended_message' => Str::limit(trim((string) ($item['recommended_message'] ?? '')), 240, ''),
                'tracking_event' => Str::limit(trim((string) ($item['tracking_event'] ?? '')), 80, ''),
            ];
        }, $items)));
    }

    private function postDrafts(array $items): array
    {
        return array_values(array_filter(array_map(function ($item) {
            if (!is_array($item)) {
                return null;
            }

            return [
                'platform' => Str::limit(trim((string) ($item['platform'] ?? '')), 80, ''),
                'title' => Str::limit(trim((string) ($item['title'] ?? '')), 120, ''),
                'body' => Str::limit(trim((string) ($item['body'] ?? '')), 900, ''),
                'cta' => Str::limit(trim((string) ($item['cta'] ?? '')), 120, ''),
                'approval_note' => Str::limit(trim((string) ($item['approval_note'] ?? '')), 220, ''),
            ];
        }, $items)));
    }

    private function openAiOptions(string $workflow): array
    {
        return [
            'api_key' => config('campaign_studio.api_key'),
            'endpoint' => config('campaign_studio.endpoint'),
            'timeout' => config('campaign_studio.timeout', 45),
            'max_retries' => config('campaign_studio.max_retries', config('psfm_ai.retry.max_retries', 1)),
            'workflow' => $workflow,
            'prompt_cache_key' => 'psfm-' . str_replace('_', '-', $workflow) . '-v1',
        ];
    }
}
