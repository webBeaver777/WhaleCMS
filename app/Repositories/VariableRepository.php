<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Variable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class VariableRepository
{
    protected function getQuery(): Builder
    {
        return Variable::query();
    }

    public function getAll(): Collection
    {
        return $this->getQuery()->get();
    }

    public function getByKey(string $key): Variable
    {
        $variable = $this->getQuery()->where('key', $key)->first();
        /** @var Variable $variable */
        return $variable;
    }
}
