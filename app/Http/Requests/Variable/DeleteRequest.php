<?php

declare(strict_types=1);

namespace App\Http\Requests\Variable;

use App\Http\Requests\AbstractAdminRequest;

class DeleteRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->variables()->isAllowVariableDelete($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
