<?php

declare(strict_types=1);

namespace Tests\Feature\ForceCoin\FAQ;

use App\Models\Admin;
use App\Models\ForceCoinAbout;
use App\Models\ForceCoinFAQ;
use App\Models\Roadmap;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetFAQTest extends TestCase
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

    public function test_faq_index_unauth(): void
    {
        $this
            ->get('forcecoin/faq')
            ->assertRedirect('/login');
    }

    public function test_faq_index(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('forcecoin/faq')
            ->assertViewIs('forcecoin.faq.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_faq_show_success(): void
    {
        $user = Admin::first();

        $faq = ForceCoinFAQ::create([
            'question' => 'What is ForceCoin?',
            'answer' => 'ForceCoin is a cryptocurrency',
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/faq/show/%s', $faq->id))
            ->assertViewIs('forcecoin.faq.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_faq_show_language_success(): void
    {
        $user = Admin::first();

        $faq = ForceCoinFAQ::create([
            'question' => 'What is ForceCoin?',
            'answer' => 'ForceCoin is a cryptocurrency',
        ]);

        $faqLanguage = Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'question',
            'language' => 'en',
            'text' => 'What is ForceCoin?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'answer',
            'language' => 'en',
            'text' => 'ForceCoin is a cryptocurrency',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this
            ->actingAs($user)
            ->get(sprintf('forcecoin/faq/show/language/%s', $faqLanguage->id))
            ->assertStatus(200)
            ->assertJson([
                'language' => 'en',
                'text' => 'What is ForceCoin?',
            ])
            ->assertOk();
    }
}
