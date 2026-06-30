<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OpenAiResponsesClient
{
    private ?array $lastFailure = null;
    private ?array $lastUsage = null;
    private ?string $lastRequestId = null;

    public function create(array $payload, ?string $reasoningEffort = null, array $options = []): ?array
    {
        $apiKey = (string) ($options['api_key'] ?? config('psfm_ai.api_key'));
        $endpoint = (string) ($options['endpoint'] ?? config('psfm_ai.endpoint'));

        if (blank($apiKey)) {
            $this->lastFailure = [
                'type' => 'configuration',
                'message' => 'OPENAI_API_KEY is not configured.',
            ];
            $this->lastUsage = null;
            $this->lastRequestId = null;

            return null;
        }

        $payload = $this->withDefaults($payload, $reasoningEffort, $options);
        $maxRetries = $this->maxRetries($payload, $options);
        $delayMs = max(0, (int) ($options['retry_delay_ms'] ?? config('psfm_ai.retry.delay_ms', 150)));

        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->connectTimeout((int) ($options['connect_timeout'] ?? config('psfm_ai.connect_timeout', 4)))
                    ->timeout((int) ($options['timeout'] ?? config('psfm_ai.timeout', 12)))
                    ->post($endpoint, $payload);
            } catch (\Throwable $exception) {
                $this->lastFailure = [
                    'type' => 'transport',
                    'retryable' => true,
                    'attempt' => $attempt + 1,
                    'max_attempts' => $maxRetries + 1,
                    'message' => $exception->getMessage(),
                ];
                $this->lastUsage = null;
                $this->lastRequestId = null;

                if ($attempt < $maxRetries) {
                    $this->sleepBeforeRetry($delayMs, $attempt);
                    continue;
                }

                Log::warning('PSFM OpenAI Responses transport failed', [
                    'attempts' => $attempt + 1,
                    'workflow' => $options['workflow'] ?? null,
                    'message' => Str::limit($exception->getMessage(), 400, ''),
                ]);

                return null;
            }

            $this->lastRequestId = $this->responseRequestId($response);
            $this->lastUsage = is_array($response->json('usage')) ? $response->json('usage') : null;

            if (!$response->successful()) {
                $retryable = $this->isRetryableStatus($response->status());
                $this->lastFailure = [
                    'type' => 'api',
                    'retryable' => $retryable,
                    'attempt' => $attempt + 1,
                    'max_attempts' => $maxRetries + 1,
                    'status' => $response->status(),
                    'request_id' => $this->lastRequestId,
                    'body' => $response->body(),
                    'json' => $response->json(),
                ];

                if ($retryable && $attempt < $maxRetries) {
                    $this->sleepBeforeRetry($delayMs, $attempt);
                    continue;
                }

                Log::warning('PSFM OpenAI Responses request failed', [
                    'status' => $response->status(),
                    'attempts' => $attempt + 1,
                    'workflow' => $options['workflow'] ?? null,
                    'request_id' => $this->lastRequestId,
                    'body' => Str::limit($response->body(), 400, ''),
                ]);

                return null;
            }

            $json = $response->json();
            $this->lastFailure = null;

            return is_array($json) ? $json : null;
        }

        return null;
    }

    public function lastFailure(): ?array
    {
        return $this->lastFailure;
    }

    public function lastUsage(): ?array
    {
        return $this->lastUsage;
    }

    public function lastRequestId(): ?string
    {
        return $this->lastRequestId;
    }

    public function responseText(array $payload): string
    {
        $direct = trim((string) data_get($payload, 'output_text', ''));

        if ($direct !== '') {
            return $direct;
        }

        $parts = [];

        foreach ((array) data_get($payload, 'output', []) as $item) {
            foreach ((array) data_get($item, 'content', []) as $content) {
                $text = data_get($content, 'text');

                if (is_string($text) && trim($text) !== '') {
                    $parts[] = trim($text);
                }
            }
        }

        return trim(implode("\n\n", $parts));
    }

    public function refusalText(array $payload): string
    {
        $parts = [];

        foreach ((array) data_get($payload, 'output', []) as $item) {
            foreach ((array) data_get($item, 'content', []) as $content) {
                $refusal = data_get($content, 'refusal');

                if (is_string($refusal) && trim($refusal) !== '') {
                    $parts[] = trim($refusal);
                }
            }
        }

        return trim(implode("\n\n", $parts));
    }

    public function structuredOutput(array $payload): ?array
    {
        $refusal = $this->refusalText($payload);

        if ($refusal !== '') {
            $this->lastFailure = [
                'type' => 'model_refusal',
                'message' => Str::limit($refusal, 500, ''),
                'request_id' => $this->lastRequestId,
            ];

            return null;
        }

        $text = $this->responseText($payload);

        if ($text === '') {
            $this->lastFailure = [
                'type' => 'empty_output',
                'message' => 'OpenAI returned no usable text output.',
                'request_id' => $this->lastRequestId,
            ];

            return null;
        }

        $decoded = json_decode($text, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        $this->lastFailure = [
            'type' => 'invalid_structured_output',
            'message' => json_last_error_msg(),
            'request_id' => $this->lastRequestId,
            'output_preview' => Str::limit($text, 500, ''),
        ];

        return null;
    }

    public function jsonSchemaTextFormat(string $name, array $schema): array
    {
        return [
            'format' => [
                'type' => 'json_schema',
                'name' => $name,
                'schema' => $schema,
                'strict' => true,
            ],
        ];
    }

    private function withDefaults(array $payload, ?string $reasoningEffort, array $options = []): array
    {
        $payload['model'] ??= config('psfm_ai.model', 'gpt-5.5');
        $payload['store'] ??= false;

        if (!empty($options['workflow'])) {
            $payload['metadata'] = array_merge((array) ($payload['metadata'] ?? []), [
                'workflow' => Str::limit((string) $options['workflow'], 64, ''),
            ]);
        }

        if (!empty($options['prompt_cache_key']) && (bool) config('psfm_ai.cache.prompt_cache_key_enabled', false)) {
            $payload['prompt_cache_key'] = (string) $options['prompt_cache_key'];
        }

        $reasoningEffort = $this->validReasoningEffort($reasoningEffort);

        if ($reasoningEffort !== null && $this->supportsReasoningEffort((string) $payload['model'])) {
            $payload['reasoning'] = array_merge((array) ($payload['reasoning'] ?? []), [
                'effort' => $reasoningEffort,
            ]);
        }

        return $payload;
    }

    private function maxRetries(array $payload, array $options): int
    {
        $maxRetries = max(0, (int) ($options['max_retries'] ?? config('psfm_ai.retry.max_retries', 1)));

        if ($this->usesImageGeneration($payload)) {
            return min($maxRetries, max(0, (int) config('psfm_ai.retry.image_max_retries', 1)));
        }

        return $maxRetries;
    }

    private function isRetryableStatus(int $status): bool
    {
        return in_array($status, [408, 409, 429], true) || $status >= 500;
    }

    private function usesImageGeneration(array $payload): bool
    {
        foreach ((array) ($payload['tools'] ?? []) as $tool) {
            if (data_get($tool, 'type') === 'image_generation') {
                return true;
            }
        }

        return false;
    }

    private function sleepBeforeRetry(int $delayMs, int $attempt): void
    {
        if ($delayMs <= 0) {
            return;
        }

        usleep($delayMs * 1000 * max(1, $attempt + 1));
    }

    private function responseRequestId($response): ?string
    {
        foreach (['x-request-id', 'openai-request-id', 'request-id'] as $header) {
            $value = $response->header($header);

            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    private function validReasoningEffort(?string $value): ?string
    {
        $value = trim((string) $value);

        return in_array($value, ['none', 'low', 'medium', 'high', 'xhigh'], true) ? $value : null;
    }

    private function supportsReasoningEffort(string $model): bool
    {
        $model = Str::lower(trim($model));

        if ($model === '') {
            return false;
        }

        return Str::startsWith($model, 'gpt-5')
            || preg_match('/^o[134](?:-|$)/', $model) === 1
            || Str::startsWith($model, 'gpt-oss');
    }
}
