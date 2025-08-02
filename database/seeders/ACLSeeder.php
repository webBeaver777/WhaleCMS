<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class ACLSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $inserts = [
            [
                'user_role_id' => 1,
                'group' => 'admin',
                'name' => 'admin',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'admin',
                'name' => 'admin',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'admin',
                'name' => 'admin',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'admin',
                'name' => 'admin',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'variable',
                'name' => 'variable',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'variable',
                'name' => 'variable',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'variable',
                'name' => 'variable',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'variable',
                'name' => 'variable',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'contest',
                'name' => 'contest',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'contest',
                'name' => 'contest',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'contest',
                'name' => 'contest',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'contest',
                'name' => 'contest',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'category',
                'name' => 'categoryList',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'category',
                'name' => 'categoryList',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'category',
                'name' => 'categoryList',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'category',
                'name' => 'categoryList',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'ticket',
                'name' => 'ticket',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'ticket',
                'name' => 'ticket',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'ticket',
                'name' => 'ticket',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'avatar',
                'name' => 'avatar',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'avatar',
                'name' => 'avatar',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'avatar',
                'name' => 'avatar',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'avatar',
                'name' => 'avatar',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'notification',
                'name' => 'notificationList',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'notification',
                'name' => 'notificationList',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'post',
                'name' => 'post',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'post',
                'name' => 'post',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'option',
                'name' => 'option',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'option',
                'name' => 'option',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'option',
                'name' => 'option',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'option',
                'name' => 'option',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'statistic',
                'name' => 'statistic',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'statistic',
                'name' => 'statistic',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'statistic',
                'name' => 'statistic',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'statistic',
                'name' => 'statistic',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'setting',
                'name' => 'setting',
                'type' => 'crud',
                'action' => 'get',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'setting',
                'name' => 'setting',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            // testimonials
            [
                'user_role_id' => 1,
                'group' => 'testimonial',
                'name' => 'testimonial',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'testimonial',
                'name' => 'testimonial',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'testimonial',
                'name' => 'testimonial',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'testimonial',
                'name' => 'testimonial',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            // report
            [
                'user_role_id' => 1,
                'group' => 'report',
                'name' => 'report',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'report',
                'name' => 'report',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'report',
                'name' => 'report',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'change_wallet',
                'name' => 'change_wallet',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],

            [
                'user_role_id' => 1,
                'group' => 'content',
                'name' => 'content',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'content',
                'name' => 'content',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'content',
                'name' => 'content',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'content',
                'name' => 'content',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'faq',
                'name' => 'faq',
                'type' => 'crud',
                'action' => 'view',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'faq',
                'name' => 'faq',
                'type' => 'crud',
                'action' => 'store',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'faq',
                'name' => 'faq',
                'type' => 'crud',
                'action' => 'edit',
                'is_enable' => 1
            ],
            [
                'user_role_id' => 1,
                'group' => 'faq',
                'name' => 'faq',
                'type' => 'crud',
                'action' => 'delete',
                'is_enable' => 1
            ]

        ];

        DB::table('acl')->insert($inserts);
    }
}
