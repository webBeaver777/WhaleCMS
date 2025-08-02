<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ReportPeople;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ReportPeopleFactory extends Factory
{
    protected $model = ReportPeople::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(),
            'link' => $this->faker->sentence(),
            'path' => $this->faker->sentence(),
        ];
    }
}
