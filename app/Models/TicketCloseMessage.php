<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $language
 * @property string $message
 */
class TicketCloseMessage extends Model
{
    use HasFactory;

    protected $table = 'ticket_close_message';

    public $timestamps = false;

    public static function store(string $language, string $message): self
    {
        $instance = new self();
        $instance->language = $language;
        $instance->message = $message;

        $instance->save();

        return $instance;
    }

    public function updateDetails(string $language, string $message): self
    {
        $this->language = $language;
        $this->message = $message;

        $this->save();

        return $this;
    }

    public static function getByLanguage(string $language): TicketCloseMessage
    {
        $message = self::query()->where('language', $language)->first();
        /** @var TicketCloseMessage $message */
        return $message;
    }

    public static function getAll(): Collection
    {
        return self::query()->get();
    }
}
