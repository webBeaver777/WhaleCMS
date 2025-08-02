<?php

declare(strict_types=1);

namespace App\Events\Notifications;

use App\Http\Resources\Notifications\NotificationResource;
use App\Models\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        private readonly Notification $notification,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('notification')
        ];
    }

    public function broadcastAs(): string
    {
        return 'notification:created';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => NotificationResource::make($this->notification),
        ];
    }
}
