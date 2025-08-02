<?php

declare(strict_types=1);

namespace App\Http\Requests\User\Role;

use App\DTO\User\Role\StoreDTOInterface;
use Illuminate\Validation\Rule;

final class UpdateRequest extends StoreRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                Rule::unique('user_roles')->ignore($this->userRole, 'id'),
            ],
        ];
    }
}
