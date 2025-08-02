<?php

namespace App\Http\Requests\VideoTestimonial;

use App\DTO\VideoTestimonial\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->testimonials()->isAllowVideoTestimonialsStore($this->getCurrentUser());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'required|string',
            'person_name' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'video_link' => 'required|string|url',
            'priority' => 'boolean',
            'image' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function getTitle(): string
    {
        return $this->input('title');
    }

    public function getDescription(): string
    {
        return $this->input('description');
    }

    public function getVideoLink(): string
    {
        return $this->input('video_link');
    }

    public function getPersonName(): string
    {
        return $this->input('person_name');
    }

    public function getRating(): int
    {
        return $this->input('rating');
    }

    public function getPriority(): bool
    {
        return $this->input('priority');
    }

    public function getCreatorId(): int
    {
        return auth()->id();
    }

    public function getImageDesktop(): ?string
    {
        return $this->input('image_desktop');
    }

    public function getImageMobile(): ?string
    {
        return $this->input('image_mobile');
    }
}
