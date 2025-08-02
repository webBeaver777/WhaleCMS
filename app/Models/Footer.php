<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Footer extends Model
{
    use HasFactory;

    protected $guarded = false;

    public $timestamps = false;

    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function (Footer $footer) {
            $footer->translations()->delete();
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'footer');
    }

    public function children(): HasMany
    {
        return $this->hasMany($this::class, 'parent_id', 'id');
    }

    public function icon(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? env('DO_SPACES_URL') .'/'. $value : null,
        );
    }
}
