<?php

namespace App\Support;

class WhatsAppLink
{
    public static function cleanNumber(?string $phone): ?string
    {
        if (!is_string($phone) || trim($phone) === '') {
            return null;
        }

        $number = preg_replace('/\D+/', '', $phone);

        if (!$number) {
            return null;
        }

        $number = ltrim($number, '0');

        if (str_starts_with($number, '966')) {
            return $number;
        }

        if (strlen($number) === 9 && str_starts_with($number, '5')) {
            return '966' . $number;
        }

        return $number;
    }

    public static function url(?string $phone, string $message): ?string
    {
        $number = self::cleanNumber($phone);

        if (!$number) {
            return null;
        }

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }
}
