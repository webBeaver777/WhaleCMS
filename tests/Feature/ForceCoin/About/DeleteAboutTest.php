<?php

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

class DeleteAboutTest extends TestCase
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

    public function test_about_delete_about_unauth(): void
    {
        $this
            ->delete('forcecoin/about/999999')
            ->assertRedirect('/login');
    }

    public function test_about_delete_language_unauth(): void
    {
        $this
            ->delete('forcecoin/about/language/999999')
            ->assertRedirect('/login');
    }

    public function test_about_delete_about_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/about/%s', 999999999))
            ->assertStatus(404);
    }

    public function test_about_delete_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/about/language/%s', 999999999))
            ->assertStatus(404);
    }

    public function test_about_delete_about_success(): void
    {
        $user = Admin::first();

        $about = ForceCoinAbout::create([
            'content' => 'This is test content',
        ]);

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/about/%s', $about->id))
            ->assertStatus(302);
    }

    public function test_about_delete_language_success(): void
    {
        $user = Admin::first();

        $about = ForceCoinAbout::create([
            'content' => 'This is test content',
        ]);

        $aboutLanguage = Translation::create([
            'translatable_type' => 'forcecoin_about',
            'translatable_id' => $about->id,
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/about/language/%s', $aboutLanguage->id))
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language block delete successfully!';
            })
            ->assertStatus(302);
    }
}
