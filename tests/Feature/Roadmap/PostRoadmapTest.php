<?php

namespace Tests\Feature\Roadmap;

use App\Models\Admin;
use App\Models\Roadmap;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostRoadmapTest extends TestCase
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

    public function test_roadmap_store_unauth(): void
    {
        $this
            ->post('content/roadmap/store')
            ->assertRedirect('/login');
    }

    public function test_roadmap_store_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('content/roadmap/store')
            ->assertSessionHas('errors')
            ->assertStatus(302);
    }

    public function test_roadmap_store_success(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('content/roadmap/store', [
                'title' => 'Test event roadmap',
                'sort_id' => 1,
                'done' => true,
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Roadmap created successfully!';
            })
            ->assertStatus(302);
    }

    public function test_roadmap_update_unauth(): void
    {
        $this
            ->post('content/roadmap/update/999999999')
            ->assertRedirect('/login');
    }

    public function test_roadmap_update_no_data(): void
    {
        $user = Admin::first();

        $roadmap = Roadmap::create([
            'title' => 'First event Roadmap',
        ]);

        $this
            ->actingAs($user)
            ->post(sprintf('content/roadmap/update/%s', $roadmap->id))
            ->assertSessionHas('errors')
            ->assertStatus(302);
    }

    public function test_roadmap_update_with_all_data_success(): void
    {
        $user = Admin::first();

        $roadmap = Roadmap::create([
            'title' => 'First event Roadmap',
            'sort_id' => 2,
        ]);

        $this
            ->actingAs($user)
            ->post(sprintf('content/roadmap/update/%s', $roadmap->id), [
                'title' => 'Test event roadmap',
                'sort_id' => 3,
                'done' => true,
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Roadmap updated successfully!';
            })
            ->assertStatus(302);
    }
}
