<?php

namespace Tests\Feature\ACL;

use MFApi;
use Tests\TestCase;
use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\NotificationSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationIndexRequest;

class CheckACLTest extends TestCase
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
        $this->seed(UserSeeder::class);
    }

    public function test_notification_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('notification')
            ->assertStatus(403);
    }

}
