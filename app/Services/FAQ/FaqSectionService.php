<?php

namespace App\Services\FAQ;

use App\Models\FaqSection;
use App\Models\Translation;
use Exception;
use Illuminate\Support\Facades\DB;

class FaqSectionService
{
    /**
     * Создание новой секции с обязательным английским переводом
     */
    public function create(array $data): FaqSection
    {
        return DB::transaction(function () use ($data) {
            // Создаем секцию
            $section = FaqSection::create();

            // Создаем английский перевод
            $section->translations()->create([
                'language' => 'en',
                'field' => 'section',
                'text' => $data['section']
            ]);

            return $section;
        });
    }

    /**
     * Обновление переводов для секции
     */
    public function updateTranslations(
        FaqSection $section,
        string $language,
        array $data
    ): void {
        // Проверяем, что не пытаемся удалить английский перевод
        if ($language === 'en' && empty($data['section'])) {
            throw new Exception('English translation cannot be empty');
        }

        DB::transaction(function() use ($section, $language, $data) {
            Translation::updateOrCreate(
                [
                    'translatable_id' => $section->id,
                    'translatable_type' => 'faq_section',
                    'language' => $language,
                    'field' => 'section',
                ],
                ['text' => $data['section']]
            );
        });
    }

    /**
     * Удаление секции
     */
    public function delete(FaqSection $section): void
    {
        DB::transaction(function () use ($section) {
            $section->translations()->delete();
            $section->delete();
        });
    }
}