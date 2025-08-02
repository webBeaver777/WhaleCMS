<?php

namespace App\Models;

use App\Models\Notifications\NotificationStatus;
use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property User|null $user
 * @property string $title
 * @property string $content
 * @property string $type
 *
 */
class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
    ];

    protected static function newFactory()
    {
        return NotificationFactory::new();
    }

    public function translatable(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(NotificationStatus::class);
    }

    public function status(): HasOne
    {
        return $this->hasOne(NotificationStatus::class)->withDefault([
            'is_read' => false,
        ]);
    }

    public function title(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'title');
    }

    public function content(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'content');
    }

    public function getTitleByLanguage(string $language): ?Translation
    {
        $translation = $this->title()->where('language', $language)->first();
        /* @var Translation $translation **/
        return $translation;
    }

    public function getContentByLanguage(string $language): ?Translation
    {
        $translation = $this->content()->where('language', $language)->first();
        /* @var Translation $translation **/
        return $translation;
    }
}
