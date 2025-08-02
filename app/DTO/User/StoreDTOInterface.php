<?php

declare(strict_types=1);

namespace App\DTO\User;

use App\Models\UserRole;

interface StoreDTOInterface
{
    public function getAccount(): string;

    public function getName(): string;

    public function getEmail(): string;

    public function getUserRole(): ?UserRole;

    public function getUserPassword(): string;
}
