<?php

namespace Tests\Feature\Settings;

use App\Models\ACL;
use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetSettingsTest extends TestCase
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

    public function test_get_settings_edit(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('settings')
            ->assertViewIs('settings.edit')
            ->assertStatus(200)
            ->assertOk();
    }
}
