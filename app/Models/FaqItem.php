<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class FaqItem extends Model
{
    use HasFactory;

    protected $table = 'faq_items';

    protected $fillable = [
        'section_id',
        'sort_order'
    ];

    public function getMorphClass()
    {
        return 'faq_item';
    }

    // связь с секцией
    public function section(): BelongsTo
    {
        return $this->belongsTo(FaqSection::class);
    }

    // полиморфная связь с переводами
    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    // получение вопроса для конкретного языка
    public function getQuestion(string $language): ?string
    {
        return $this->translations()
            ->where('language', $language)
            ->where('field', 'question')
            ->value('text');
    }

    // получение ответа для конкретного языка
    public function getAnswer(string $language)
    {
        return $this->translations()
            ->where('language', $language)
            ->where('field', 'answer')
            ->value('text');
    }

    // проверка наличия английского перевода
    public function hasEnglishTranslation(): bool
    {
        return $this->translations()
            ->where('language', 'en')
            ->whereIn('field', ['question', 'answer'])
            ->count() === 2;
    }

}
