<?php

namespace Database\Seeders;

use App\Models\FaqItem;
use App\Models\FaqSection;
use Database\Factories\FaqTranslationFactory;
use Illuminate\Database\Seeder;

class FaqNewSeeder extends Seeder
{
    public function run(): void
    {
        FaqSection::factory(3)->create()->each(function ($section) {
            FaqItem::factory(rand(5, 15))->create([
                'section_id' => $section->id
            ])->each(function ($item) {
                (new FaqTranslationFactory())->create([
                    'translatable_id' => $item->id,
                    'translatable_type' => FaqItem::class,
                    'field' => 'question'
                ]);

                (new FaqTranslationFactory())->answer()->create([
                    'translatable_id' => $item->id,
                    'translatable_type' => FaqItem::class,
                    'field' => 'answer'
                ]);
            });
        });
    }
}

