<?php

namespace Tests\Feature\FAQ;

use App\Models\Admin;
use App\Models\FaqItem;
use App\Models\FaqSection;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class FaqItemTest extends TestCase
{
    use DatabaseTruncation;

    private FaqSection $section;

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

        // Создаем секцию для тестов
        $this->section = FaqSection::create();
        $this->section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'Test Section'
        ]);
    }

    public function test_unauthorized_user_cannot_access_faq_items(): void
    {
        $this->get("/faq/sections/{$this->section->id}/items")
            ->assertRedirect('/login');
    }

    public function test_admin_can_view_faq_items(): void
    {
        $user = Admin::first();

        $this->actingAs($user)
            ->get("/faq/sections/{$this->section->id}/items")
            ->assertStatus(200)
            ->assertViewIs('faq.items.index');
    }

    public function test_admin_can_create_faq_item(): void
    {
        $user = Admin::first();

        $itemData = [
            'question' => 'What is FAQ?',
            'answer' => 'FAQ stands for Frequently Asked Questions',
            'sort_order' => 1
        ];

        $this->actingAs($user)
            ->post("/faq/sections/{$this->section->id}/items", $itemData)
            ->assertRedirect("/faq/sections/{$this->section->id}/items")
            ->assertSessionHas('success', 'FAQ item created successfully.');

        // Проверяем что элемент создан и имеет английский перевод
        $item = FaqItem::first();
        $this->assertEquals('What is FAQ?', $item->getQuestion('en'));
        $this->assertEquals('FAQ stands for Frequently Asked Questions', $item->getAnswer('en'));
    }

    public function test_admin_cannot_create_faq_item_without_required_fields(): void
    {
        $user = Admin::first();

        $this->actingAs($user)
            ->post("/faq/sections/{$this->section->id}/items", [])
            ->assertSessionHasErrors(['question', 'answer']);
    }

    public function test_admin_cannot_create_more_than_twenty_items(): void
    {
        $user = Admin::first();

        // Создаем 20 элементов
        for ($i = 0; $i < 20; $i++) {
            FaqItem::create([
                'section_id' => $this->section->id,
                'sort_order' => $i + 1
            ]);
        }

        // Пытаемся создать 21-й элемент
        $itemData = [
            'question' => 'Extra Question',
            'answer' => 'Extra Answer',
            'sort_order' => 21
        ];

        $this->actingAs($user)
            ->post("/faq/sections/{$this->section->id}/items", $itemData)
            ->assertSessionHas('error', 'Maximum number of questions reached');
    }

    public function test_admin_can_update_faq_item_order(): void
    {
        $user = Admin::first();

        // Создаем несколько элементов
        $item1 = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 1
        ]);

        $item2 = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 2
        ]);

        $orderData = [
            'items' => [
                [
                    'id' => $item1->id,
                    'sort_order' => 2
                ],
                [
                    'id' => $item2->id,
                    'sort_order' => 1
                ]
            ]
        ];

        $this->actingAs($user)
            ->postJson('/faq/items/update-order', $orderData)
            ->assertSuccessful()
            ->assertJson(['success' => true]);

        // Проверяем что порядок обновился
        $this->assertEquals(2, $item1->fresh()->sort_order);
        $this->assertEquals(1, $item2->fresh()->sort_order);
    }

    public function test_admin_can_add_translation_to_faq_item(): void
    {
        $user = Admin::first();

        // Создаем элемент с английским переводом
        $item = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 1
        ]);

        $item->translations()->createMany([
            [
                'language' => 'en',
                'field' => 'question',
                'text' => 'What is FAQ?'
            ],
            [
                'language' => 'en',
                'field' => 'answer',
                'text' => 'FAQ stands for Frequently Asked Questions'
            ]
        ]);

        // Добавляем русский перевод
        $translationData = [
            'language' => 'ru',
            'question' => 'Что такое FAQ?',
            'answer' => 'FAQ это часто задаваемые вопросы'
        ];

        $this->actingAs($user)
            ->put("/faq/items/{$item->id}/translations", $translationData)
            ->assertSessionHas('success', 'Translations updated successfully.')
            ->assertRedirect();

        // Проверяем переводы
        $item->refresh();
        $this->assertEquals('What is FAQ?', $item->getQuestion('en'));
        $this->assertEquals('Что такое FAQ?', $item->getQuestion('ru'));
        $this->assertEquals('FAQ stands for Frequently Asked Questions', $item->getAnswer('en'));
        $this->assertEquals('FAQ это часто задаваемые вопросы', $item->getAnswer('ru'));
    }

    public function test_admin_cannot_create_translation_without_both_question_and_answer(): void
    {
        $user = Admin::first();

        $item = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 1
        ]);

        // Пытаемся создать перевод только с вопросом, без ответа
        $invalidData = [
            'language' => 'ru',
            'question' => 'Тестовый вопрос'
            // отсутствует answer
        ];

        $this->actingAs($user)
            ->put("/faq/items/{$item->id}/translations", $invalidData)
            ->assertSessionHasErrors(['answer']);
    }

    public function test_admin_can_delete_faq_item(): void
    {
        $user = Admin::first();

        $item = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 1
        ]);

        // Добавляем переводы
        $item->translations()->createMany([
            [
                'language' => 'en',
                'field' => 'question',
                'text' => 'Test Question'
            ],
            [
                'language' => 'en',
                'field' => 'answer',
                'text' => 'Test Answer'
            ]
        ]);

        $this->actingAs($user)
            ->delete("/faq/items/{$item->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'FAQ item deleted successfully.');

        // Проверяем что элемент и его переводы удалены
        $this->assertDatabaseMissing('faq_items', ['id' => $item->id]);
        $this->assertDatabaseMissing('translations', [
            'translatable_type' => 'faq_item',
            'translatable_id' => $item->id
        ]);
    }

    public function test_admin_can_view_faq_item_translations(): void
    {
        $user = Admin::first();

        $item = FaqItem::create([
            'section_id' => $this->section->id,
            'sort_order' => 1
        ]);

        $this->actingAs($user)
            ->get("/faq/items/{$item->id}/translations")
            ->assertStatus(200)
            ->assertViewIs('faq.items.translations');
    }
}