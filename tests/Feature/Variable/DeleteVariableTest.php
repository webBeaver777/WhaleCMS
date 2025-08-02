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

class DeleteVariableTest extends TestCase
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

    public function test_delete_variable(): void
    {
        $user = Admin::first();
        $variable = Variable::first();

        $this
            ->actingAs($user)
            ->delete('variable/'.$variable->id)
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Статистика была успешно удалена!')
            ->assertStatus(302);

        $this->assertNull(Variable::where('id', $variable->id)->first());
    }

    public function test_delete_invalid_variable(): void
    {
        $user = Admin::first();
        $variable = Variable::first();

        $this
            ->actingAs($user)
            ->delete('variable/'.$variable->id + 20)
            ->assertStatus(404);
    }
}
