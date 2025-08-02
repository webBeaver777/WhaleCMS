<?php

namespace App\Http\Requests\Terms;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'field' => 'string|required',
            'text' => 'string|required'
        ];
    }

    public function getName(): string
    {
        return $this->input('title');
    }
}
