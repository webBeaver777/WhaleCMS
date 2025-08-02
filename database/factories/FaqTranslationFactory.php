<?php

namespace Database\Factories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;


class FaqTranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition(): array
    {
        return [
            'language' => 'en',
            'field' => 'question',
            'text' => $this->faker->realText(50) . '?',
            'translatable_type' => null,
            'translatable_id' => null
        ];
    }

    public function answer(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'field' => 'answer',
                'text' => $this->faker->realText(200)
            ];
        });
    }
}


