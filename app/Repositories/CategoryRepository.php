<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function getQuery(): Builder
    {
        return Category::query();
    }

    public function getAll(): Collection
    {
        return $this->getQuery()->select()->orderBy('created_at', 'DESC')->get();
    }
}
