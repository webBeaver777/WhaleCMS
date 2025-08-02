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

class PutVariableTest extends TestCase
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

    public function test_update_variable(): void
    {
        $user = Admin::first();
        $variable = Variable::first();

        $data = [
            'key' => 'test_variable_update',
            'value' => '666',
        ];

        $this
            ->actingAs($user)
            ->put('variable/'.$variable->id, $data)
            ->assertRedirect('variable')
            ->assertSessionHas('success', 'Статистика была успешно изменина!')
            ->assertStatus(302);

        $variable->refresh();

        $this->assertEquals('test_variable_update', $variable->key);
        $this->assertEquals('666', $variable->value);
    }

    public function test_update_invalid_variable(): void
    {
        $user = Admin::first();
        $variable = Variable::first();

        $data = [
            'key' => 'test_variable_update',
        ];

        $this
            ->actingAs($user)
            ->put('variable/'.$variable->id, $data)
            ->assertStatus(302);

        $this->assertNull(Variable::where('key', 'test_variable_update')->first());
    }
}
