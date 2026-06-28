<?php

namespace App\Services;

class GoogleBusinessProfileHoursService
{
    public function officeHoursText(): ?string
    {
        $hours = $this->manualVerifiedHours();

        return $hours['display'] ?? null;
    }

    public function officeHoursRows(): array
    {
        $hours = $this->manualVerifiedHours();

        return $hours['rows'] ?? [];
    }

    public function onlineSupportText(): string
    {
        return config('psfm.contact.support_display', config('psfm.google_business_profile.online_support', '24/7 Customer Service'));
    }

    public function openingHoursSpecification(): ?array
    {
        $hours = $this->manualVerifiedHours();

        return $hours['schema'] ?? null;
    }

    public function previewFromPeriods(array $periods): ?array
    {
        return $this->normalizeHours($periods);
    }

    private function manualVerifiedHours(): ?array
    {
        return $this->normalizeHours([
            ['openDay' => 'SUNDAY', 'openTime' => ['hours' => 8], 'closeTime' => ['hours' => 17]],
            ['openDay' => 'MONDAY', 'openTime' => ['hours' => 8], 'closeTime' => ['hours' => 17]],
            ['openDay' => 'TUESDAY', 'openTime' => ['hours' => 8], 'closeTime' => ['hours' => 17]],
            ['openDay' => 'WEDNESDAY', 'openTime' => ['hours' => 8], 'closeTime' => ['hours' => 17]],
            ['openDay' => 'THURSDAY', 'openTime' => ['hours' => 8], 'closeTime' => ['hours' => 17]],
            ['openDay' => 'SATURDAY', 'openTime' => ['hours' => 10], 'closeTime' => ['hours' => 17]],
        ]);
    }

    private function normalizeHours(array $periods): ?array
    {
        $schema = [];
        $periodsByDay = [];

        foreach ($periods as $period) {
            $day = $this->normalizeDay($period['openDay'] ?? null);
            $opens = $this->normalizeTime($period['openTime'] ?? []);
            $closes = $this->normalizeTime($period['closeTime'] ?? []);

            if (!$day || !$opens || !$closes) {
                continue;
            }

            $schema[] = [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => "https://schema.org/{$day}",
                'opens' => $opens,
                'closes' => $closes,
            ];

            $periodsByDay[$day][] = [
                'opens' => $opens,
                'closes' => $closes,
                'display' => $this->formatDisplayTime($opens) . ' – ' . $this->formatDisplayTime($closes),
            ];
        }

        if (empty($schema)) {
            return null;
        }

        $rows = [];

        foreach ($this->orderedDays() as $day) {
            $dayPeriods = $periodsByDay[$day] ?? [];
            $hoursText = empty($dayPeriods)
                ? 'Closed'
                : implode(', ', array_column($dayPeriods, 'display'));

            $rows[] = [
                'day' => $day,
                'hours' => $hoursText,
                'is_closed' => empty($dayPeriods),
            ];
        }

        return [
            'display' => implode(', ', array_map(
                static fn (array $row): string => "{$row['day']} {$row['hours']}",
                $rows
            )),
            'rows' => $rows,
            'schema' => $schema,
        ];
    }

    private function orderedDays(): array
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    }

    private function formatDisplayTime(string $time): string
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));
        $period = $hour >= 12 ? 'PM' : 'AM';
        $displayHour = $hour % 12;
        $displayHour = $displayHour === 0 ? 12 : $displayHour;

        if ($minute === 0) {
            return "{$displayHour} {$period}";
        }

        return sprintf('%d:%02d %s', $displayHour, $minute, $period);
    }

    private function normalizeDay(?string $day): ?string
    {
        if (!$day) {
            return null;
        }

        return ucfirst(strtolower($day));
    }

    private function normalizeTime(array $time): ?string
    {
        if (!isset($time['hours'])) {
            return null;
        }

        $hours = str_pad((string) $time['hours'], 2, '0', STR_PAD_LEFT);
        $minutes = str_pad((string) ($time['minutes'] ?? 0), 2, '0', STR_PAD_LEFT);

        return "{$hours}:{$minutes}";
    }
}
