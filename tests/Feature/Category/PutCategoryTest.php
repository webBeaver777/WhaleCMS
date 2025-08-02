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

final class PutCategoryTest extends TestCase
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

    public function test_update_category(): void
    {
        $user = Admin::first();
        $category = Category::first();

        $this
            ->actingAs($user)
            ->put('category/' . $category->id, [
                'name' => 'test_category_update',
                'name_ru' => 'update_test_category_ru',
            ])
            ->assertRedirect('category')
            ->assertSessionHas('success', 'Категория была успешно изменина!')
            ->assertStatus(302);

        $category->refresh();
        $this->assertEquals('test_category_update', $category->name);
        $this->assertEquals('update_test_category_ru', $category->name_ru);
    }

    public function test_update_invalid_category(): void
    {
        $user = Admin::first();
        $category = Category::first();

        $this
            ->actingAs($user)
            ->put('category/' . $category->id, [
                'name_ru' => 'update_test_category_ru',
            ])
            ->assertRedirect('/')
            ->assertStatus(302);

        $this->assertNull(Category::where('name_ru', 'update_test_category_ru')->first());
    }
}
