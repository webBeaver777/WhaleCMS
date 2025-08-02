<?php

namespace App\Models;

use App\DTO\Filters\VideoTestimonial\IndexDTOInterface;
use App\DTO\VideoTestimonial\StoreDTOInterface;
use Database\Factories\VideoTestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $image_desktop
 * @property string $image_mobile
 * @property int $creator_id
 * @property string $person_name
 * @property int $rating
 * @property string $video_link
 * @property boolean $priority
 */
class VideoTestimonial extends Model
{
    use HasFactory;

    protected $table = 'video_testimonials';

    protected $fillable = [
        'title',
        'description',
        'creator_id',
        'person_name',
        'rating',
        'video_link',
        'priority'
    ];

    protected static function newFactory()
    {
        return VideoTestimonialFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public static function store(StoreDTOInterface $storeDTO): VideoTestimonial
    {
        $testimonial = new self();

        return $testimonial->updateDetails($testimonial, $storeDTO);
    }

    public function updateDetails(VideoTestimonial $testimonial, StoreDTOInterface $updateDTO): VideoTestimonial
    {
        $testimonial->title = $updateDTO->getTitle() ?? $testimonial->title;
        $testimonial->description = $updateDTO->getDescription() ?? $testimonial->description;
        $testimonial->person_name = $updateDTO->getPersonName() ?? $testimonial->person_name;
        $testimonial->rating = $updateDTO->getRating() ?? $testimonial->rating;
        $testimonial->video_link = $updateDTO->getVideoLink() ?? $testimonial->video_link;
        $testimonial->priority = $updateDTO->getPriority();
        $testimonial->creator_id = $testimonial->creator_id ?? $updateDTO->getCreatorId();
        $testimonial->image_desktop = $updateDTO->getImageDesktop() ?? $testimonial->image_desktop ?? 'test';
        $testimonial->image_mobile = $updateDTO->getImageMobile() ?? $testimonial->image_mobile ?? 'test';

        $testimonial->save();

        return $testimonial;
    }

    public static function sorted(IndexDTOInterface $dto)
    {
        $column = $dto->getSortColumn();
        $direction = $dto->getSortBy();

        if ($column === 'creator_name') {
            return static::select('video_testimonials.*')
                ->leftJoin('admins', 'admins.id', '=', 'video_testimonials.creator_id')
                ->orderBy('admins.name', $direction);
        } elseif ($column === 'id' || $column === 'created_at' || $column === 'title' || $column === 'person_name' || $column === 'priority') {
            return static::orderBy($column, $direction);
        }

        return static::orderBy('created_at', 'desc');
    }
}
