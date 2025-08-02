<?php

namespace Tests\Feature\ForceCoin\SmartContract;

use App\Models\Admin;
use App\Models\ForcecoinSmartContracts;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostSmartContractTest extends TestCase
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

    public function test_smartcontract_unauth(): void
    {
        $this
            ->post('forcecoin/smart-contracts')
            ->assertRedirect('/login');
    }

    public function test_smartcontract_store_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('forcecoin/smart-contracts')
            ->assertStatus(302);
    }

    public function test_smartcontract_store_success(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('forcecoin/smart-contracts', [
                'title' => 'This is a title',
                'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d3',
            ])
            ->assertStatus(302);
    }

    public function test_smartcontract_update_success(): void
    {
        $user = Admin::first();

        $smartContract = ForcecoinSmartContracts::create([
            'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d3',
            'title' => 'This is title',
        ]);

        $this
            ->actingAs($user)
            ->put(sprintf('forcecoin/smart-contracts/%s', $smartContract->id), [
                'title' => 'This is a title updated',
                'contract' => '0xA77ed4939578e3e4961fAAf54B53c1ddaF6512d4',
            ])
            ->assertStatus(302);
    }
}
