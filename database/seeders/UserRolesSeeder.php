<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRolesSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $roles = [
            ['name' => 'SuperAdmin', 'is_enable' => 1],
            ['name' => 'test_al', 'is_enable' => 1],
            ['name' => 'Manager', 'is_enable' => 1],
        ];

        DB::table('user_roles')->insert($roles);
    }
}
