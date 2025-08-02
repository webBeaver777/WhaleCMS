<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    public $timestamps = false;

    public $fillable = [
        'verification',
    ];

    protected $casts = [
        'verification' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
