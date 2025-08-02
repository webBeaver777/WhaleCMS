<?php

declare(strict_types=1);

namespace App\Broadcasting;

use App\Models\User;

class NotificationChannel
{
    public function join(User $user): bool
    {
        return true;
    }
}
