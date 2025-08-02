<?php

declare(strict_types=1);

namespace App\Services\VideoTestimonial;

use App\DTO\VideoTestimonial\StoreDTOInterface;
use App\DTO\VideoTestimonial\UpdateDTOInterface;
use App\Models\VideoTestimonial;
use App\Repositories\VideoTestimonialRepository;
use Exception;

class VideoTestimonialService
{
    public function __construct(private VideoTestimonialRepository $videoTestimonialRepository)
    {
    }

    public function get() {
        return $this->videoTestimonialRepository->getQuery();
    }

    public function findById(int $id): VideoTestimonial|null
    {
        return $this->videoTestimonialRepository->findById($id);
    }

    /**
     * @param StoreDTOInterface $storeDTO
     * @return VideoTestimonial
     */
    public function store(StoreDTOInterface $storeDTO): VideoTestimonial
    {
        return VideoTestimonial::store($storeDTO);
    }

    /**
     * @param VideoTestimonial $videoTestimonial
     * @param UpdateDTOInterface $updateDTO
     * @return VideoTestimonial
     */
    public function update(VideoTestimonial $videoTestimonial, UpdateDTOInterface $updateDTO): VideoTestimonial
    {
        return $videoTestimonial->updateDetails($videoTestimonial, $updateDTO);
    }

    /**
     * @param int $id
     * @return string
     */
    public function delete(int $id): string
    {
        return $this->videoTestimonialRepository->delete($id);
    }
}
