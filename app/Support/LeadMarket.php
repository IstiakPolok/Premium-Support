<?php

namespace App\Support;

use App\Models\Country;
use App\Models\Contact;
use Illuminate\Support\Str;

class LeadMarket
{
    public const SAUDI = 'saudi';
    public const GCC = 'gcc';
    public const INTERNATIONAL = 'international';
    public const NEEDS_REVIEW = 'needs_review';
    public const OUT_OF_MARKET = 'out_of_market';

    public static function marketOptions(): array
    {
        $priorityMarkets = [
            'saudi-arabia' => 'Saudi Arabia',
            'uae' => 'United Arab Emirates',
            'qatar' => 'Qatar',
            'kuwait' => 'Kuwait',
            'bahrain' => 'Bahrain',
            'oman' => 'Oman',
        ];

        try {
            $countries = Country::query()
                ->orderBy('country_name')
                ->pluck('country_name', 'slug')
                ->filter(fn ($name, $slug) => filled($name) && filled($slug))
                ->mapWithKeys(fn ($name, $slug) => [(string) $slug => (string) $name])
                ->all();
        } catch (\Throwable) {
            $countries = [];
        }

        return $priorityMarkets + $countries;
    }

    public static function allowedKeys(): array
    {
        return array_keys(self::marketOptions());
    }

    public static function label(?string $market): string
    {
        return self::marketOptions()[$market] ?? ($market ? Str::headline($market) : 'Needs Review');
    }

    public static function classify(?string $market, ?string $address = null, ?string $phone = null): array
    {
        $market = self::normalizeMarketKey($market);
        $combined = Str::of(trim(($address ?? '') . ' ' . ($phone ?? '')))->lower()->toString();

        if ($market && isset(self::marketOptions()[$market])) {
            if (self::isSaudiOrGccMarket($market) && !self::looksOutOfMarket($combined)) {
                return [
                    'allowed' => true,
                    'classification' => $market === 'saudi-arabia' ? self::SAUDI : self::GCC,
                    'market' => $market,
                    'label' => self::label($market),
                ];
            }

            if (self::isSaudiOrGccMarket($market) && self::looksOutOfMarket($combined)) {
                return [
                    'allowed' => true,
                    'classification' => self::INTERNATIONAL,
                    'market' => $market,
                    'label' => self::label($market) . ' / International Review',
                    'reason' => 'Selected market and site location do not fully match. Hold for admin review if needed.',
                ];
            }

            return [
                'allowed' => true,
                'classification' => self::INTERNATIONAL,
                'market' => $market,
                'label' => self::label($market),
                'reason' => 'International or non-GCC enquiry accepted for admin review.',
            ];
        }

        if ($market) {
            return [
                'allowed' => true,
                'classification' => self::INTERNATIONAL,
                'market' => $market,
                'label' => self::label($market),
                'reason' => 'Unlisted country or market accepted for admin review.',
            ];
        }

        if (self::looksOutOfMarket($combined)) {
            return [
                'allowed' => true,
                'classification' => self::INTERNATIONAL,
                'market' => null,
                'label' => 'International Review',
                'reason' => 'Detected non-GCC location accepted for admin review.',
            ];
        }

        foreach (self::inferenceRules() as $key => $rules) {
            foreach ($rules['tokens'] as $token) {
                if ($token !== '' && str_contains($combined, $token)) {
                    return [
                        'allowed' => true,
                        'classification' => $rules['classification'],
                        'market' => $key,
                        'label' => self::label($key),
                    ];
                }
            }
        }

        return [
            'allowed' => false,
            'classification' => self::NEEDS_REVIEW,
            'market' => null,
            'label' => 'Needs Review',
            'reason' => 'Service market or GCC site location is unclear.',
        ];
    }

    public static function fromContact(Contact $contact): array
    {
        $context = json_decode((string) $contact->submitted_context, true);
        $context = is_array($context) ? $context : [];

        $classification = $context['market_classification'] ?? null;
        if (in_array($classification, [self::SAUDI, self::GCC, self::INTERNATIONAL], true)) {
            return [
                'allowed' => true,
                'classification' => $classification,
                'market' => $context['service_market'] ?? null,
                'label' => $context['market_label'] ?? match ($classification) {
                    self::SAUDI => 'Saudi Arabia',
                    self::GCC => 'GCC',
                    default => 'International Review',
                },
            ];
        }

        $inferred = self::classify(null, $contact->address, $contact->phone);

        if (!$inferred['allowed']) {
            $inferred['classification'] = self::NEEDS_REVIEW;
            $inferred['label'] = 'Needs Review';
        }

        return $inferred;
    }

    public static function badgeLabel(array $market): string
    {
        return match ($market['classification'] ?? self::NEEDS_REVIEW) {
            self::SAUDI => 'Saudi',
            self::GCC => 'GCC',
            self::INTERNATIONAL => 'International',
            default => 'Needs Review',
        };
    }

    public static function badgeClass(array $market): string
    {
        return match ($market['classification'] ?? self::NEEDS_REVIEW) {
            self::SAUDI => 'bg-success',
            self::GCC => 'bg-info text-dark',
            self::INTERNATIONAL => 'bg-primary',
            default => 'bg-warning text-dark',
        };
    }

    public static function rejectionMessage(?string $locale = null): string
    {
        return $locale === 'ar'
            ? 'يرجى اختيار سوق الخدمة وإدخال موقع العمل بوضوح. سيتم حفظ الطلبات الدولية للمراجعة الإدارية عند الحاجة.'
            : 'Please select the service market and enter a clear site location. International enquiries will be saved for admin review when needed.';
    }

    protected static function blocked(?string $market, string $reason): array
    {
        return [
            'allowed' => false,
            'classification' => self::OUT_OF_MARKET,
            'market' => $market,
            'label' => 'Out of Market',
            'reason' => $reason,
        ];
    }

    protected static function normalizeMarketKey(?string $market): ?string
    {
        if (!is_string($market) || trim($market) === '') {
            return null;
        }

        $value = Str::of($market)->trim()->lower()->toString();
        $slug = Str::slug($value);

        $aliases = [
            'saudi' => 'saudi-arabia',
            'saudi-arabia' => 'saudi-arabia',
            'kingdom-of-saudi-arabia' => 'saudi-arabia',
            'ksa' => 'saudi-arabia',
            'united-arab-emirates' => 'uae',
            'emirates' => 'uae',
            'u-a-e' => 'uae',
            'uae' => 'uae',
            'qatar' => 'qatar',
            'kuwait' => 'kuwait',
            'bahrain' => 'bahrain',
            'oman' => 'oman',
            'bangladesh' => 'bangladesh',
            'bd' => 'bangladesh',
            'united-kingdom' => 'united-kingdom',
            'uk' => 'united-kingdom',
            'thailand' => 'thailand',
            'europe' => 'europe',
        ];

        return $aliases[$slug] ?? $value;
    }

    protected static function isSaudiOrGccMarket(string $market): bool
    {
        return in_array($market, ['saudi-arabia', 'uae', 'qatar', 'kuwait', 'bahrain', 'oman'], true);
    }

    protected static function inferenceRules(): array
    {
        return [
            'saudi-arabia' => [
                'classification' => self::SAUDI,
                'tokens' => [
                    'saudi', 'ksa', 'jeddah', 'riyadh', 'makkah', 'mecca', 'madinah', 'medina',
                    'dammam', 'khobar', 'jubail', 'yanbu', 'taif', 'tabuk', 'abha', 'khamis',
                    'ahsa', 'qassim', 'hail', 'jazan', 'najran', 'baha', 'neom', '+966',
                ],
            ],
            'uae' => [
                'classification' => self::GCC,
                'tokens' => ['uae', 'emirates', 'dubai', 'abu dhabi', 'sharjah', 'ajman', '+971'],
            ],
            'qatar' => [
                'classification' => self::GCC,
                'tokens' => ['qatar', 'doha', '+974'],
            ],
            'kuwait' => [
                'classification' => self::GCC,
                'tokens' => ['kuwait', '+965'],
            ],
            'bahrain' => [
                'classification' => self::GCC,
                'tokens' => ['bahrain', 'manama', '+973'],
            ],
            'oman' => [
                'classification' => self::GCC,
                'tokens' => ['oman', 'muscat', '+968'],
            ],
        ];
    }

    protected static function looksOutOfMarket(string $value): bool
    {
        $tokens = [
            'afghanistan', '+93',
            'algeria', '+213',
            'america', 'united states', 'usa', 'new york', '+1',
            'australia', '+61',
            'bangladesh', 'dhaka', '+880',
            'canada',
            'china', '+86',
            'egypt', 'cairo', '+20',
            'europe',
            'france', '+33',
            'germany', '+49',
            'india', 'mumbai', 'delhi', '+91',
            'indonesia', '+62',
            'jordan', 'amman', '+962',
            'kenya', '+254',
            'lebanon', '+961',
            'london', 'united kingdom', 'uk', '+44',
            'malaysia', '+60',
            'morocco', '+212',
            'nepal', 'kathmandu', '+977',
            'nigeria', '+234',
            'pakistan', 'karachi', 'lahore', '+92',
            'philippines', 'manila', '+63',
            'singapore', '+65',
            'south africa', '+27',
            'sri lanka', '+94',
            'sudan', '+249',
            'syria', '+963',
            'thailand', '+66',
            'turkey', 'istanbul', '+90',
            'yemen', '+967',
        ];

        foreach ($tokens as $token) {
            if ($token !== '' && str_contains($value, $token)) {
                return true;
            }
        }

        return false;
    }

    protected static function containsMarketSignal(string $market, string $value): bool
    {
        $rules = self::inferenceRules()[$market]['tokens'] ?? [];

        foreach ($rules as $token) {
            if ($token !== '' && str_contains($value, $token)) {
                return true;
            }
        }

        return false;
    }
}
