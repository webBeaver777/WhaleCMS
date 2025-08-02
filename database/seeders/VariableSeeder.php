<?php

namespace Database\Seeders;

use App\Models\Variable;
use Illuminate\Database\Seeder;


class VariableSeeder extends Seeder
{
    public function run(): void
    {
        Variable::factory()->count(10)->create();
    }
}
