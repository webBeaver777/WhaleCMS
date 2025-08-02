<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $question
 * @property string $answer
 */
class ForceCoinFAQ extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_faq';

    public $fillable = [
        'id',
        'question',
        'answer'
    ];
}
