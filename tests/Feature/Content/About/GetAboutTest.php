<?php

declare(strict_types=1);

namespace Tests\Feature\Content\About;

use App\Models\Admin;
use App\Models\Roadmap;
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
            ->get('content/about')
            ->assertRedirect('/login');
    }

    public function test_about_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/about')
            ->assertViewIs('content.about.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_about_show_notfound_404(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/about/show/99999999')
            ->assertStatus(404);
    }

    public function test_about_show_success(): void
    {
        $user = Admin::first();

        $block = 'block_2';

        Translation::create([
            'translatable_type' => 'about',
            'translatable_id' => substr($block, -1),
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/about/show/%s', $block))
            ->assertViewIs('content.about.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_about_show_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/about/show/language/9999999999')
            ->assertStatus(404);
    }

    public function test_about_show_language_success(): void
    {
        $user = Admin::first();

        $block = 'block_3';

        $about = Translation::create([
            'translatable_type' => 'about',
            'translatable_id' => substr($block, -1),
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/about/show/language/%s', $about->id))
            ->assertStatus(200)
            ->assertJson([
                'language' => 'en',
                'text' => 'This is text',
            ])
            ->assertOk();
    }
}
