<?php

namespace App\Http\Requests\Categories;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->categories()->isAllowCategoriesView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
