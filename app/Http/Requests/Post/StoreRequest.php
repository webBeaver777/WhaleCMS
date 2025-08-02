<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use App\DTO\Post\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use Carbon\Carbon;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->posts()->isAllowPostStore($this->getCurrentUser());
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
            'img' => '',
            'img_ru' => '',
            'type' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'keywords' => 'required|string',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'img'           => $this->getImg(),
            'img_ru'        => $this->getImgRu(),
            'views'         => $this->getViews(),
            'is_archive'    => $this->getIsArchive(),
        ]);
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

        if (! is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return null;
    }

    public function getImgRu(): ?string
    {
        $img = $this->input('img_ru');

        if (! is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return null;
    }

    public function getDateEvent(): ?string
    {
        return $this->input('date_event');
    }

    public function getFavorite(): int
    {
        return (int) $this->input('is_favorite');
    }

    public function getViews(): int
    {
        return (int) $this->input('views_add');
    }

    public function getIsArchive(): bool
    {
        return (bool)$this->input('is_archive', false);
    }

    public function getType(): ?string
    {
        return $this->input('type');
    }

    public function getPublication(): ?string
    {
        return Carbon::parse($this->input('publication_at'))->format('Y-m-d H:i:s');
    }

    public function getTitle(): string
    {
        return $this->input('title');
    }

    public function getDescription(): string
    {
        return $this->input('description');
    }

    public function getKeywords(): string
    {
        return $this->input('keywords');
    }
}
