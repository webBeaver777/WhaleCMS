<?php

declare(strict_types=1);

namespace App\Http\Requests\User\Role;

use App\Http\Requests\AbstractAdminRequest;

class CreateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
