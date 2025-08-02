<?php

namespace App\Http\Requests\Categories;

use App\Http\Requests\AbstractAdminRequest;

class CreateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->categories()->isAllowCategoriesStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
