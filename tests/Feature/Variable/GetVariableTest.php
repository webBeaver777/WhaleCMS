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

class GetVariableTest extends TestCase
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

    public function test_get_all_variable(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('variable')
            ->assertViewIs('variable.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_create_variable(): void
    {
        $user = Admin::first();
        $this
            ->actingAs($user)
            ->get('variable/create')
            ->assertViewIs('variable.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_edit_variable(): void
    {
        $user = Admin::first();
        $variable = Variable::first();

        $this
            ->actingAs($user)
            ->get('variable/'.$variable->id.'/edit')
            ->assertViewIs('variable.edit')
            ->assertViewHas('variable', $variable)
            ->assertStatus(200)
            ->assertOk();
    }
}
