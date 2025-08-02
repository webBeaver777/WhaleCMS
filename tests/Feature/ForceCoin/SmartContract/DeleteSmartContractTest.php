<?php

namespace Tests\Feature\ForceCoin\SmartContract;

use App\Models\Admin;
use App\Models\ForceCoinAbout;
use App\Models\ForcecoinSmartContracts;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class DeleteSmartContractTest extends TestCase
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

    public function test_smartcontracts_delete_unauth(): void
    {
        $this
            ->delete('forcecoin/smart-contracts/9999999999')
            ->assertRedirect('/login');
    }

    public function test_smartcontracts_delete_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->delete('forcecoin/smart-contracts/9999999999')
            ->assertStatus(404);
    }

    public function test_smartcontracts_delete_success(): void
    {
        $user = Admin::first();

        $smartContract = ForcecoinSmartContracts::create([
            'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d3',
            'title' => 'This is title',
        ]);

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/smart-contracts/%s', $smartContract->id))
            ->assertStatus(302);
    }
}
