<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Contest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class ContestRepository
{
    protected function getQuery(): Builder
    {
        return Contest::query();
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->getQuery()->orderByDesc('id')->paginate(15);
    }
}
