<?php

namespace App\Models;

use App\DTO\Contest\StoreDTOInterface;
use Database\Factories\ContestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property Carbon $date_of
 * @property Carbon $date_to
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Contest extends Model
{
    use HasFactory;

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ENDED = 'ended';

    protected $table = 'contests';

    protected static function newFactory()
    {
        return ContestFactory::new();
    }

    public static function store(StoreDToInterface $dto): self
    {
        $instance = new self();
        $instance->date_of = $dto->getDateOf();
        $instance->date_to = !$dto->getDateTo() ? null : $dto->getDateTo();
        $instance->winner = json_encode($dto->getWinner());
        $instance->save();

        return $instance;
    }

    public function updateDetails(string $dateOf, string $dateTo): self
    {
        $this->date_of = $dateOf;
        $this->date_to = $dateTo;

        $this->save();

        return $this;
    }

    public function translatable(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function title(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'title');
    }

    public function content(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'content');
    }

    public function desc(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'desc');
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

    public function getDescByLanguage(string $language): ?Translation
    {
        $translation = $this->desc()->where('language', $language)->first();
        /* @var Translation $translation **/
        return $translation;
    }

    public function getStatus()
    {
        $now = now();

        $start = \Carbon\Carbon::parse($this->date_of);
        $end = \Carbon\Carbon::parse($this->date_to);

        if ($now->lessThan($start)) {
            return self::STATUS_UPCOMING;
        } elseif ($now->greaterThanOrEqualTo($start) && $now->lessThan($end)) {
            return self::STATUS_ONGOING;
        } else {
            return self::STATUS_ENDED;
        }
    }

    public function getWinner()
    {
        return json_decode($this->winner ?? '[]');
    }
    protected static function boot()
    {
        parent::boot();

        static::deleting(function($parent) {
            $parent->translatable()->delete();
        });
    }
}
