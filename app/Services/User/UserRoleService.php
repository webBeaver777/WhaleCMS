<?php

declare(strict_types=1);

namespace App\Services\User;

use App\DTO\ACL\StoreDTO;
use App\DTO\User\Role\StoreDTOInterface;
use App\Enum\ACL\ACLMap;
use App\Models\UserRole;
use App\Repositories\UserRoleRepository;
use App\Services\ACL\ACLService;
use Exception;

class UserRoleService
{
    public function __construct(
        private readonly UserRoleRepository $userRoleRepository,
        private readonly ACLService $ACLService,
    ) {
    }

    public function getRepository(): UserRoleRepository
    {
        return $this->userRoleRepository;
    }
    public function store(StoreDTOInterface $storeDTO): UserRole
    {
        return UserRole::store($storeDTO);
    }

    public function update(UserRole $userRole, StoreDTOInterface $storeDTO): UserRole
    {
        if ($userRole->name == UserRole::ROLE_SUPER_ADMIN) {
            throw new Exception('Super admin role is not be edited');
        }

        return $userRole->updateDetails($storeDTO);
    }
    public function refreshSuperAdminACL()
    {
        $role = $this->userRoleRepository->findByName(UserRole::ROLE_SUPER_ADMIN);
        foreach (ACLMap::ACL_MAP as $group => $names) {
            foreach ($names as $name => $types) {
                foreach ($types as $type => $actions) {
                    foreach ($actions as $action => $value) {
                        $aclDto = new StoreDTO(
                            $role,
                            $group,
                            $name,
                            $type,
                            $action,
                            true
                        );
                        $this->ACLService->update($aclDto);
                    }
                }
            }
        }
    }
}
