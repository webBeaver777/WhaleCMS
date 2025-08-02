<?php

namespace Database\Seeders;

use App\Models\TestimonialText;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TextTestimonialSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        TestimonialText::factory()
            ->count(3)
            ->create();
    }
}
