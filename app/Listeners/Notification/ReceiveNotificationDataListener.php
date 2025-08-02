<?php

declare(strict_types=1);

namespace App\Listeners\Notification;

use App\Events\Notifications\NotificationCreated;
use Illuminate\Support\Facades\Log;

class ReceiveNotificationDataListener
{
    public function handle(NotificationCreated $event): void
    {
        Log::info('data is received');
    }
}
