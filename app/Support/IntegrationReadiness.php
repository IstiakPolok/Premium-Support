<?php

namespace App\Support;

class IntegrationReadiness
{
    public function all(): array
    {
        return collect(config('psfm_integrations.tools', []))
            ->map(fn (array $tool, string $key): array => $this->normalize($key, $tool))
            ->values()
            ->all();
    }

    public function summary(): array
    {
        $items = $this->all();

        return [
            'total' => count($items),
            'configured' => count(array_filter($items, fn (array $item): bool => $item['status'] === 'configured')),
            'missing' => count(array_filter($items, fn (array $item): bool => $item['status'] === 'missing')),
            'error' => count(array_filter($items, fn (array $item): bool => $item['status'] === 'error')),
        ];
    }

    private function normalize(string $key, array $tool): array
    {
        $requiredValues = (array) ($tool['required_values'] ?? []);
        $requiredEnv = array_values((array) ($tool['required_env'] ?? array_keys($requiredValues)));
        $missingEnv = array_values(array_filter($requiredEnv, function (string $name) use ($requiredValues): bool {
            return blank($requiredValues[$name] ?? null);
        }));
        $presentCount = count($requiredEnv) - count($missingEnv);

        $status = match (true) {
            count($requiredEnv) === 0 => 'configured',
            count($missingEnv) === 0 => 'configured',
            $presentCount > 0 && count($missingEnv) > 0 => 'error',
            default => 'missing',
        };

        return [
            'key' => $key,
            'label' => (string) ($tool['label'] ?? str($key)->headline()),
            'category' => (string) ($tool['category'] ?? 'Business tool'),
            'status' => $status,
            'status_label' => match ($status) {
                'configured' => count($requiredEnv) === 0 ? 'Review ready' : 'Configured',
                'error' => 'Setup review',
                default => 'Planning only',
            },
            'tone' => match ($status) {
                'configured' => 'success',
                'error' => 'warning',
                default => 'secondary',
            },
            'required_env' => $requiredEnv,
            'missing_env' => $missingEnv,
            'optional_env' => array_values((array) ($tool['optional_env'] ?? [])),
            'admin_note' => (string) ($tool['admin_note'] ?? 'Configured status only.'),
            'guardrail' => (string) ($tool['guardrail'] ?? 'No connector action is triggered from this status indicator.'),
        ];
    }
}
