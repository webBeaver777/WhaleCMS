<?php

declare(strict_types=1);

namespace App\Http\Resources\Notifications;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Collection $resource
 */
class NotificationResourceCollection extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            NotificationResource::collection($this->resource),
        ];
    }
}
