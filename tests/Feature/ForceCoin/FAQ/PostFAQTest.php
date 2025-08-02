<?php

declare(strict_types=1);

namespace Tests\Feature\ForceCoin\FAQ;

use App\Models\Admin;
use App\Models\ForceCoinFAQ;
use App\Models\Roadmap;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostFAQTest extends TestCase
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

    public function test_faq_store_language_unauth(): void
    {
        $this
            ->post('forcecoin/faq/store/language')
            ->assertRedirect('/login');
    }

    public function test_faq_store_language_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('forcecoin/faq/store/language')
            ->assertStatus(302);
    }

    public function test_faq_store_language_success(): void
    {
        $user = Admin::first();

        $faq = ForceCoinFAQ::create([
            'question' => 'What is ForceCoin?',
            'answer' => 'ForceCoin is a cryptocurrency',
        ]);

        $this
            ->actingAs($user)
            ->post('forcecoin/faq/store/language', [
                'translatable_type' => 'faq',
                'translatable_id' => $faq->id,
                'field' => 'question',
                'language' => 'en',
                'text' => 'This is text',
            ])
            ->assertStatus(302);
    }

    public function test_faq_update_language_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post( 'forcecoin/faq/update/language/9999999999', [
                'field' => 'question',
                'language' => 'en',
                'text' => 'This is text',
            ] )
            ->assertStatus(404);
    }

    public function test_faq_update_language_success(): void
    {
        $user = Admin::first();

        $faq = ForceCoinFAQ::create([
            'question' => 'What is ForceCoin?',
            'answer' => 'ForceCoin is a cryptocurrency',
        ]);

        $translation = Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'question',
            'language' => 'en',
            'text' => 'What is ForceCoin?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this
            ->actingAs($user)
            ->post( sprintf('forcecoin/faq/update/language/%s', $translation->id), [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is new text',
            ])
            ->assertStatus(302);
    }
}
