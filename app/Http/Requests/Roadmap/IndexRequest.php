<?php

namespace App\Http\Requests\Roadmap;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->content()->isAllowContentView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [];
    }
}
