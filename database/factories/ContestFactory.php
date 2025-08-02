<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Contest;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContestFactory extends Factory
{
    protected $model = Contest::class;

    public function definition(): array
    {
        return [
            'date_of' => $this->faker->date(),
            'date_to' => $this->faker->date(),
        ];
    }
}
