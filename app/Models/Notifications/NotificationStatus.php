<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $notification_id
 * @property int $user_id
 * @property Carbon $read_at
 */
class NotificationStatus extends Model
{
    protected $table = 'notification_statuses';

}
