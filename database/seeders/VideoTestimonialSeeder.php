<?php

namespace Database\Seeders;

use App\Models\TestimonialText;
use App\Models\VideoTestimonial;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VideoTestimonialSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        VideoTestimonial::factory()
            ->count(15)
            ->create();
    }
}
