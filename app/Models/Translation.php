<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $translatable_type
 * @property int $translatable_id
 * @property string $field
 * @property string $language
 * @property string $text
 * @property string $img
 * @property string $link
 */
class Translation extends Model
{
    use HasFactory;

    public const TYPE_FIELD_TITLE = 'title';
    public const TYPE_FIELD_CONTENT = 'content';

    public $timestamps = false;

    protected $fillable = [
        'translatable_id',
        'translatable_type',
        'language',
        'text',
        'field',
        'img',
        'link',
    ];

    public function img(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? env('DO_SPACES_URL') . '/' . $value : null,
        );
    }
}
