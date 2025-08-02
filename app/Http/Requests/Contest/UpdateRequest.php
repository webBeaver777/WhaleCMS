<?php

namespace App\Http\Requests\Contest;

use App\DTO\Contest\UpdateDTOInterface;

final class UpdateRequest extends StoreRequest implements UpdateDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->contest()->isAllowContestEdit($this->getCurrentUser());
    }
}
