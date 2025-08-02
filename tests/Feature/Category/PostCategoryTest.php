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

final class PostCategoryTest extends TestCase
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

    public function test_store_category(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('category', [
                'name' => 'test_category',
                'name_ru' => 'test_category_ru',
            ])
            ->assertRedirect('category')
            ->assertSessionHas('success', 'Категория была успешно добавлена!')
            ->assertStatus(302);

        $this->assertNotNull(Category::where('name', 'test_category')->first());
    }

    public function test_store_invalid_category(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('category', [
                'name_ru' => 'test_category_ru',
            ])
            ->assertRedirect('/')
            ->assertStatus(302);

        $this->assertNull(Category::where('name_ru', 'test_category_ru')->first());
    }
}
