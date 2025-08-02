<?php

declare(strict_types=1);

namespace App\Http\Resources\Notifications;

use App\Models\Notifications\NotificationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property NotificationStatus $resource
 */
class NotificationStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'notification_id' => $this->resource->notification_id,
            'user_id' => $this->resource->user_id,
            'is_read' => ! is_null($this->resource->read_at),
            'read_at' => $this->resource->read_at,
        ];
    }
}
