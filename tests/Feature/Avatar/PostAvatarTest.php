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

class PostAvatarTest extends TestCase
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

    public function test_reset_avatar(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('reset/' . $user->id . '/avatar')
            ->assertRedirect('/')
            ->assertStatus(302);
    }

    public function test_reset_invalid_avatar(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('reset/' . $user->id + 100 . '/avatar')
            ->assertStatus(404);
    }

}
