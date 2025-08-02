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

class PostAboutTest extends TestCase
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

    public function test_about_store_language_unauth(): void
    {
        $this
            ->post('content/about/store/language')
            ->assertRedirect('/login');
    }

    public function test_about_store_language_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('content/about/store/language')
            ->assertSessionHas('errors')
            ->assertStatus(302);
    }

    public function test_about_store_language_success(): void
    {
        $user = Admin::first();

        $block = 'block_3';

        $this
            ->actingAs($user)
            ->post('content/about/store/language', [
                'translatable_type' => 'about',
                'translatable_id' => substr($block, -1),
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is text',
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language block store successfully!';
            })
            ->assertStatus(302);
    }

    public function test_about_update_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post( 'content/about/update/language/9999999999', [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is text',
            ] )
            ->assertStatus(404);
    }

    public function test_about_update_language_success(): void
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
            ->post( sprintf('content/about/update/language/%s', $about->id), [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is new text',
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language block update successfully!';
            })
            ->assertStatus(302);
    }
}
