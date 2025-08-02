<?php

declare(strict_types=1);

namespace Tests\Feature\Category;

use App\Models\Admin;
use App\Models\Category;
use Database\Seeders\ACLSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

final class GetCategoryTest extends TestCase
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
    }

    public function test_get_all_category(): void
    {
        $user = Admin::first();
        $categories = Category::all();

        $this
            ->actingAs($user)
            ->get('category')
            ->assertViewIs('category.index')
            ->assertViewHas('categories', $categories)
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_create_view_category(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('category/create')
            ->assertViewIs('category.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_edit_view_category(): void
    {
        $user = Admin::first();
        $category = Category::first();

        $this
            ->actingAs($user)
            ->get('category/' . $category->id . '/edit')
            ->assertViewIs('category.edit')
            ->assertViewHas('category', $category)
            ->assertStatus(200)
            ->assertOk();
    }
}
