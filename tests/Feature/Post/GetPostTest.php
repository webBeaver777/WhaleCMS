<?php

declare(strict_types=1);

namespace Tests\Feature\Post;

use App\Http\Integrations\Metaforce\Requests\Post\PostIndexRequest;
use App\Models\Admin;
use App\Models\Post;
use Database\Seeders\ACLSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use App\Facades\MFApi;
use Tests\TestCase;

class GetPostTest extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(UserRolesSeeder::class);
        $this->seed(ACLSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(PostSeeder::class);
    }

    public function test_post_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('post')
            ->assertViewIs('post.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_post_create(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('post/create')
            ->assertViewIs('post.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_post_edit(): void
    {
        $user = Admin::first();

        // get posts
        /* experimental
        $response = MFApi::withToken()
            ->send(new PostIndexRequest());

        // first post
        $postObject = $response->object()->data[0];
        */

        $postObject = Post::first();

        $this
            ->actingAs($user)
            ->get(sprintf('post/%s/edit', $postObject->id))
            ->assertViewIs('post.edit')
            ->assertStatus(200)
            ->assertOk();
    }
}
