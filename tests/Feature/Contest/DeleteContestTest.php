<?php

namespace Tests\Feature\Contest;

use App\Models\Admin;
use App\Models\BanUser;
use App\Models\Complaint;
use App\Models\Contest;
use App\Models\VideoTestimonial;
use Database\Seeders\ACLSeeder;
use Database\Seeders\ComplaintSeeder;
use Database\Seeders\ContestSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VideoTestimonialSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class DeleteContestTest extends TestCase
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

    public function test_delete_contest()
    {
        $user = Admin::first();
        $contest = Contest::first();

        $this
            ->actingAs($user)
            ->delete('contest/' . $contest->id)
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Пост удален!')
            ->assertStatus(302);

        $this->assertNull(Contest::where('id', $contest->id)->first());
    }

    public function test_delete_contest_invalid()
    {
        $user = Admin::first();
        $contest = Contest::first();

        $this
            ->actingAs($user)
            ->delete('contest/' . $contest->id + 200)
            ->assertStatus(404);
    }
}
