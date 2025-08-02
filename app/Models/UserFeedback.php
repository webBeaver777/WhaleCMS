<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFeedback extends Model
{
    use HasFactory;
    protected $guarded = false;

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id', 'admin_id');
    }
}
