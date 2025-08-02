<?php

declare(strict_types=1);

namespace Tests\Feature\Content\Terms;

use App\Models\Admin;
use App\Models\Terms;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetTermsTest extends TestCase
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

    public function test_terms_index_unauth(): void
    {
        $this
            ->get('content/terms')
            ->assertRedirect('/login');
    }

    public function test_terms_index(): void
    {
        $user = Admin::first();
        $terms = Terms::create([
            'title' => '',
            'content' => '',
        ]);
        $this
            ->actingAs($user)
            ->get('content/terms')
            ->assertRedirect('content/terms/show/'.$terms->id);
    }

    public function test_terms_show_success(): void
    {
        $user = Admin::first();

        $terms = Terms::first();

        if (!$terms) {
            Terms::create([
                'title' => '',
                'content' => '',
            ]);
            $terms = Terms::first();
        }

        $this
            ->actingAs($user)
            ->get(sprintf('content/terms/show/%s', $terms->id))
            ->assertViewIs('terms.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_terms_show_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('content/about/terms/language/9999999999')
            ->assertStatus(404);
    }

    public function test_terms_show_language_success(): void
    {
        $user = Admin::first();

        $terms = Terms::first();

        if (!$terms) {
            Terms::create([
                'title' => '',
                'content' => '',
            ]);
            $terms = Terms::first();
        }

        $translation = Translation::create([
            'translatable_type' => 'terms',
            'translatable_id' => $terms->id,
            'language' => 'en',
            'field' => 'title',
            'text' => 'This is text',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('content/terms/show/language/%s', $translation->id))
            ->assertViewIs('terms.partial.edit-translations-fields')
            ->assertStatus(200)
            ->assertOk();
    }
}
