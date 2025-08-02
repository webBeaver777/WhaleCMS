<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(),
            'name_ru' => $this->faker->sentence(),
            'img' => $this->faker->sentence(),
            'img_ru' => $this->faker->sentence(),
            'body' => $this->faker->paragraph(),
            'body_ru' => $this->faker->paragraph(),
            'date_event' => $this->faker->date(),
            'type' => $this->faker->randomElement(['news' ,'events']),
            /*
            'status' => $status->value,
            'published_at' => $status === PostStatus::PUBLISHED
                ? now()
                : null,
            */
        ];
    }
}
