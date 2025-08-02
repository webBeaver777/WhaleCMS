<?php

namespace Tests\Feature\ForceCoin\FAQ;

use App\Models\Admin;
use App\Models\ForceCoinAbout;
use App\Models\ForceCoinFAQ;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class DeleteFAQTest extends TestCase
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

    public function test_faq_delete_unauth(): void
    {
        $this
            ->delete('forcecoin/faq/999999')
            ->assertRedirect('/login');
    }

    public function test_faq_delete_success(): void
    {
        $user = Admin::first();

        $faq = new ForceCoinFAQ();
        $faq->question = 'This is faq question';
        $faq->answer = 'This is faq answer';
        $faq->save();

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/faq/%s', $faq->id))
            ->assertStatus(302);
    }

    public function test_faq_language_delete_success(): void
    {
        $user = Admin::first();

        $faq = new ForceCoinFAQ();
        $faq->question = 'This is faq question';
        $faq->answer = 'This is faq answer';
        $faq->save();

        $faqLanguage = Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'answer',
            'language' => 'en',
            'text' => $faq->answer
        ]);

        $this
            ->actingAs($user)
            ->delete(sprintf('forcecoin/faq/language/%s', $faqLanguage->id))
            ->assertStatus(302);
    }
}
