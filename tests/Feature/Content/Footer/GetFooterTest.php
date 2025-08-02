<?php

declare(strict_types=1);

namespace Tests\Feature\Content\Footer;

use App\Models\Admin;
use App\Models\Footer;
use App\Models\Roadmap;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetFooterTest extends TestCase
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

    public function test_footer_index_unauth(): void
    {
        $this
            ->get('content/footer')
            ->assertRedirect('/login');
    }

    public function test_footer_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/footer')
            ->assertViewIs('content.footer.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_footer_show_languages_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/footer/show-languages/9999999999')
            ->assertStatus(404);
    }

    public function test_footer_show_languages_success(): void
    {
        $user = Admin::first();

        $footer = Footer::create([
            'name' => 'First item',
            'type' => 'title'
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/footer/show-languages/%s', $footer->id))
            ->assertViewIs('content.footer.translations.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_footer_show_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/footer/show-language/9999999999')
            ->assertStatus(404);
    }

    public function test_footer_show_language_success(): void
    {
        $user = Admin::first();

        $footer = Footer::create([
            'name' => 'First item',
            'type' => 'title'
        ]);

        $translation = Translation::create([
            'translatable_type' => 'footer',
            'translatable_id' => $footer->id,
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/footer/show-language/%s', $translation->id))
            ->assertStatus(200)
            ->assertJson([
                'language' => 'en',
                'text' => 'This is text',
            ])
            ->assertOk();
    }
}
