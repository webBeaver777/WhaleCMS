<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Console\Command;

class PostCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:post-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $categoriesOld = Category::all();
        /**
         * Delete old category
         */
        foreach ($categoriesOld as $item) {
            $item->delete();
        }

        $categoryList = [
            [
                'name' => 'Force system',
                'name_ru' => 'Система FORCE'
            ],
            [
                'name' => 'Force Coin',
                'name_ru' => ''
            ],
            [
                'name' => 'Mobile Wallet',
                'name_ru' => ''
            ],
            [
                'name' => 'Royalty NFT',
                'name_ru' => ''
            ],
            [
                'name' => 'Tactile',
                'name_ru' => ''
            ],
            [
                'name' => 'Uniteverse',
                'name_ru' => ''
            ],
            [
                'name' => 'Boost',
                'name_ru' => ''
            ],
            [
                'name' => 'Overreal',
                'name_ru' => ''
            ],
            [
                'name' => 'Academy',
                'name_ru' => ''
            ],
            [
                'name' => 'NFT Markeplace',
                'name_ru' => ''
            ],
            [
                'name' => 'Metaverse',
                'name_ru' => ''
            ],
            [
                'name' => 'Change bridge',
                'name_ru' => ''
            ],
            [
                'name' => 'For beginners',
                'name_ru' => 'Для новичков'
            ],
            [
                'name' => 'World news',
                'name_ru' => ''
            ],
            [
                'name' => 'Platform news',
                'name_ru' => ''
            ]
        ];
        foreach ($categoryList as $item) {
            $category = new Category();
            $category->name = $item['name'];
            $category->name_ru = $item['name_ru'];
            $category->save();
        }

        $category = Category::where('name', '=', 'Force System')->first();

        $posts = Post::pluck('id');
        $category->posts()->attach($posts);
    }
}
