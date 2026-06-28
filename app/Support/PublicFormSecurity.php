<?php

namespace App\Support;

use Illuminate\Support\Str;

class PublicFormSecurity
{
    public static function looksLikeName(?string $value, bool $allowSingleWord = true): bool
    {
        $value = trim((string) $value);

        if ($value === '' || self::containsSpamPattern($value) || preg_match('/^\d+$/', $value) || !preg_match('/[\pL]/u', $value)) {
            return false;
        }

        if (preg_match('/^[^\pL\d]+$/u', $value) || preg_match('/(.)\1{5,}/u', $value)) {
            return false;
        }

        if (!$allowSingleWord && str_word_count($value) < 2) {
            return false;
        }

        return true;
    }

    public static function containsSpamPattern(?string $value, bool $allowOneUrl = false): bool
    {
        $value = trim((string) $value);

        if ($value === '') {
            return true;
        }

        $lower = Str::lower($value);
        $urlCount = preg_match_all('/https?:\/\/|www\./i', $value);

        return (!$allowOneUrl && $urlCount > 0)
            || ($allowOneUrl && $urlCount > 1)
            || preg_match('/<script|<\/|\.ru\b|\.xyz\b|casino|betting|crypto|loan|viagra|escort|porn|asdf|qwerty|testtest/i', $lower)
            || preg_match('/(.)\1{6,}/u', $value)
            || preg_match('/[А-Яа-я]{4,}/u', $value);
    }

    public static function containsUrl(?string $value): bool
    {
        return (bool) preg_match('/https?:\/\/|www\.|[a-z0-9.-]+\.(com|net|org|ru|xyz|info|top|click|site)\b/i', (string) $value);
    }

    public static function isKeyboardJunk(?string $value): bool
    {
        $value = Str::lower(trim((string) $value));

        if (preg_match('/^(asdf|qwer|zxcv|test|fake|abc|xyz|lorem|dummy|none|null|na)[\w\s\d.-]*$/', $value)) {
            return true;
        }

        $lettersOnly = preg_replace('/[^a-z]/', '', $value);
        if (strlen($lettersOnly) >= 12 && count(array_unique(str_split($lettersOnly))) <= 5) {
            return true;
        }

        return false;
    }

    public static function isJunkText(?string $value): bool
    {
        $value = trim((string) $value);

        if ($value === '') {
            return true;
        }

        return self::containsSpamPattern($value)
            || self::isKeyboardJunk($value)
            || preg_match('/^[\W_]+$/u', $value)
            || preg_match('/(.)\1{6,}/u', $value);
    }

    public static function isValidPhone(?string $value): bool
    {
        $clean = preg_replace('/[\s\-\(\)]/', '', trim((string) $value));

        return (bool) preg_match('/^(?:\+?9665\d{8}|05\d{8}|\+?[1-9]\d{7,14})$/', $clean);
    }

    public static function normalizePhone(?string $value): string
    {
        $clean = preg_replace('/[\s\-\(\)]/', '', trim((string) $value));

        if (str_starts_with($clean, '05')) {
            return '+966' . substr($clean, 1);
        }

        if (str_starts_with($clean, '966')) {
            return '+' . $clean;
        }

        if (!str_starts_with($clean, '+') && preg_match('/^5\d{8}$/', $clean)) {
            return '+966' . $clean;
        }

        return $clean;
    }

    public static function isDisposableOrFakeEmail(?string $email): bool
    {
        $email = strtolower(trim((string) $email));
        $domain = (string) Str::after($email, '@');
        $local = (string) Str::before($email, '@');
        $blockedDomains = [
            '10minutemail.com',
            'guerrillamail.com',
            'mailinator.com',
            'tempmail.com',
            'temp-mail.org',
            'yopmail.com',
            'trashmail.com',
            'fakeinbox.com',
            'getnada.com',
            'sharklasers.com',
        ];

        return in_array($domain, $blockedDomains, true)
            || preg_match('/^(test|fake|asdf|qwerty|noemail|none|abc123|demo)\d*$/', $local)
            || preg_match('/(.)\1{5,}/', $local);
    }

    public static function assessLead(array $fields): array
    {
        $score = 0;
        $reasons = [];

        $name = (string) ($fields['name'] ?? '');
        $email = (string) ($fields['email'] ?? '');
        $phone = (string) ($fields['phone'] ?? '');
        $message = (string) ($fields['message'] ?? $fields['messages'] ?? '');
        $address = (string) ($fields['address'] ?? $fields['location'] ?? '');
        $reason = (string) ($fields['reason'] ?? $fields['service_required'] ?? '');
        $sourcePage = (string) ($fields['source_page'] ?? '');
        $conversationSummary = (string) ($fields['conversation_summary'] ?? '');

        $checkText = trim(collect([$name, $message, $address, $reason, $sourcePage, $conversationSummary])->implode(' '));

        if ($name !== '' && (!self::looksLikeName($name, true) || self::isKeyboardJunk($name))) {
            $score += 35;
            $reasons[] = 'Suspicious name/company text';
        }

        if ($email !== '' && self::isDisposableOrFakeEmail($email)) {
            $score += 45;
            $reasons[] = 'Disposable or fake-looking email';
        }

        if ($phone !== '' && !self::isValidPhone($phone)) {
            $score += 30;
            $reasons[] = 'Invalid phone format';
        }

        if ($message !== '' && (self::containsSpamPattern($message) || self::isKeyboardJunk($message))) {
            $score += 50;
            $reasons[] = 'Spam pattern or junk text in message';
        }

        if ($address !== '' && (self::containsSpamPattern($address) || self::isKeyboardJunk($address))) {
            $score += 35;
            $reasons[] = 'Suspicious site location text';
        }

        if ($reason !== '' && self::isKeyboardJunk($reason)) {
            $score += 30;
            $reasons[] = 'Suspicious service reason';
        }

        if ($checkText !== '' && self::containsUrl($checkText)) {
            $score += 35;
            $reasons[] = 'Contains external URL';
        }

        if (preg_match('/\b(test|fake|dummy|demo|asdf|qwerty|lorem ipsum|no need|nothing)\b/i', $checkText)) {
            $score += 25;
            $reasons[] = 'Fake/test wording detected';
        }

        if (mb_strlen($message) > 0 && mb_strlen($message) < 12) {
            $score += 10;
            $reasons[] = 'Very short message';
        }

        $hold = $score >= 50;

        return [
            'score' => $score,
            'hold' => $hold,
            'spam_status' => $hold ? 'spam' : 'clean',
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    public static function safeUploadName(string $originalName, string $prefix, string $extension): string
    {
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'upload';

        return Str::limit($prefix . '-' . $base, 70, '') . '-' . now()->format('YmdHis') . '-' . Str::random(10) . '.' . strtolower($extension);
    }
}
