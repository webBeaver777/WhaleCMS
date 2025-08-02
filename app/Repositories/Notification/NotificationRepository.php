<?php

declare(strict_types=1);

namespace App\Repositories\Notification;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class NotificationRepository
{
    public function getQuery(): Builder
    {
        return Notification::query();
    }
}
