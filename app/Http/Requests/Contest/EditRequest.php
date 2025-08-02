<?php

namespace App\Http\Requests\Contest;

use App\Http\Requests\AbstractAdminRequest;

class EditRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->contest()->isAllowContestEdit($this->getCurrentUser());
    }
}
