<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\TestimonialText;
use Illuminate\Database\Eloquent\Factories\Factory;

class TextTestimonialFactory extends Factory
{
    protected $model = TestimonialText::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->unique()->randomDigit(),
            'wallet_address' => $this->faker->sentence(),
            'name' => $this->faker->word(),
            'estimation' => '5',
            'description' => $this->faker->sentence(),
            'favorite' => 1,
        ];
    }
}
