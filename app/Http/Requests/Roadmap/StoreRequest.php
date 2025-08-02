<?php

namespace App\Http\Requests\Roadmap;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->content()->isAllowContentStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'title' => 'string|required',
            'done' => 'boolean|required',
            'sort_id' => 'integer|required',
        ];
    }

    public function getName(): string
    {
        return $this->input('name');
    }
}
