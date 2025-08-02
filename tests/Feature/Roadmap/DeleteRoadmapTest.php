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

class DeleteRoadmapTest extends TestCase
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

    public function test_roadmap_delete_unauth(): void
    {
        $this
            ->delete('content/roadmap/delete')
            ->assertRedirect('/login');
    }

    public function test_roadmap_delete_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->delete('content/roadmap/9999999')
            ->assertStatus(404);
    }

    public function test_roadmap_delete_success(): void
    {
        $user = Admin::first();

        $roadmap = Roadmap::create([
            'title' => 'First event Roadmap',
        ]);

        $this
            ->actingAs($user)
            ->delete(sprintf('content/roadmap/%s', $roadmap->id))
            ->assertSessionHas('success', function ($value) {
                return $value === 'Roadmap delete successfully!';
            })
            ->assertStatus(302);
    }
}
