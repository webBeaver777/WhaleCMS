<?php

namespace App\Http\Requests\User\Role;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
