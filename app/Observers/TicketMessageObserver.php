<?php

declare(strict_types=1);

namespace App\Observers;

use Websockets;
use App\Models\Message;

class TicketMessageObserver
{
    /**
     * Handle the Message "created" event.
     */
    public function created(Message $message): void
    {
        Websockets::event('notification-ticket-update')
            ->toUsers([
                $message->ticket->user_id
            ])
            ->setData([
                'id' => $message->ticket->id,
            ])
            ->send( sprintf('Ticket %s updated!', $message->ticket->id) );
    }
}
