<?php

namespace Tests\Feature\Notification;

use App\Models\Notification;
//use MFApi;
use Tests\TestCase;
use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\NotificationSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationIndexRequest;

class GetNotificationTest extends TestCase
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
        $this->seed(NotificationSeeder::class);
    }

    public function test_notification_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('notification')
            ->assertViewIs('notification.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_notification_create(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('notification/create')
            ->assertViewIs('notification.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_notification_edit(): void
    {
        $user = Admin::first();

        $notificationObject = Notification::first();

//        // get posts
//        $response = MFApi::withToken()
//            ->send(new NotificationIndexRequest());
//
//        // first post
//        $notificationObject = $response->object()->data[0];

        $this
            ->actingAs($user)
            ->get( sprintf('notification/%s/edit', $notificationObject->id) )
            ->assertViewIs('notification.edit')
            ->assertStatus(200)
            ->assertOk();
    }
}
