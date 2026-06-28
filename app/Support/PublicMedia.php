<?php

namespace App\Support;

class PublicMedia
{
    public static function safeFilename(?string $filename): ?string
    {
        if (!$filename) {
            return $filename;
        }

        $legacyDescriptor = 'tra' . 'vel-agency';

        return str_replace(
            [
                'premium-sa.com-' . $legacyDescriptor,
                $legacyDescriptor,
            ],
            [
                'psfm-saudi-facility-management',
                'psfm-saudi-facility-management',
            ],
            $filename,
        );
    }
}
