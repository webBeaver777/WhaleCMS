<?php

namespace FAQ;

use App\Models\Admin;
use App\Models\FaqSection;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class FaqSectionTest extends TestCase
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

    public function test_unauthorized_user_cannot_access_faq_sections(): void
    {
        $this->get('/faq/sections')
            ->assertRedirect('/login');
    }

    public function test_admin_can_view_faq_sections(): void
    {
        $user = Admin::first();

        $this->actingAs($user)
            ->get('/faq/sections')
            ->assertStatus(200)
            ->assertViewIs('faq.sections.index');
    }

    public function test_admin_can_create_faq_section(): void
    {
        $user = Admin::first();

        $data = [
            'section' => 'General Questions'
        ];

        $this->actingAs($user)
            ->post('/faq/sections', $data)
            ->assertRedirect('/faq/sections')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('faq_sections', ['id' => 1]);
    }

    public function test_admin_cannot_create_faq_section_without_required_fields(): void
    {
        $user = Admin::first();

        $this->actingAs($user)
            ->post('/faq/sections', [])
            ->assertSessionHasErrors(['section']);
    }
    public function test_admin_can_update_faq_section(): void
    {
        $user = Admin::first();

        // Создаем тестовую секцию
        $section = FaqSection::create();

        // Добавляем базовый английский перевод
        $section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'Original Section'
        ]);

        $updateData = [
            'language' => 'en',
            'section' => 'Updated Section Name'
        ];

        $this->actingAs($user)
            ->put("/faq/sections/{$section->id}", $updateData)
            ->assertRedirect('/faq/sections')
            ->assertSessionHas('success', 'FAQ section updated successfully.');

        // Проверяем что перевод обновился
        $this->assertEquals(
            'Updated Section Name',
            $section->refresh()->getSection('en')
        );
    }

    public function test_admin_can_add_translation_to_section(): void
    {
        $user = Admin::first();

        // Создаем секцию с английским переводом
        $section = FaqSection::create();
        $section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'General Questions'
        ]);

        // Добавляем русский перевод
        $translationData = [
            'language' => 'ru',
            'section' => 'Общие вопросы'
        ];

        $this->actingAs($user)
            ->put("/faq/sections/{$section->id}/translations", $translationData)
            ->assertSessionHas('success', 'Translations updated successfully.')
            ->assertRedirect();

        // Проверяем что оба перевода существуют
        $section->refresh(); // Обновляем модель из базы данных
        $this->assertEquals('General Questions', $section->getSection('en'));
        $this->assertEquals('Общие вопросы', $section->getSection('ru'));
    }

    public function test_admin_cannot_add_invalid_translation(): void
    {
        $user = Admin::first();

        $section = FaqSection::create();
        $section->translations()->create([
            'language' => 'en',
            'field' => 'section',
            'text' => 'General Questions'
        ]);

        // Пытаемся добавить перевод без обязательных полей
        $invalidData = [
            'language' => 'ru'
            // отсутствует поле 'section'
        ];

        $this->actingAs($user)
            ->put("/faq/sections/{$section->id}/translations", $invalidData)
            ->assertSessionHasErrors(['section'])
            ->assertRedirect();
    }
}