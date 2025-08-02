<?php

namespace App\DTO\SmartContract;

use App\Http\Requests\SmartContract\UpdateRequest;

class UpdateDTO extends StoreDTO
{
    public function __construct(UpdateRequest $request)
    {
        parent::__construct($request);
    }
}
