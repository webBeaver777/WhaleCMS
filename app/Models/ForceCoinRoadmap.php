<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForceCoinRoadmap extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_roadmap';

    public $fillable = [
        'id',
        'name',
        'progress',
        'color',
        'quarterly_date',
        'sort_id',
        'point_text',
        'items'
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'forcecoin_roadmap');
    }
}
