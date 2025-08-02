<?php

namespace Database\Seeders;

use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminsSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'root',
                'account' => '0xfE53b1a1aE303EeD13AB7a9998DAD326Aac1F71f',
                'email' => 'admin@mail.com',
                'email_verified_at' => Carbon::now()->toDateTimeString(),
                'password' => Hash::make('qwerty1234!'),
            ]
        ];

        DB::table('admins')->insert($admins);

        $admin = Admin::find(1);
//        $moderator = Admin::find(2);

        $adminRole = Role::find('1');
//        $moderatorRole = Role::find('2');

        $admin->assignRole($adminRole);
//        $moderator->assignRole($moderatorRole);
    }
}
