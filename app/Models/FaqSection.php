<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class FaqSection extends Model
{
    use HasFactory;

    protected $table = 'faq_sections';
    protected $guarded = [];

    public function getMorphClass()
    {
        return 'faq_section';
    }

    // связь с переводами
    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    // получаем название секции для конкретного языка
    public function getSection(string $language): ?string
    {
        return $this->translations()
            ->where('language', $language)
            ->where('field', 'section')
            ->value('text');
    }

    // связь с вопросами
    public function items(): HasMany
    {
        return $this->hasMany(FaqItem::class, 'section_id');
    }

}
