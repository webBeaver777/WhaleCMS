<?php

namespace Tests\Feature\Contest;

use App\Models\Admin;
use App\Models\Contest;
use Database\Seeders\ACLSeeder;
use Database\Seeders\ContestSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetContestTest extends TestCase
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
        $this->seed(ContestSeeder::class);
    }

    public function test_get_all_contests()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('contest')
            ->assertViewIs('contest.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_edit_view_complaint()
    {
        $user = Admin::first();
        $contest = Contest::first();

        $this
            ->actingAs($user)
            ->get('/contest/'.$contest->id .'/edit')
            ->assertViewIs('contest.edit')
            ->assertViewHas('contest', $contest)
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_create_view_complaint()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('/contest/create')
            ->assertViewIs('contest.create')
            ->assertStatus(200)
            ->assertOk();
    }
}
