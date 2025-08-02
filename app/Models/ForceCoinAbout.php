<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForceCoinAbout extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_about';

    protected $fillable = [
        'content',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'forcecoin_about');
    }
}
