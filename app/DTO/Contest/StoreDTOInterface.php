<?php

declare(strict_types=1);

namespace App\DTO\Contest;

interface StoreDTOInterface
{
    public function getTemplates(): array;

    public function getDateOf(): string;

    public function getDateTo(): string;

    public function getImageEn(): string;
    public function getImageRu(): string;

    public function getWinner(): ?array;
}
