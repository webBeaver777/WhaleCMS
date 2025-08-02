<?php

namespace App\Models;

use Database\Factories\TextTestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialText extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return TextTestimonialFactory::new();
    }
}
