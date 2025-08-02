<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Message;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        $ticket = Ticket::all()->first();

        return [
            'ticket_id' => $ticket->id,
            'user_id'   => 400,
            'message'   => 'This is message',
        ];
    }
}
