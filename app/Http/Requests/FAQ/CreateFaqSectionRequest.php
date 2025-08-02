<?php

namespace App\Http\Requests\FAQ;

use App\Http\Requests\AbstractAdminRequest;

class CreateFaqSectionRequest extends AbstractAdminRequest
{

    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqStore($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'section' => 'required|string',
        ];
    }
}
