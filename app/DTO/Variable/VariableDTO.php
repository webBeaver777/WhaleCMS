<?php

declare(strict_types=1);

namespace App\DTO\Variable;

class VariableDTO
{
    public function __construct(
        private readonly ?int $id = null,
        private readonly ?string $key = null,
        private readonly ?string $value = null,
        private readonly ?bool $toggle = true,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function isToggle(): ?bool
    {
        return $this->toggle;
    }
}
