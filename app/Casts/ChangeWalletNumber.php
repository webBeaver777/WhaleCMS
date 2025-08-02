<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class ChangeWalletNumber implements CastsAttributes
{
    private int $length = 5;

    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return str_pad($model->id, $this->length, '0', STR_PAD_LEFT);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return null;
    }
}
