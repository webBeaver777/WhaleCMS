<?php

namespace Database\Seeders;

use App\Models\Admin;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    // 1xx - admins
    // 4xx - users
    private array $overrideIds = [
        0 => 100,
        2 => 400
    ];

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        User::factory()
            ->count(8)
            ->sequence(fn($sequence) => [
                'id' => $this->overrideIds[$sequence->index] ?? null,
                'name' => sprintf('user%s', $sequence->index + 1)
            ])
            ->create();

        // insert admins
        Admin::insert([
            $this->user(100),
            $this->user(101),
        ]);
    }

    private function user($user_id)
    {
        $user = User::find($user_id);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'account' => $user->account,
            'email' => $user->email,
            'password' => bcrypt('password'),
            'remember_token' => Str::random('32'),
            'user_role_id' => UserRole::first()->id
        ];
    }
}
