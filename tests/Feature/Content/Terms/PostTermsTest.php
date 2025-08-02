<?php

declare(strict_types=1);

namespace Tests\Feature\Content\Terms;

use App\Models\Admin;
use App\Models\Roadmap;
use App\Models\Terms;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostTermsTest extends TestCase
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

    public function test_terms_store_language_unauth(): void
    {
        $this
            ->post('content/terms/store/language')
            ->assertRedirect('/login');
    }

    public function test_terms_store_language_success(): void
    {
        $user = Admin::first();

        $terms = Terms::first();
        if (!$terms) {
            $terms = Terms::create([
                'title' => '',
                'content' => '',
            ]);
        }

        $this
            ->actingAs($user)
            ->post('content/terms/store/language', [
                'translatable_type' => 'terms',
                'translatable_id' => $terms->id,
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is text',
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language block store successfully!';
            })
            ->assertStatus(302);
    }

    public function test_terms_update_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post( 'content/terms/update/language/9999999999', [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is text',
            ] )
            ->assertStatus(404);
    }

    public function test_terms_update_language_success(): void
    {
        $user = Admin::first();

        $terms = Terms::first();
        if (!$terms) {
            $terms = Terms::create([
                'title' => '',
                'content' => '',
            ]);
        }

        $about = Translation::create([
            'translatable_type' => 'terms',
            'translatable_id' => $terms->id,
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->post( sprintf('content/terms/update/language/%s', $about->id), [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is new text',
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Terms updated successfully!';
            })
            ->assertStatus(302);
    }
}
