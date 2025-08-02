<?php

namespace App\Http\Requests\FAQ;

use App\Http\Requests\AbstractAdminRequest;

class CreateFaqItemRequest extends AbstractAdminRequest
{

    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqStore($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'question' => 'required|string',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:1|max:100',
        ];
    }
}
