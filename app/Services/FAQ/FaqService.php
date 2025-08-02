<?php

namespace App\Services\FAQ;

use App\Models\FaqItem;
use App\Models\Translation;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FaqService
{
    private const MAX_QUESTIONS = 20;

    /**
     * Создание нового вопроса с обязательным английским переводом
     * @param int $sectionId
     * @param array $data
     * @return FaqItem
     * @throws Exception
     */
    public function create(int $sectionId, array $data): FaqItem
    {
        // проверяем лимит вопросов (не больше 20)
        $questionsCount = FaqItem::query()
            ->where('section_id', $sectionId)->count();

        if ($questionsCount >= self::MAX_QUESTIONS) {
            throw new Exception('Maximum number of questions reached');
        }

        return DB::transaction(function () use ($sectionId, $data) {
            // создаем FAQ item
            $item = FaqItem::create([
                'section_id' => $sectionId,
                'sort_order' => $data['sort_order'] ?? 0
            ]);

            // создаем английские переводы
            $item->translations()->createMany([
                [
                    'language' => 'en',
                    'field' => 'question',
                    'text' => $data['question'] // изменил поле, убрал _en
                ],
                [
                    'language' => 'en',
                    'field' => 'answer',
                    'text' => $data['answer'] // изменил поле
                ]
            ]);

            return $item;
        });
    }

    /**
     * Обновление переводов для вопроса
     * @param FaqItem $item
     * @param string $language
     * @param array $data
     * @return void
     * @throws Exception
     */
    public function updateTranslations(
        FaqItem $item,
        string $language,
        array $data
    ): void
    {
        // проверяем, что не пытаемся удалить английский перевод
        if($language === 'en' && (empty($data['question']) || empty($data['answer']))) {
            throw new Exception('English translation cannot be empty');
        }

        // проверяем все ли ключи заполнены - вопрос/ответ
        if (!isset($data['question']) || !isset($data['answer'])) {
            throw new InvalidArgumentException('Both question and answer are required');
        }

        DB::transaction(function() use ($item, $language, $data) {
            Translation::updateOrCreate(
                [
                    'translatable_id' => $item->id,
                    'translatable_type' => 'faq_item',
                    'language' => $language,
                    'field' => 'question',
                ],
                ['text' => $data['question']]
            );

            Translation::updateOrCreate(
                [
                    'translatable_id' => $item->id,
                    'translatable_type' => 'faq_item',
                    'language' => $language,
                    'field' => 'answer',
                ],
                ['text' => $data['answer']]
            );
        });
    }

    /**
     * @param FaqItem $item
     * @return void
     * @throws Exception
     */
    public function delete(FaqItem $item): void
    {
        DB::transaction(function () use ($item) {
            // удаляем связанные переводы
            $item->translations()->delete();
            // удаляем сам элемент
            $item->delete();
        });
    }

    /**
     * Обновление порядка FAQ элементов
     *
     * @param array $items
     * @return void
     * @throws Exception
     */
    public function updateOrder(array $items): void
    {
        try {
            DB::transaction(function() use ($items) {
                foreach ($items as $item) {
                    FaqItem::where('id', $item['id'])
                        ->update(['sort_order' => $item['sort_order']]);
                }
            });
        } catch (\Exception $e) {
            \Log::error('Failed to update FAQ items order', [
                'error' => $e->getMessage(),
                'items' => $items
            ]);

            throw new Exception('Failed to update items order: ' . $e->getMessage());
        }
    }

}
