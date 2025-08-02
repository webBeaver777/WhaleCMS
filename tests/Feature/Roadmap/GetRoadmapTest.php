<?php

declare(strict_types=1);

namespace Tests\Feature\Roadmap;

use App\Models\Admin;
use App\Models\Roadmap;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetRoadmapTest extends TestCase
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

    public function test_roadmap_index_unauth(): void
    {
        $this
            ->get('content/roadmap')
            ->assertRedirect('/login');
    }

    public function test_roadmap_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/roadmap')
            ->assertViewIs('content.roadmap.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_roadmap_show_notfound_404(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/roadmap/99999999')
            ->assertStatus(404);
    }

    public function test_roadmap_show_success(): void
    {
        $user = Admin::first();

        $roadmap = Roadmap::create([
            'title' => 'First event Roadmap',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/roadmap/%s', $roadmap->id))
            ->assertStatus(200)
            ->assertJson([
                'title' => 'First event Roadmap',
            ])
            ->assertOk();
    }
}
