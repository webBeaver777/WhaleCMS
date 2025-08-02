<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\DTO\Filters\User\FilterDTO;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function getQuery(): Builder
    {
        return User::query();
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->getQuery()->orderBy('created_at', 'desc')->paginate(12);
    }

    public function getCountUsers(): int
    {
        return $this->getQuery()->select()->count();
    }

    public function getUserByFilter(FilterDTO $dto): LengthAwarePaginator
    {
        $query = $this->getQuery()
            ->select(['id', 'name', 'account', 'avatar', 'updated_at']);

        if ($dto->getName()) {
            $searchTerm = $dto->getName();
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm . '%')
                    ->orWhere('account', 'like', $searchTerm . '%')
                    ->orWhere('id', '=', $searchTerm);
            });
        }

        return $query->orderBy('updated_at', 'desc')
            ->paginate(20);
    }
}
