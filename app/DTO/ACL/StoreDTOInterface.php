<?php

declare(strict_types=1);

namespace App\DTO\ACL;

use App\Models\UserRole;

interface StoreDTOInterface
{
    public function getUserRole(): ?UserRole;

    public function getGroup(): string;

    public function getName(): string;

    public function getType(): string;

    public function getAction(): string;

    public function isEnable(): bool;
}
