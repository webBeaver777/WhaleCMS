<?php

declare(strict_types=1);

namespace App\Http\Resources\Notifications;

use App\Http\Resources\Translation\TranslationResourceCollection;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Notification $resource
 */
class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->user_id,
            'title' => TranslationResourceCollection::make($this->resource->title()->get()),
            'content' => TranslationResourceCollection::make($this->resource->content()->get()),
            'type' => $this->resource->type,
            'status' => $this->resource->status()->first() ? NotificationStatusResource::make($this->resource->status()->first()) : ['is_read' => false],
            'statuses' => NotificationStatusResourceCollection::collection($this->resource->statuses()->get()->all()),
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];

    }
}
