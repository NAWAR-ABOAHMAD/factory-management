<?php

namespace App\Support;

use Illuminate\Support\Number;

final class SafeNumber
{
    public static function format(int|float $number, ?string $locale = null): string
    {
        if (extension_loaded('intl')) {
            return Number::format($number, locale: $locale) ?? (string) $number;
        }

        return number_format((float) $number);
    }
}
