<?php

declare(strict_types=1);

namespace App\Console;

use App\Console\Commands\TicketsAutoClose;
use App\Console\Commands\TicketsClosing;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\GenerateStatisticVariablesCommand;

class Kernel extends ConsoleKernel
{

    protected $commands = [
        GenerateStatisticVariablesCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        //$schedule->command('php artisan queue:work --queue=emails')->dailyAt('8:00');
        //$schedule->command(GenerateStatisticVariablesCommand::class)->hourly();
        $schedule->command(TicketsClosing::class)->dailyAt('8:00');
        $schedule->command(TicketsAutoClose::class)->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        $this->load(base_path('modules/Variable/Console/Commands'));
        require base_path('routes/console.php');
    }
}
