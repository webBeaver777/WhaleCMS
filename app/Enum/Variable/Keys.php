<?php

declare(strict_types=1);

namespace App\Enum\Variable;

Enum Keys: string
{
    case ALL_USERS = 'all_users';

    public static function isToggle(string $key): bool
    {
        return match ($key)
        {
            self::ALL_USERS->value => false,
            default => true
        };
    }
}
