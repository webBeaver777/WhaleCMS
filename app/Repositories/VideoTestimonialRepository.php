<?php

namespace App\Repositories;

use App\Models\VideoTestimonial;
use Exception;
use Illuminate\Database\Eloquent\Builder;

class VideoTestimonialRepository
{
    public function getQuery(): Builder
    {
        return VideoTestimonial::query();
    }

    /**
     * @param int $id
     * @return VideoTestimonial|null
     */
    public function findById(int $id): VideoTestimonial|null
    {
        return VideoTestimonial::where('id', $id)->first();
    }

    /**
     * @param int $id
     * @return string
     */
    public function delete(int $id): string
    {
        $videoTestimonial = $this->findById($id);
        if ($videoTestimonial === null) {
            return 'The video testimonial does not exist';
        }
        $videoTestimonial->delete();
        return 'The video testimonial has been deleted';
    }
}
