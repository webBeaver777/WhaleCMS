<?php

namespace App\Models;

use App\DTO\Filters\Ticket\IndexDTOInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * @method static select(string $string)
 * @method static whereBetween(string $string, array $dates)
 * @method static leftJoin(string $string, string $string1, string $string2, string $string3)
 */
class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'incident_date',
        'custom_topic',
        'admin_id',
        'user_id',
        'status_id',
        'email',
        'unread_count',
        'disable_auto_close',
        'closed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function folderTickets()
    {
        return $this->hasMany(FolderTicket::class);
    }

    public function ticketFoldersThrough()
    {
        return $this->belongsToMany(Folder::class, FolderTicket::class);
    }

    public function getUnreadCountAttribute()
    {
        return $this->messages()->where('admin_read', false)->count();
    }

    public static function totalUnreadCount()
    {
        return self::join('messages', 'tickets.id', '=', 'messages.ticket_id')
            ->where('messages.admin_read', false)
            ->count();
    }

    public static function defaultSortTicket()
    {
        return static::select(['tickets.*'])
            ->selectSub(function ($query) {
                $query->select('created_at')
                    ->from('messages')
                    ->whereColumn('ticket_id', 'tickets.id')
                    ->where('admin_read', false)
                    ->orderByDesc('created_at')
                    ->limit(1);
            }, 'last_message_created_at')
            ->orderByDesc('last_message_created_at')
            ->orderByDesc('tickets.id');
    }

    public static function sortedTickets(IndexDTOInterface $dto)
    {
        $column = $dto->getSortColumn();
        $direction = $dto->getSortBy();

        if ($column === 'custom_topic') {
            return static::select('tickets.*')
                ->leftJoin('topics', 'topics.id', '=', 'tickets.topic_id')
                ->selectRaw('COALESCE(topics.title_en, tickets.custom_topic) as custom_topic')
                ->orderBy('custom_topic', $direction);
        } elseif ($column === 'user_name') {
            return static::select('tickets.*')
                ->leftJoin('users', 'users.id', '=', 'tickets.user_id')
                ->orderBy('users.name', $direction);
        } elseif ($column === 'admin_name') {
            return static::select('tickets.*')
                ->leftJoin('admins', 'admins.id', '=', 'tickets.admin_id')
                ->orderBy('admins.name', $direction);
        } elseif ($column === 'unread_count') {
            return static::select('tickets.*')
                ->leftJoin(DB::raw('(select ticket_id, count(*) as unread_count from messages where admin_read = false group by ticket_id) as unread_messages'), 'unread_messages.ticket_id', '=', 'tickets.id')
                ->orderBy('unread_messages.unread_count', $direction);
        } elseif ($column === 'id' || $column === 'created_at' || $column === 'status_id') {
            return static::orderBy($column, $direction);
        }

        return static::defaultSortTicket();
    }

    public static function countTicketsforDay($adminId)
    {
        return Message::where('user_id', $adminId)
            ->select(DB::raw('count(*) as total, ticket_id as id, max(created_at) as created_at'))
            ->groupBy('ticket_id')
            //->orderBy('ticket_id', 'desc')
            ->orderBy('created_at', 'desc')->havingBetween('created_at', [
                now()->subDay(),
                now(),
            ])->count();
    }

    public function moderatorTicketLogs(): HasMany
    {
        return $this->hasMany(ModeratorTicketLog::class);
    }

    public function verificaions(): HasMany
    {
        return $this->hasMany(UserVerification::class, 'user_id', 'user_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(TicketNotification::class);
    }

    public function makeNotification($from_admin_id, $to_admin_id): void
    {
        $from_admin = Admin::find($from_admin_id);
        $to_admin = Admin::find($to_admin_id);

        $this->createNotification($from_admin, $to_admin, 'to');
        $this->createNotification($to_admin, $from_admin, 'from');
    }

    private function createNotification($first_admin, $second_admin, $direction): void
    {
        $ticketNotification = new TicketNotification;
        $ticketNotification->ticket()->associate($this);
        $ticketNotification->admin()->associate($first_admin);
        $ticketNotification->direction = $direction;
        $ticketNotification->with_admin()->associate($second_admin);
        $ticketNotification->save();
    }

    public function makeNotificationRead($admin_id): void
    {
        $this->notifications()->whereAdminId($admin_id)->update([
            'readed_at' => now(),
        ]);
    }

    public function inner_balance_history(): HasMany
    {
        return $this->hasMany(UserInnerBalance::class, 'user_id', 'user_id');
    }

    public function getInnerBalanceAttribute()
    {
        return $this->inner_balance_history()
            ->orderBy('id', 'DESC')
            ->first();
    }
}
