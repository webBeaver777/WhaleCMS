<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TicketSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $tickets = [
            [
                'admin_id'      => null,
                'user_id'       => 400,
                'custom_topic'  => 'This is topic',
                'status_id'     => 1,
                'created_at'    => now()->format('Y-m-d H:i:s'),
            ],
            [
                'admin_id'      => 100,
                'user_id'       => 400,
                'custom_topic'  => 'This is topic',
                'status_id'     => 1,
                'created_at'    => now()->format('Y-m-d H:i:s'),
            ],
            [
                'admin_id'      => 100,
                'user_id'       => 400,
                'custom_topic'  => 'This is topic',
                'status_id'     => 1,
                'created_at'    => now()->format('Y-m-d H:i:s'),
            ],
            [
                'admin_id'      => 100,
                'user_id'       => 400,
                'custom_topic'  => 'This is topic',
                'status_id'     => 3,
                'created_at'    => now()->format('Y-m-d H:i:s'),
            ],
        ];

        DB::table('tickets')->insert($tickets);
    }
}
