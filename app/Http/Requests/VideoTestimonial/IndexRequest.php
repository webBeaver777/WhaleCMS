<?php

namespace App\Http\Requests\VideoTestimonial;

use App\DTO\Filters\VideoTestimonial\IndexDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class IndexRequest extends AbstractAdminRequest implements IndexDTOInterface
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->testimonials()->isAllowVideoTestimonialsView($this->getCurrentUser());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'sortColumn' => 'string',
            'sortBy' => 'string',
        ];
    }

    public function getSortColumn(): ?string
    {
        return $this->input('sortColumn');
    }

    public function getSortBy(): ?string
    {
        return $this->input('sortBy');
    }
}
