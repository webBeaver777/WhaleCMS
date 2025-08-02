<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ReportPeople;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

final class ReportPeopleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        ReportPeople::factory()
            ->count(5)
            ->create();
    }
}
