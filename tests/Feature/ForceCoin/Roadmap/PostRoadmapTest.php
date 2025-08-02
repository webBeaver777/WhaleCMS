<?php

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

    public function test_roadmap_update_unauth(): void
    {
        $this
            ->post('forcecoin/roadmap/update/999999999')
            ->assertRedirect('/login');
    }

    public function test_roadmap_update_no_data(): void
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
            ->post(sprintf('forcecoin/roadmap/update/%s', $roadmap->id))
            ->assertStatus(302);
    }

    public function test_roadmap_update_with_all_data_success(): void
    {
        $user = Admin::first();

        $roadmap = ForceCoinRoadmap::create([
            'name' => 'Uniteverse',
            'progress' => 67,
            'color' => 'orange',
            'quarterly_date' => 'Q2 2023',
            'sort_id' => 2,
            'point_text' => null,
            'items' => json_encode(['Forcecoin Multimining'])
        ]);

        $this
            ->actingAs($user)
            ->post(sprintf('forcecoin/roadmap/update/%s', $roadmap->id), [
                'name' => 'Test event roadmap',
                'progress' => 100,
            ])
            ->assertStatus(302);
    }
}
