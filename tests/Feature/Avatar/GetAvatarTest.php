<?php

declare(strict_types=1);

namespace Tests\Feature\Avatar;

use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetAvatarTest extends TestCase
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
    }

    public function test_get_avatar(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('avatar')
            ->assertViewIs('avatar.index')
            ->assertStatus(200)
            ->assertOk();
    }
}
