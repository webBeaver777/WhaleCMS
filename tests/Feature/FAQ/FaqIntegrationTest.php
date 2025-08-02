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

class FaqIntegrationTest extends TestCase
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

    public function test_section_shows_correct_items_count(): void
    {
        $user = Admin::first();

        $section = FaqSection::create();
        $section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'Test Section'
        ]);

        // Создаем несколько элементов
        for ($i = 1; $i <= 3; $i++) {
            FaqItem::create([
                'section_id' => $section->id,
                'sort_order' => $i
            ]);
        }

        $response = $this->actingAs($user)
            ->get('/faq/sections');

        $response->assertSee('3', false); // Проверяем что видно количество элементов
    }

    public function test_translatable_fields_consistency(): void
    {
        $user = Admin::first();

        $section = FaqSection::create();

        // Создаем элемент с переводами
        $item = FaqItem::create([
            'section_id' => $section->id,
            'sort_order' => 1
        ]);

        // Добавляем переводы для обоих полей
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

        // Пробуем добавить перевод только для одного поля
        $translationData = [
            'language' => 'ru',
            'question' => 'Тестовый вопрос'
            // Намеренно пропускаем answer
        ];

        $this->actingAs($user)
            ->put("/faq/items/{$item->id}/translations", $translationData)
            ->assertSessionHasErrors();
    }

    public function test_section_deletion_with_items_protection(): void
    {
        $user = Admin::first();

        $section = FaqSection::create();
        $section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'Test Section'
        ]);

        // Создаем элемент в секции
        FaqItem::create([
            'section_id' => $section->id,
            'sort_order' => 1
        ]);

        // Пытаемся удалить секцию с элементами
        $response = $this->actingAs($user)
            ->delete("/faq/sections/{$section->id}");

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('faq_sections', ['id' => $section->id]);
    }
}