<?php

declare(strict_types=1);

namespace Tests\Feature\ForceCoin\About;

use App\Models\Admin;
use App\Models\ForceCoinAbout;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetAboutTest extends TestCase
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

    public function test_about_index_unauth(): void
    {
        $this
            ->get('forcecoin/about')
            ->assertRedirect('/login');
    }

    public function test_about_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('forcecoin/about')
            ->assertViewIs('forcecoin.about.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_about_show_success(): void
    {
        $user = Admin::first();

        $about = ForceCoinAbout::create(['content' => 'This is content']);
        Translation::create([
            'translatable_type' => 'forcecoin_about',
            'translatable_id' => $about->id,
            'field' => 'content',
            'language' => 'en',
            'text' => 'This is content',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/about/show/%s', $about->id))
            ->assertViewIs('forcecoin.about.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_about_show_language_success(): void
    {
        $user = Admin::first();

        $about = ForceCoinAbout::create(['content' => 'This is content']);
        Translation::create([
            'translatable_type' => 'forcecoin_about',
            'translatable_id' => $about->id,
            'field' => 'content',
            'language' => 'en',
            'text' => 'This is content',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/about/show/language/%s', $about->id))
            ->assertStatus(200)
            ->assertJson([
                'language' => 'en',
                'text' => 'This is content',
            ])
            ->assertOk();
    }
}
