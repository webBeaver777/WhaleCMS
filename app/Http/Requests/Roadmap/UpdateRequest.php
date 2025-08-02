<?php

namespace App\Http\Requests\Roadmap;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->content()->isAllowContentEdit($this->getCurrentUser());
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
