<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Category
 *
 * @mixin Builder
 */
class Category extends Model
{
    use HasFactory;

    const NAME_ARCHIVE = 'Archive';

    protected $fillable = ['name', 'name_ru', 'is_hidden'];

    protected static function newFactory()
    {
        return CategoryFactory::new();
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'category_posts');
    }
}
