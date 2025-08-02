<?php

namespace App\Http\Requests\TextTestimonial;

use App\Http\Requests\AbstractAdminRequest;

class StoreTextTestimonialRequest extends AbstractAdminRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->testimonials()->isAllowTextTestimonialsStore($this->getCurrentUser());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer',
            'name' => 'required|string',
            'wallet_address' => 'required|string',
            'estimation' => 'required|integer',
            'description' => 'required|string',
        ];
    }
}
