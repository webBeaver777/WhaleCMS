<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatusFactory extends Factory
{
    protected $model = Status::class;

    public function definition(): array
    {
        return [
            'title_en'      => 'Title of status',
            'title_ru'      => 'Заголовок статуса',
            'title_ch'      => 'Заголовок статуса',
        ];
    }
}
