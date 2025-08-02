<?php

namespace Tests\Feature\Variable;

use App\Models\Admin;
use App\Models\Variable;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VariableSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostVariableTest extends TestCase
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
        $this->seed(VariableSeeder::class);
    }

    public function test_store_variable(): void
    {
        $user = Admin::first();

        $data = [
            'key' => 'test_variable',
            'value' => '777',
        ];

        $this
            ->actingAs($user)
            ->post('variable', $data)
            ->assertRedirect('variable')
            ->assertSessionHas('success', 'Статистика была успешно добавлена!')
            ->assertStatus(302);

        $this->assertNotNull(Variable::where('key', 'test_variable')->first());
    }

    public function test_store_invalid_variable(): void
    {
        $user = Admin::first();

        $data = [
            'value' => '777',
        ];

        $this
            ->actingAs($user)
            ->post('variable', $data)
            ->assertStatus(302);

        $this->assertNull(Variable::where('value', '777')->first());
    }
}
