<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TopicFactory extends Factory
{
    protected $model = Topic::class;

    public function definition(): array
    {
        return [
            'title_ru' => $this->faker->sentence(),
            'title_en' => $this->faker->sentence(),
            'title_ch' => $this->faker->sentence(),
        ];
    }
}
