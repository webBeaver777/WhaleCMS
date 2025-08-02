<?php

declare(strict_types=1);

namespace Tests\Feature\ForceCoin\SmartContract;

use App\Models\Admin;
use App\Models\ForceCoinAbout;
use App\Models\ForcecoinSmartContracts;
use App\Models\Roadmap;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetSmartContractTest extends TestCase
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

    public function test_smartcontracts_index_unauth(): void
    {
        $this
            ->get('forcecoin/smart-contracts')
            ->assertRedirect('/login');
    }

    public function test_smartcontracts_index_success(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('forcecoin/smart-contracts')
            ->assertStatus(200)
            ->assertViewIs('forcecoin.smart-contracts.index')
            ->assertOk();
    }

    public function test_smartcontracts_show_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('forcecoin/smart-contracts/99999999999')
            ->assertStatus(404);
    }

    public function test_smartcontracts_show_success(): void
    {
        $user = Admin::first();

        $smartContract = ForcecoinSmartContracts::create([
            'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d3',
            'title' => 'This is title',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/smart-contracts/%s', $smartContract->id))
            ->assertStatus(200)
            ->assertJson([
                'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d3',
            ])
            ->assertOk();
    }
}
