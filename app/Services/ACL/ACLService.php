<?php

declare(strict_types=1);

namespace App\Services\ACL;

use App\DTO\ACL\StoreDTOInterface;
use App\Enum\ACL\ACLMap;
use App\Models\ACL;
use App\Models\Admin;
use App\Models\UserRole;
use App\Repositories\ACLRepository;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ACLService
{
    public function __construct(
        private readonly ACLRepository $ACLRepository,
    ) {
    }

    public function getRepository(): ACLRepository
    {
        return $this->ACLRepository;
    }

    public function update(StoreDTOInterface $dto): ACL
    {
        /** @var Admin|null $user */
        $user = Auth::user();

        if ($user && !$this->canEditACL($dto->getUserRole(), $user)) {
            abort(Response::HTTP_FORBIDDEN, 'This role cannot be edited');
        }

        if (!isset(ACLMap::ACL_MAP[$dto->getGroup()])) {
            throw new Exception('Parameter group not found',);
        }
        if (!isset(ACLMap::ACL_MAP[$dto->getGroup()][$dto->getName()])) {
            throw new Exception('Parameter name not found');
        }
        if (!isset(ACLMap::ACL_MAP[$dto->getGroup()][$dto->getName()][$dto->getType()])) {
            throw new Exception('Parameter typ not found');
        }
        if (
            !isset(ACLMap::ACL_MAP[$dto->getGroup()][$dto->getName()][$dto->getType()][$dto->getAction()])
        ) {
            throw new Exception('Parameter action not found');
        }

        $acl = $this->ACLRepository->getRight($dto);
        //todo WS EVENT

        return $acl ? $acl->updateDetails($dto) : ACL::store($dto);
    }

    private function canEditACL(UserRole $userRole, Admin $currentUser): bool
    {
        if ($userRole->isSuperAdminRole()) {
            return true;
        }

        return $userRole->isSuperAdminRole() === false
            && $userRole->id !== $currentUser->getUserRole()->id;
    }
}
