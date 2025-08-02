<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\User\UserRoleService;
use Illuminate\Console\Command;

final class RefreshSuperAdminACLCommand extends Command
{
    protected $signature = 'command:setAllRights';

    protected $description = 'Refresh ACL';

    public function __construct(
        private readonly UserRoleService $userRoleService,
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $this->userRoleService->refreshSuperAdminACL();
    }
}
