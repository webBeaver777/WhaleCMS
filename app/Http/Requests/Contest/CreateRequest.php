<?php

namespace App\Http\Requests\Contest;

use App\Http\Requests\AbstractAdminRequest;

class CreateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->contest()->isAllowContestStore($this->getCurrentUser());
    }
}
