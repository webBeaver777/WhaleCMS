<?php

namespace App\Http\Requests\FAQ;

use App\Enum\Locale;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Validation\Rule;

class UpdateFaqTranslationRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'language' => ['required', 'string', Rule::in(Locale::values())],
            'question' => ['required', 'string'],
            'answer' => ['required', 'string'],
        ];
    }
}
