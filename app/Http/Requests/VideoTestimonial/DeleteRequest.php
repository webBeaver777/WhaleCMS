<?php

namespace App\Http\Requests\VideoTestimonial;

use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class DeleteRequest extends AbstractAdminRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->testimonials()->isAllowVideoTestimonialsDelete($this->getCurrentUser());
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
