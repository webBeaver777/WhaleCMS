<?php

declare(strict_types=1);

namespace App\Http\Requests\User\Role;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|unique:user_roles,name',
        ];
    }

    public function getName(): string
    {
        return $this->input('name');
    }
}
