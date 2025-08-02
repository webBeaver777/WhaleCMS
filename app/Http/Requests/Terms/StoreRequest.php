<?php

namespace App\Http\Requests\Terms;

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
            'title' => 'string|required',
            'content' => 'string|required',
            'language' => 'string|required',
        ];
    }

    public function getName(): string
    {
        return $this->input('title');
    }
}
