<?php

declare(strict_types=1);

namespace App\Http\Requests\Variable;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->variables()->isAllowVariableView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [];
    }
}
