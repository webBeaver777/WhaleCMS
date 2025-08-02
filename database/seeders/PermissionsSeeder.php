<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $guard = 'web';

        $permissions = [
            ['name' => 'manage-category', 'guard_name' => $guard],
            ['name' => 'manage-post', 'guard_name' => $guard],
            ['name' => 'manage-ticket', 'guard_name' => $guard],
            ['name' => 'manage-options', 'guard_name' => $guard],
            ['name' => 'manage-users', 'guard_name' => $guard],
        ];

        DB::table('permissions')->insert($permissions);
//        ['name' => 'editor', 'guard_name' => $guard],
//            ['name' => 'manager', 'guard_name' => $guard]
        $permissions = [
            'manage-category' => Permission::find(1),
            'manage-post' => Permission::find(2),
            'manage-ticket' => Permission::find(3),
            'manage-options' => Permission::find(4),
            'manage-users' => Permission::find(5)
        ];

        $adminRole = Role::find('1');
        $editorRole = Role::find('2');
        $managerRole = Role::find('2');

        $adminRole->givePermissionTo($permissions['manage-category']);
        $adminRole->givePermissionTo($permissions['manage-post']);
        $adminRole->givePermissionTo($permissions['manage-ticket']);
        $adminRole->givePermissionTo($permissions['manage-options']);
        $adminRole->givePermissionTo($permissions['manage-users']);

        $editorRole->givePermissionTo($permissions['manage-post']);
        $editorRole->givePermissionTo($permissions['manage-ticket']);

        $managerRole->givePermissionTo($permissions['manage-ticket']);
    }
}
