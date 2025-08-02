<?php

namespace App\DTO\Filters\VideoTestimonial;

interface IndexDTOInterface
{
    public function getSortColumn(): ?string;
    public function getSortBy(): ?string;
}
