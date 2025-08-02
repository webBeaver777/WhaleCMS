<?php

namespace Database\Seeders;

use App\Models\Footer;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Footer::query()
            ->insert([
                [
                    'name' => 'Youtube',
                    'type' => 'social',
                ],
                [
                    'name' => 'Discord',
                    'type' => 'social',
                ],
                [
                    'name' => 'Twitter',
                    'type' => 'social',
                ],
                [
                    'name' => 'Telegram',
                    'type' => 'social',
                ],
                [
                    'name' => 'Instagram',
                    'type' => 'social',
                ],
                [
                    'name' => 'All Rights reserved',
                    'type' => 'all-right',
                ],
                [
                    'name' => 'Terms of Service',
                    'type' => 'service-info',
                ],
                [
                    'name' => 'Support',
                    'type' => 'service-info',
                ],
                [
                    'name' => 'Web3 info smart contracts',
                    'type' => 'service-info',
                ],
                [
                    'name' => 'All Services',
                    'type' => 'menu',
                ],
                [
                    'name' => 'Account',
                    'type' => 'menu',
                ],
                [
                    'name' => 'Community',
                    'type' => 'menu',
                ],
                [
                    'name' => 'Resources',
                    'type' => 'menu',
                ],
                [
                    'name' => 'General',
                    'type' => 'menu',
                ],
                [
                    'name' => 'Partners',
                    'type' => 'menu',
                ],
            ]);
    }
}
