<?php

namespace App\Http\Requests\TextTestimonial;

use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class IndexRequest extends AbstractAdminRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->testimonials()->isAllowTextTestimonialsView($this->getCurrentUser());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [

        ];
    }
}
