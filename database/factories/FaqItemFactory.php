<?php

namespace Database\Factories;

use App\Models\FaqItem;
use App\Models\FaqSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class FaqItemFactory extends Factory
{
    protected $model = FaqItem::class;

    public function definition(): array
    {
        return [
            'section_id' => FaqSection::factory(),
            'sort_order' => $this->faker->numberBetween(1, 20),
        ];
    }
}
