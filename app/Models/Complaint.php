<?php

namespace App\Models;

use App\DTO\Complaint\UpdateDTOInterface;
use App\DTO\Filters\Complaint\IndexDTOInterface;
use Database\Factories\ComplaintFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $reason_for_complaint
 * @property int $sender_id
 * @property int $defendant_id
 * @property string $status
 */
class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaint';

    protected $fillable = [
        'reason_for_complaint',
        'sender_id',
        'defendant_id',
        'status'
    ];

    const STATUS_NEW = 'new';
    const STATUS_RESOLUTE = 'resolute';
    const STATUS_DECLINED = 'declined';

    protected static function newFactory()
    {
        return ComplaintFactory::new();
    }

    /**
     * @return BelongsTo
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function defendant(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function updateDetails(Complaint $complaint, UpdateDTOInterface $updateDTO): Complaint
    {
        $complaint->status = $updateDTO->getStatus();
        $complaint->save();
        return $complaint;
    }

    public static function sorted(IndexDTOInterface $dto)
    {
        $column = $dto->getSortColumn() ?? 'created_at';
        $direction = $dto->getSortBy() ?? 'desc';

        return static::orderBy($column, $direction);
    }
}
