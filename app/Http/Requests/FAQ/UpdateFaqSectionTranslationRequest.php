<?php

namespace App\Http\Requests\FAQ;

use App\Enum\Locale;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Validation\Rule;

class UpdateFaqSectionTranslationRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'language' => ['required', 'string', Rule::in(Locale::values())],
            'section' => ['required', 'string'],
        ];
    }
}
