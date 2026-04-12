<?php

namespace App\helpers;

use IntlDateFormatter;

class DateFormatter
{
    public static function formatterRus(string $format)
    {
        return new IntlDateFormatter(
            'ru_RU',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            date_default_timezone_get(),
            IntlDateFormatter::GREGORIAN,
            $format
        );
    }
}
