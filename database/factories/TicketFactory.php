<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'admin_id'      => 100,
            'user_id'       => 400,
            'custom_topic'  => 'This is topic',
            'status_id'     => 1,
        ];
    }
}
