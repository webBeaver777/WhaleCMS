<?php

declare(strict_types=1);

namespace App\Http\Resources\Notifications;

use App\Models\Notifications\NotificationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationStatusResourceCollection extends JsonResource
{
    /** @var NotificationStatus $resource */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            NotificationStatusResource::make($this->resource)
        ];
    }
}
