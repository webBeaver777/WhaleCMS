<?php

declare(strict_types=1);

namespace App\DTO\Post;

interface StoreDTOInterface
{
    public function getCategory();

    public function getName(): string;

    public function getBody(): string;

    public function getNameRu(): ?string;

    public function getBodyRu(): ?string;

    public function getImg(): ?string;

    public function getImgRu(): ?string;

    public function getDateEvent(): ?string;

    public function getFavorite(): int;

    public function getViews(): int;

    public function getIsArchive(): bool;

    public function getType(): ?string;

    public function getPublication(): ?string;

    public function getTitle(): string;

    public function getDescription(): string;

    public function getKeywords(): string;
}
