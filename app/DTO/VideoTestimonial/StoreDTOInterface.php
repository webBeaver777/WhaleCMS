<?php

declare(strict_types=1);

namespace App\DTO\VideoTestimonial;

interface StoreDTOInterface
{
    public function getTitle(): string;

    public function getDescription(): string;

    public function getVideoLink(): string;

    public function getPersonName(): string;

    public function getImageDesktop(): ?string;

    public function getImageMobile(): ?string;

    public function getRating(): int;

    public function getPriority(): bool;

    public function getCreatorId(): int;
}
