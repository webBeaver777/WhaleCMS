<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class UserRoleRepository
{

    public function getQuery(): Builder
    {
        return UserRole::query();
    }

    public function getAll(): Collection
    {
        return $this->getQuery()->get();
    }

    public function findByName(string $name): UserRole
    {
        /** @var UserRole $userRole */
        $userRole = $this->getQuery()->where('name', $name)->firstOrFail();

        return $userRole;
    }

    public function getById(int $userRoleId): ?UserRole
    {
        $userRole = $this->getQuery()->where('id', $userRoleId)->first();
        /** @var UserRole $userRole */
        return $userRole;
    }
}
