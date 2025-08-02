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

final class DeleteCategoryTest extends TestCase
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

    public function test_delete_category(): void
    {
        $user = Admin::first();
        $category = Category::first();

        $this
            ->actingAs($user)
            ->delete('category/' . $category->id)
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Категория была успешно удалена!')
            ->assertStatus(302);

        $this->assertNull(Category::where('id', $category->id)->first());
    }

    public function test_delete_invalid_category(): void
    {
        $user = Admin::first();
        $category = Category::first();

        $this
            ->actingAs($user)
            ->delete('category/' . $category->id + 40)
            ->assertStatus(404);
    }

}
