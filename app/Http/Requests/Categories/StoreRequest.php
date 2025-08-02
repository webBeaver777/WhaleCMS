<?php

namespace App\Http\Requests\Categories;

use App\Http\Requests\AbstractAdminRequest;

class StoreRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->categories()->isAllowCategoriesStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255|string',
            'name_ru' => 'sometimes|max:255|string'
        ];
    }
}
