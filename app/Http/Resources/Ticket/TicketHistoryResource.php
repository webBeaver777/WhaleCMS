<?php

namespace App\Http\Resources\Ticket;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $topic = $this->resource->custom_topic;

        if ($this->resource->topic_id !== null) {
            $topic = $this->resource->topic->title_en;
        }

        return [
            'id' => $this->resource->id,
            'topic' => $topic,
            'incident_date' => Carbon::parse($this->resource->incident_date)->format('d-m-Y'),
            'admin' => $this->resource->admin->name ?? null,
            'status' => $this->resource->status->title_en,
        ];
    }
}
