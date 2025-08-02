<?php

namespace Tests\Feature\Settings;

use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PutSettingsTest extends TestCase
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

    public function test_put_settings_edit(): void
    {
        $user = Admin::first();

        $data = [
            'password' => 'Test123',
            'password_confirmation' => 'Test123',
        ];

        $this
            ->actingAs($user)
            ->put('settings/update', $data)
            ->assertStatus(302);
    }
}
