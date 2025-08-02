<?php

declare(strict_types=1);

namespace App\DTO\Contest;

class TemplateDTO
{
    public function __construct(
        private readonly ?string $language = null,
        private readonly ?string $title = null,
        private readonly ?string $content = null,
        private readonly ?string $desc = null,
    ) {
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getDesc(): ?string
    {
        return $this->desc;
    }
}
