<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BanUser extends Model
{
    use HasFactory;

    protected $table = 'ban_user';

    const WEEK = 'week';
    const DAY = 'day';
    const FOREVER = 'forever';

    public static function store($userId, $type)
    {
        $item = new self();

        $item->user_id = $userId;
        $item->ban_type = $type;
        if($type === self::WEEK) {
            $item->finished_at = Carbon::now()->addDays(7);
        }
        if($type === self::DAY) {
            $item->finished_at = Carbon::now()->addDay();
        }
        if($type === self::FOREVER) {
            $item->finished_at = null;
        }

        $item->save();

        return $item;
    }
}
