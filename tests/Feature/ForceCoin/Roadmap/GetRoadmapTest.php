<?php

declare(strict_types=1);

namespace Tests\Feature\ForceCoin\Roadmap;

use App\Models\Admin;
use App\Models\ForceCoinRoadmap;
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
            ->get('forcecoin/roadmap')
            ->assertRedirect('/login');
    }

    public function test_roadmap_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('forcecoin/roadmap')
            ->assertViewIs('forcecoin.roadmap.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_roadmap_show_success(): void
    {
        $user = Admin::first();

        $roadmap = ForceCoinRoadmap::create([
            'name' => 'Uniteverse',
            'progress' => 67,
            'color' => 'orange',
            'quarterly_date' => 'Q2 2023',
            'sort_id' => 1,
            'point_text' => null,
            'items' => json_encode(['Forcecoin Multimining'])
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/roadmap/show/%s', $roadmap->id))
            ->assertStatus(200)
            ->assertViewIs('forcecoin.roadmap.show')
            ->assertOk();
    }
}
