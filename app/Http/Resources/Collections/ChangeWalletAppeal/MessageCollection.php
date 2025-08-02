<?php

namespace App\Http\Resources\Collections\ChangeWalletAppeal;

use App\Http\Resources\ChangeWalletAppealMessage\MessageResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class MessageCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => MessageResource::collection($this->collection->reverse())
        ];
    }
}
