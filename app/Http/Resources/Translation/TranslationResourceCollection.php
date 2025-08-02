<?php

declare(strict_types=1);

namespace App\Http\Resources\Translation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

/**
 * @property Collection<TranslationResource> $resource
 */
class TranslationResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return Collection|Collection
     */
    public function toArray(Request $request): Collection
    {
        return $this->resource->mapWithKeys(function (TranslationResource $translation): array {
            return [$translation->resource->language => $translation->resource->text];
        });
    }
}
