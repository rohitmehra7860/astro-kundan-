<?php

namespace App\Support;

class ContactButtonNumber
{
    public static function digits(mixed $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || ! preg_match('/^\+?[0-9\s().-]+$/', $value)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $value);

        return strlen($digits) >= 8 && strlen($digits) <= 15 ? $digits : null;
    }
}
