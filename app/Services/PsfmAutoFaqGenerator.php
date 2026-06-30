<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\Faq;
use App\Models\ProgrammaticSeoPage;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmAutoFaqGenerator
{
    public function __construct(
        private readonly PsfmBilingualSeoContentService $bilingual,
        private readonly OpenAiResponsesClient $openAi
    ) {
    }

    public function generate(int $limit = 8): array
    {
        if (!Schema::hasTable('faqs')) {
            return $this->log('failed', 'FAQ table is not available.', [
                'created' => 0,
                'skipped_duplicates' => 0,
                'fallback_used' => true,
            ]);
        }

        $settings = SeoAutomationSetting::current();
        $languageMode = $this->bilingual->normalizeLanguageMode($settings->language_mode ?? SeoAutomationSetting::LANGUAGE_BOTH);
        $contexts = $this->sourceContexts($settings, $limit);
        $items = $this->generateWithOpenAi($contexts, $languageMode);
        $fallbackUsed = false;

        if ($items === []) {
            $items = $this->templateFaqs($contexts, $languageMode);
            $fallbackUsed = true;
        }

        $created = 0;
        $skipped = 0;
        $createdIds = [];

        foreach (array_slice($items, 0, $limit) as $item) {
            $payload = $this->faqPayload($item, $languageMode);
            $hash = $payload['duplicate_hash'];

            if ($this->duplicateExists($hash, $payload['title'], $payload['title_ar'] ?? null)) {
                $skipped++;
                continue;
            }

            $faq = Faq::create($this->filterFaqData($payload));
            $created++;
            $createdIds[] = $faq->id;
        }

        $message = $created > 0
            ? "Auto FAQ generation created {$created} draft FAQ record(s)."
            : 'Auto FAQ generation completed with no new drafts because all candidate FAQs already exist.';

        if ($fallbackUsed) {
            $message .= ' Template fallback was used because AI generation is not configured or did not return usable output.';
        }

        return $this->log('completed', $message, [
            'created' => $created,
            'created_ids' => $createdIds,
            'skipped_duplicates' => $skipped,
            'fallback_used' => $fallbackUsed,
            'language_mode' => $languageMode,
        ]);
    }

    public function snapshot(): array
    {
        $latestLog = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'auto_generate_faqs')->latest('id')->first()
            : null;

        return [
            'generated_total' => $this->faqCount(fn ($query) => $query->where('is_generated_draft', true)),
            'generated_drafts' => $this->faqCount(fn ($query) => $query->where('is_generated_draft', true)->where('status', 0)),
            'generated_pending' => $this->faqCount(fn ($query) => $query->where('is_generated_draft', true)->where('status', 2)),
            'generated_active' => $this->faqCount(fn ($query) => $query->where('is_generated_draft', true)->where('status', 1)),
            'latest_status' => $latestLog->status ?? null,
            'latest_message' => $latestLog->message ?? null,
            'latest_context' => (array) ($latestLog->context ?? []),
            'next_action' => $this->nextAction($latestLog),
        ];
    }

    private function sourceContexts(SeoAutomationSetting $settings, int $limit): array
    {
        $contexts = [];
        $services = array_values(array_filter((array) $settings->target_services)) ?: [
            'Facility Management',
            'Manpower Supply',
            'Cleaning Services',
            'HVAC Maintenance',
        ];
        $cities = array_values(array_filter((array) $settings->target_cities)) ?: [
            'Jeddah',
            'Riyadh',
            'Dammam',
            'Khobar',
        ];

        foreach ($services as $index => $service) {
            $contexts[] = [
                'source_type' => 'settings_service',
                'source_id' => null,
                'service' => $service,
                'city' => $cities[$index % count($cities)],
                'topic' => "{$service} in Saudi Arabia",
            ];

            if (count($contexts) >= $limit) {
                return $contexts;
            }
        }

        if (Schema::hasTable('seo_topic_queues')) {
            SeoTopicQueue::whereIn('status', ['queued', 'generated'])
                ->latest('id')
                ->limit($limit)
                ->get()
                ->each(function (SeoTopicQueue $topic) use (&$contexts, $cities) {
                    $contexts[] = [
                        'source_type' => 'seo_topic',
                        'source_id' => $topic->id,
                        'service' => $topic->category ?: $topic->target_service_slug ?: 'Facility Management',
                        'city' => $topic->target_city ?: $cities[array_rand($cities)],
                        'topic' => $topic->title,
                    ];
                });
        }

        if (Schema::hasTable('blogs')) {
            Blog::where('is_generated_draft', true)
                ->latest('id')
                ->limit($limit)
                ->get()
                ->each(function (Blog $blog) use (&$contexts, $cities) {
                    $contexts[] = [
                        'source_type' => 'generated_blog_draft',
                        'source_id' => $blog->id,
                        'service' => $blog->categories ?: 'Facility Management',
                        'city' => $cities[array_rand($cities)],
                        'topic' => $blog->title,
                    ];
                });
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            ProgrammaticSeoPage::where('status', 'draft')
                ->latest('id')
                ->limit($limit)
                ->get()
                ->each(function (ProgrammaticSeoPage $page) use (&$contexts) {
                    $contexts[] = [
                        'source_type' => 'programmatic_seo_page',
                        'source_id' => $page->id,
                        'service' => $page->service ?: 'Facility Management',
                        'city' => $page->city ?: 'Saudi Arabia',
                        'topic' => $page->h1 ?: $page->seo_title ?: $page->service,
                    ];
                });
        }

        return array_slice($contexts, 0, $limit);
    }

    private function generateWithOpenAi(array $contexts, string $languageMode): array
    {
        if (blank(config('psfm_ai.api_key'))) {
            return [];
        }

        $response = $this->openAi->create([
            'model' => config('psfm_ai.models.faq', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'Generate concise PSFM facility management FAQ drafts for Saudi Arabia. Return valid JSON only. Do not claim awards, certifications, government approvals, rankings, or named clients.',
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'language_mode' => $languageMode,
                        'business' => 'Premium Support Facility Management Ltd, Saudi Arabia',
                        'contexts' => $contexts,
                        'required_fields' => ['question_en', 'answer_en', 'question_ar', 'answer_ar', 'service', 'city', 'source_type', 'source_id'],
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ],
            'text' => $this->openAi->jsonSchemaTextFormat('psfm_faq_drafts', [
                'type' => 'object',
                'additionalProperties' => false,
                'properties' => [
                    'faqs' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'additionalProperties' => false,
                            'properties' => [
                                'question_en' => ['type' => 'string'],
                                'answer_en' => ['type' => 'string'],
                                'question_ar' => ['type' => 'string'],
                                'answer_ar' => ['type' => 'string'],
                                'service' => ['type' => 'string'],
                                'city' => ['type' => 'string'],
                                'source_type' => ['type' => 'string'],
                                'source_id' => ['type' => ['integer', 'null']],
                            ],
                            'required' => ['question_en', 'answer_en', 'question_ar', 'answer_ar', 'service', 'city', 'source_type', 'source_id'],
                        ],
                    ],
                ],
                'required' => ['faqs'],
            ]),
        ], 'low', [
            'workflow' => 'auto_faq_drafts',
            'timeout' => config('psfm_ai.structured.timeout', config('psfm_ai.timeout', 12)),
            'prompt_cache_key' => 'psfm-auto-faq-drafts-v1',
        ]);

        $structured = is_array($response) ? $this->openAi->structuredOutput($response) : null;
        $faqs = (array) ($structured['faqs'] ?? []);

        return array_values(array_filter($faqs, fn ($item) => is_array($item)));
    }

    private function templateFaqs(array $contexts, string $languageMode): array
    {
        return collect($contexts)
            ->map(function (array $context) use ($languageMode) {
                $service = $this->cleanService((string) ($context['service'] ?? 'Facility Management'));
                $city = (string) ($context['city'] ?? 'Saudi Arabia');
                $serviceAr = $this->bilingual->arabicService($service);
                $cityAr = $this->bilingual->arabicCity($city);

                return [
                    'question_en' => "Can PSFM support {$service} requirements in {$city}?",
                    'answer_en' => "Yes. PSFM can review {$service} requirements in {$city} based on site type, service scope, schedule, manpower needs, access rules, and operational readiness.",
                    'question_ar' => "هل يمكن لـ PSFM دعم متطلبات {$serviceAr} في {$cityAr}؟",
                    'answer_ar' => "نعم، يمكن لفريق PSFM مراجعة متطلبات {$serviceAr} في {$cityAr} بحسب نوع الموقع ونطاق الخدمة والجدول المطلوب واحتياج القوى العاملة ومتطلبات الدخول والتشغيل.",
                    'service' => $service,
                    'city' => $city,
                    'source_type' => $context['source_type'] ?? 'template',
                    'source_id' => $context['source_id'] ?? null,
                    'language_mode' => $languageMode,
                ];
            })
            ->values()
            ->all();
    }

    private function faqPayload(array $item, string $languageMode): array
    {
        $includesEnglish = $this->bilingual->includesEnglish($languageMode);
        $includesArabic = $this->bilingual->includesArabic($languageMode);
        $questionEn = trim((string) ($item['question_en'] ?? 'Can PSFM review this facility support requirement?'));
        $answerEn = trim((string) ($item['answer_en'] ?? 'Yes. PSFM can review the service scope, location, schedule, manpower needs, and operational requirements before proposing the suitable support path.'));
        $questionAr = trim((string) ($item['question_ar'] ?? 'هل يمكن لـ PSFM مراجعة هذا الاحتياج التشغيلي؟'));
        $answerAr = trim((string) ($item['answer_ar'] ?? 'نعم، يمكن لفريق PSFM مراجعة نطاق الخدمة والموقع والجدول واحتياج القوى العاملة والمتطلبات التشغيلية قبل تحديد مسار الدعم المناسب.'));
        $primaryQuestion = $includesEnglish ? $questionEn : "Arabic FAQ Draft - " . substr(sha1($questionAr), 0, 10);
        $description = '<p>' . e($answerEn) . '</p>';
        $descriptionAr = '<p dir="rtl">' . e($answerAr) . '</p>';
        $hash = $this->duplicateHash($questionEn, $questionAr, (string) ($item['service'] ?? ''), (string) ($item['city'] ?? ''));
        $metaTitle = Str::limit($primaryQuestion . ' | PSFM FAQ', 70, '');
        $metaDescription = Str::limit(strip_tags($answerEn), 160, '');
        $metaTitleAr = Str::limit($questionAr . ' | أسئلة PSFM', 70, '');
        $metaDescriptionAr = Str::limit(strip_tags($answerAr), 160, '');

        return [
            'title' => $primaryQuestion,
            'title_ar' => $includesArabic ? $questionAr : null,
            'slug' => $this->uniqueSlug($primaryQuestion),
            'description' => $description,
            'description_ar' => $includesArabic ? $descriptionAr : null,
            'status' => 0,
            'meta_title' => $includesEnglish ? $metaTitle : null,
            'meta_keywords' => $includesEnglish ? $this->englishKeywords((string) ($item['service'] ?? ''), (string) ($item['city'] ?? '')) : null,
            'meta_description' => $includesEnglish ? $metaDescription : null,
            'meta_title_ar' => $includesArabic ? $metaTitleAr : null,
            'meta_keywords_ar' => $includesArabic ? $this->arabicKeywords((string) ($item['service'] ?? ''), (string) ($item['city'] ?? '')) : null,
            'meta_description_ar' => $includesArabic ? $metaDescriptionAr : null,
            'is_generated_draft' => true,
            'generated_by' => 'seo:auto-generate-faqs',
            'language_mode' => $languageMode,
            'source_type' => $item['source_type'] ?? 'template',
            'source_id' => $item['source_id'] ?? null,
            'source_context' => [
                'service' => $item['service'] ?? null,
                'city' => $item['city'] ?? null,
            ],
            'review_notes' => 'Generated as draft for admin review. Verify wording before changing status to Active.',
            'seo_score' => $this->score($questionEn, $answerEn),
            'seo_score_en' => $includesEnglish ? $this->score($questionEn, $answerEn) : null,
            'seo_score_ar' => $includesArabic ? $this->score($questionAr, $answerAr, 'ar') : null,
            'duplicate_hash' => $hash,
        ];
    }

    private function duplicateExists(string $hash, string $questionEn, ?string $questionAr): bool
    {
        $query = Faq::query();

        if (Schema::hasColumn('faqs', 'duplicate_hash')) {
            $query->where('duplicate_hash', $hash);
        } else {
            $query->whereRaw('LOWER(title) = ?', [Str::lower($questionEn)]);
        }

        if ($query->exists()) {
            return true;
        }

        if ($questionAr && Schema::hasColumn('faqs', 'title_ar') && Faq::whereRaw('LOWER(title_ar) = ?', [Str::lower($questionAr)])->exists()) {
            return true;
        }

        return Faq::whereRaw('LOWER(title) = ?', [Str::lower($questionEn)])->exists();
    }

    private function duplicateHash(string $questionEn, string $questionAr, string $service, string $city): string
    {
        return hash('sha256', Str::lower(trim($questionEn . '|' . $questionAr . '|' . $service . '|' . $city)));
    }

    private function uniqueSlug(string $question): string
    {
        $base = Str::slug($question) ?: 'psfm-generated-faq';
        $slug = $base;
        $counter = 2;

        while (Faq::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function cleanService(string $service): string
    {
        $service = str_replace('-', ' ', $service);

        return Str::headline($service ?: 'Facility Management');
    }

    private function englishKeywords(string $service, string $city): string
    {
        return implode(', ', array_filter([
            "{$service} Saudi Arabia",
            "{$service} {$city}",
            'facility management company in Saudi Arabia',
            'PSFM Saudi Arabia',
        ]));
    }

    private function arabicKeywords(string $service, string $city): string
    {
        $serviceAr = $this->bilingual->arabicService($service);
        $cityAr = $this->bilingual->arabicCity($city);

        return implode('، ', [
            "{$serviceAr} في {$cityAr}",
            "{$serviceAr} في السعودية",
            'شركة إدارة مرافق في السعودية',
            'PSFM السعودية',
        ]);
    }

    private function score(string $question, string $answer, string $locale = 'en'): int
    {
        $score = 40;
        $score += Str::length($question) >= ($locale === 'ar' ? 18 : 25) ? 20 : 0;
        $score += Str::length(strip_tags($answer)) >= ($locale === 'ar' ? 90 : 110) ? 25 : 10;
        $score += Str::contains(Str::lower($question . ' ' . $answer), ['psfm', 'saudi', 'السعودية']) ? 10 : 0;
        $score += !$this->bilingual->containsUnsafeClaims($question . ' ' . $answer, $locale) ? 5 : 0;

        return min(100, $score);
    }

    private function faqCount(callable $callback): int
    {
        if (!Schema::hasTable('faqs') || !Schema::hasColumn('faqs', 'is_generated_draft')) {
            return 0;
        }

        $query = Faq::query();
        $callback($query);

        return $query->count();
    }

    private function nextAction(?SeoGenerationLog $latestLog): string
    {
        if (!$latestLog) {
            return 'Generate FAQ drafts, then review them in the FAQ admin queue.';
        }

        $context = (array) ($latestLog->context ?? []);

        if (($context['created'] ?? 0) > 0) {
            return 'Review generated FAQ drafts and activate only approved items.';
        }

        if (($context['skipped_duplicates'] ?? 0) > 0) {
            return 'Review existing FAQ coverage before generating more drafts.';
        }

        return 'Check source topics, service drafts, or OpenAI configuration if more FAQ coverage is needed.';
    }

    private function filterFaqData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('faqs', $column))
            ->all();
    }

    private function log(string $status, string $message, array $context): array
    {
        if (Schema::hasTable('seo_generation_logs')) {
            SeoGenerationLog::create([
                'action' => 'auto_generate_faqs',
                'status' => $status,
                'message' => $message,
                'context' => $context,
            ]);
        }

        return [
            'status' => $status,
            'message' => $message,
            'context' => $context,
        ];
    }
}
