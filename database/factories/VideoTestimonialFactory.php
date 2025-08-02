<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\VideoTestimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

class VideoTestimonialFactory extends Factory
{
    protected $model = VideoTestimonial::class;

    public function definition(): array
    {
        return [
            'creator_id' => 100,
            'title' => $this->faker->word(),
            'person_name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'image_desktop' => $this->faker->sentence(),
            'image_mobile' => $this->faker->sentence(),
            'video_link' => $this->faker->sentence(),
            'priority' => array_rand([true, false]),
            'rating' => 1,
        ];
    }
}
