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

class PostContestTest extends TestCase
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

    public function test_store_contest()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('contest/', [
                'dateOf' => '2021-09-09',
                'dateTo' => '2021-09-09',
                'templates' => [],
            ])
            ->assertRedirect('/contest')
            ->assertSessionHas('success', 'Конкурс был успешно создан!')
            ->assertStatus(302);

        $contest = Contest::where('date_of', '2021-09-09')->first();

        $this->assertNotNull($contest);
        $this->assertEquals('2021-09-09', $contest->date_of);
        $this->assertEquals('2021-09-09', $contest->date_to);
    }

    public function test_store_contest_invalid()
    {
        $user = Admin::first();
        $contest = Contest::first();

        $this
            ->actingAs($user)
            ->post('contest/', [
                'dateTo' => '2021-09-09',
                'templates' => [],
            ])
            ->assertRedirect('/')
            ->assertStatus(302);
    }
}
