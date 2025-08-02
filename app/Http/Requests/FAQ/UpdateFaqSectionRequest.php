<?php

namespace App\Http\Requests\FAQ;

use App\Http\Requests\AbstractAdminRequest;

class UpdateFaqSectionRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'section' => 'required|string',
        ];
    }
}
