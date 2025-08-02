<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Post::factory()
            ->count(10)
            ->create();

        $categories = Category::all();

        Post::all()->each(function ($post) use ($categories) {
            $post->categories()->attach(
                $categories->random()->id
            );
        });
    }
}
