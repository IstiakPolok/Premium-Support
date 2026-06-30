<?php

namespace App\Services\DigitalGrowth\Adapters;

interface DigitalGrowthDataAdapter
{
    public function key(): string;

    public function label(): string;

    public function readiness(): array;

    public function import(array $sites = []): array;
}
