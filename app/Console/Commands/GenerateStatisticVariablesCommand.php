<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Psr\Log\LoggerInterface;
use Illuminate\Console\Command;
use App\Services\Variable\VariableService;

class GenerateStatisticVariablesCommand extends Command
{
    protected $signature = 'generate:statistic_variables';

    protected $description = 'Command generate statistic variables';

    public function __construct(
        private readonly VariableService $variableService,
        private readonly LoggerInterface $logger
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->logger->info('[Variable] Команда выполненяется');
        $this->variableService->update();
        $this->logger->info('[Variable] Команда завершена');
    }
}
