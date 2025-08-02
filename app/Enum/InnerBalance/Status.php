<?php

namespace App\Enum\InnerBalance;

enum Status: string
{
    case None = 'None';
    case Blocked = 'Blocked';
    case Verification = 'Verification';
    case Waiting = 'Waiting';
    case InWork = 'InWork';
    case Confirmed = 'Confirmed';
    case Rejected = 'Rejected';
    case Done = 'Done';
    case Duplicate = 'Duplicate';

    /**
     * @return array<string, mixed>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function getStatusOrder() : int
    {
        return match($this) {
            self::Blocked => 10,
            self::Verification => 20,
            self::Waiting => 30,
            self::InWork => 40,
            self::Confirmed => 50,
            self::Rejected, self::Done => 60,
            self::Duplicate => 70,
            default => 0,
        };
    }
}
