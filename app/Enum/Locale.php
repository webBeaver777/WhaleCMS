<?php

namespace App\Enum;

enum Locale: string
{
    case English = 'en';
    case Spanish = 'es';
    case French = 'fr';
    case Russian = 'ru';
    case Hindi = 'hi';
    case Chinese = 'cn';
    case Japan = 'jp';
    case Vietnamese = 'vi';
    case Indonesian = 'id';
    case Korean = 'ko';

    /**
     * @return array<string, mixed>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
