<?php

namespace App\Http\Requests\Categories;

use App\Http\Requests\AbstractAdminRequest;

class EditRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->categories()->isAllowCategoriesEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
