<?php

declare(strict_types=1);

namespace App\Http\Requests\Variable;

use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Validation\Rule;

class VariableUpdateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->variables()->isAllowVariableEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        $variableId = $this->route('variable')->id;

        return [
            'key' => [
                'required',
                'max:255',
                Rule::unique('variables', 'key')->ignore($variableId),
                'string',
            ],
            'value' => 'required|max:255|string',
        ];
    }
}
