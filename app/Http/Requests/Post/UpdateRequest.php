<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use App\DTO\Post\UpdateDTOInterface;
use App\Models\Category;
use Illuminate\Validation\Rule;

class UpdateRequest extends StoreRequest implements UpdateDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->posts()->isAllowPostEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255|string',
            'categories' => 'required|array',
            'body' => 'required|string',
            'name_ru' => 'nullable|max:255|string',
            'body_ru' => 'nullable|string',
            //'date_event' => 'required|date_format:Y-m-d',
            'img' => 'nullable',
            'img_ru' => 'nullable',
            'type' => 'nullable|string',
            'date' => 'nullable|date_format:Y-m-d',
            'is_archive' => 'nullable|boolean'
        ];
    }

    public function getCategory()
    {
        return $this->input('categories');
    }

    public function getName(): string
    {
        return $this->input('name');
    }

    public function getBody(): string
    {
        return $this->input('body');
    }

    public function getNameRu(): ?string
    {
        return $this->input('name_ru');
    }

    public function getBodyRu(): ?string
    {
        return $this->input('body_ru');
    }

    public function getImg(): ?string
    {
        $img = $this->input('img');

        if(!is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return null;
    }

    public function getImgRu(): ?string
    {
        $img = $this->input('img_ru');

        if(!is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return null;
    }

    public function getDateEvent(): ?string
    {
        return $this->input('date_event');
    }

    public function getIsArchive(): bool
    {
        if ($this->has('is_archive')) {
            return true;
        }
        return false;
    }

    public function getType(): ?string
    {
        return $this->input('type');
    }

    public function getDate()
    {
        return $this->input('date');
    }
}
