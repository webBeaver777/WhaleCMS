<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Notification;

class NotificationObserver
{
    /**
     * Handle the Notification "deleting" event.
     */
    public function deleting(Notification $notification): void
    {
        $notification->translatable()->delete();
    }
}
