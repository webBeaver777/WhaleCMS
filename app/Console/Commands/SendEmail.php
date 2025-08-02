<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Mail\TicketClose;
use Illuminate\Console\Command;

class SendEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send {to}';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $to = $this->argument('to');
        $locale = $this->argument('locale');

        // The TicketClose class is temporary and can be changed.
        \App\Jobs\SendEmail::dispatch($to, new TicketClose());
    }
}
