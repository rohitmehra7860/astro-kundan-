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

    public static function leadInternationalNumber(mixed $value): ?string
    {
        $value = trim((string) $value);
        $digits = self::digits($value);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($value, '+')) {
            return $digits[0] !== '0' ? $digits : null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (preg_match('/^[6-9][0-9]{9}$/', $digits)) {
            // Local Indian mobile numbers need the country code for WhatsApp.
            $digits = '91' . $digits;
        } elseif (preg_match('/^0[6-9][0-9]{9}$/', $digits)) {
            $digits = '91' . substr($digits, 1);
        } elseif (strlen($digits) <= 10) {
            return null;
        }

        return strlen($digits) >= 8 && strlen($digits) <= 15 && $digits[0] !== '0'
            ? $digits
            : null;
    }
}
