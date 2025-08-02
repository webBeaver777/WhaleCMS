<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;
    public function definition(): array
    {
        return [
            'account'   => Str::uuid(),
            'email'     => $this->faker->email(),
            'remember_token' => bcrypt('password'),
            'parent'    => Str::uuid(),
        ];
    }
}
