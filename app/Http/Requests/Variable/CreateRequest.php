<?php

declare(strict_types=1);

namespace App\Http\Requests\Variable;

use App\Http\Requests\AbstractAdminRequest;

class CreateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->variables()->isAllowVariableStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
