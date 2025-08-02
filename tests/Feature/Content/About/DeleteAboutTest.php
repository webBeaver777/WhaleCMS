<?php

declare(strict_types=1);

namespace Tests\Feature\Content\About;

use App\Models\Admin;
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

    public function test_about_delete_language_unauth(): void
    {
        $this
            ->delete('content/about/language/999999')
            ->assertRedirect('/login');
    }

    public function test_about_delete_language_success(): void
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
            ->delete(sprintf('content/about/language/%s', $about->id))
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language block delete successfully!';
            })
            ->assertStatus(302);
    }
}
