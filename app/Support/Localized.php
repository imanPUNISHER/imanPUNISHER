<?php

namespace App\Support;

class Localized
{
    public static function pick(mixed $primary, mixed $english): string
    {
        if (app()->getLocale() === 'en') {
            $english = trim((string) $english);
            if ($english !== '') {
                return $english;
            }
        }

        return (string) $primary;
    }
}
