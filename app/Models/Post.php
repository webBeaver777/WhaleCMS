<?php

declare(strict_types=1);

namespace App\Models;

use App\DTO\Post\StoreDTOInterface;
use App\DTO\Post\UpdateDTOInterface;
use Carbon\Carbon;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property int $category_id
 * @property bool $is_archive
 * @property string $type
 * @property string $name
 * @property string $img
 * @property string $body
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $name_ru
 * @property string $body_ru
 * @property string $img_ru
 * @property int $views
 * @property Carbon $date_event
 * @property string $title
 * @property string $description
 * @property string $keywords
 */
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'body',
        'name_ru',
        'body_ru',
        'img',
        'img_ru',
        'category_id',
        'date_event',
        'is_archive',
        'publication_at',
        'type',
        'title',
        'description',
        'keywords',
    ];

    const NEWS_TYPE = 'news';
    const EVENTS_TYPE = 'events';

    protected static function newFactory()
    {
        return PostFactory::new();
    }

    protected $withCount = ['comments', 'answers'];

    public static function store(StoreDTOInterface $dto): self
    {
        $instance = new self();
        $instance->name = $dto->getName();
        $instance->name_ru = $dto->getNameRu();
        $instance->body = $dto->getBody();
        $instance->body_ru = $dto->getBodyRu();
        $instance->img = $dto->getImg() ?? '';
        $instance->img_ru = $dto->getImgRu() ?? '';
        $instance->date_event = $dto->getDateEvent();
        $instance->is_favorite = $dto->getFavorite();
        $instance->views = $dto->getViews();
        $instance->is_archive = $dto->getIsArchive();
        $instance->type = $dto->getType();
        $instance->publication_at = $dto->getPublication();
        $instance->title = $dto->getTitle();
        $instance->description = $dto->getDescription();
        $instance->keywords = $dto->getKeywords();

        $instance->save();
        $instance->categories()->attach($dto->getCategory());

        return $instance;
    }

    public function updateDetails(Post $post, UpdateDToInterface $dto): Post
    {
        $post->name = $dto->getName();
        $post->name_ru = $dto->getNameRu();
        $post->body = $dto->getBody();
        $post->body_ru = $dto->getBodyRu();
        $post->img = $dto->getImg();
        $post->img_ru = $dto->getImgRu();
        $post->date_event = $dto->getDateEvent();
        $post->is_favorite = $dto->getFavorite();
        $post->is_archive = $dto->is_archive;
        $post->type = $dto->getType();
        $post->views = (int) $post->views + (int) $dto->getViews();
        $post->created_at = $dto->getDate();
        $post->categories()->detach();
        $post->categories()->attach($dto->getCategory());
        $post->publication_at = $dto->getPublication();
        $post->title = $dto->getTitle();
        $post->description = $dto->getDescription();
        $post->keywords = $dto->getKeywords();
        $post->save();

        return $post;
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_posts');
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function answers()
    {
        return $this->hasMany(PostAnswerComment::class);
    }

    public function img(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value && !str_starts_with($value, 'http')
                ? env('DO_SPACES_URL') . '/' . $value
                : $value,
        );
    }

    public function imgRu(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value && !str_starts_with($value, 'http')
                ? env('DO_SPACES_URL') . '/' . $value
                : $value,
        );
    }

}
