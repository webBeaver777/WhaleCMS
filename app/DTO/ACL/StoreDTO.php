<?php

declare(strict_types=1);

namespace App\DTO\ACL;


use App\Models\UserRole;

final class StoreDTO implements StoreDTOInterface
{
    public function __construct(
        private readonly UserRole $userRole,
        private readonly string $group,
        private readonly string $name,
        private readonly string $type,
        private readonly string $action,
        private readonly bool $isEnable
    ) {
    }

    public function getUserRole(): UserRole
    {
        return $this->userRole;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function isEnable(): bool
    {
        return $this->isEnable;
    }
}
