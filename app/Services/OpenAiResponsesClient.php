<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OpenAiResponsesClient
{
    private ?array $lastFailure = null;

    public function create(array $payload, ?string $reasoningEffort = null, array $options = []): ?array
    {
        $apiKey = (string) ($options['api_key'] ?? config('psfm_ai.api_key'));

        if (blank($apiKey)) {
            $this->lastFailure = [
                'type' => 'configuration',
                'message' => 'OPENAI_API_KEY is not configured.',
            ];

            return null;
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout((int) ($options['timeout'] ?? config('psfm_ai.timeout', 12)))
                ->post(
                    (string) ($options['endpoint'] ?? config('psfm_ai.endpoint')),
                    $this->withDefaults($payload, $reasoningEffort)
                );
        } catch (\Throwable $exception) {
            $this->lastFailure = [
                'type' => 'transport',
                'message' => $exception->getMessage(),
            ];

            Log::warning('PSFM OpenAI Responses transport failed', [
                'message' => Str::limit($exception->getMessage(), 400, ''),
            ]);

            return null;
        }

        if (!$response->successful()) {
            $this->lastFailure = [
                'type' => 'api',
                'status' => $response->status(),
                'body' => $response->body(),
                'json' => $response->json(),
            ];

            Log::warning('PSFM OpenAI Responses request failed', [
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 400, ''),
            ]);

            return null;
        }

        $json = $response->json();
        $this->lastFailure = null;

        return is_array($json) ? $json : null;
    }

    public function lastFailure(): ?array
    {
        return $this->lastFailure;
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

    public function structuredOutput(array $payload): ?array
    {
        $text = $this->responseText($payload);

        if ($text === '') {
            return null;
        }

        $decoded = json_decode($text, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded) ? $decoded : null;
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

    private function withDefaults(array $payload, ?string $reasoningEffort): array
    {
        $payload['model'] ??= config('psfm_ai.model', 'gpt-5.5');
        $payload['store'] ??= false;

        $reasoningEffort = $this->validReasoningEffort($reasoningEffort);

        if ($reasoningEffort !== null && $this->supportsReasoningEffort((string) $payload['model'])) {
            $payload['reasoning'] = array_merge((array) ($payload['reasoning'] ?? []), [
                'effort' => $reasoningEffort,
            ]);
        }

        return $payload;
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
