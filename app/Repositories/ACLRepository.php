<?php

declare(strict_types=1);

namespace App\Repositories;


use App\DTO\ACL\StoreDTOInterface;
use App\Enum\ACL\ACLMap;
use App\Models\ACL;
use App\Models\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ACLRepository
{

    public function getQuery(): Builder
    {
        return ACL::query();
    }

    public function getAll(): Collection
    {
        return $this->getQuery()->get();
    }

    public function getRight(StoreDTOInterface $storeACLDTO): ?ACL
    {
        /** @var ACL $acl */
        $acl = $this->getQuery()
            ->where('user_role_id', $storeACLDTO->getUserRole()->id)
            ->where('group', $storeACLDTO->getGroup())
            ->where('name', $storeACLDTO->getName())
            ->where('type', $storeACLDTO->getType())
            ->where('action', $storeACLDTO->getAction())
            ->first();

        return $acl;
    }

    public function getUserRoleACL(UserRole $userRole): Collection
    {
        return $this->getQuery()
            ->where('user_role_id', $userRole->id)
            ->get();
    }

    private function getACLFromCollection(
        Collection $collection,
        string $group,
        string $name,
        string $type,
        string $action
    ): ?ACL
    {
        /** @var ACL|null $acl */
        $acl = $collection->where('group', $group)
            ->where('name', $name)
            ->where('type', $type)
            ->where('action', $action)
            ->first();

        return $acl;
    }
    public function getACLMap(UserRole $userRole): array
    {
        $aclList = $this->getUserRoleACL($userRole);

        $data = [];

        foreach (ACLMap::ACL_MAP as $group => $names) {
            foreach ($names as $name => $types) {
                foreach ($types as $type => $actions) {
                    foreach ($actions as $action => $value) {
                        $acl = $this->getACLFromCollection($aclList, $group, $name, $type, $action);

                        $data[$group][$name][$type][$action] = $acl && $acl->is_enable;
                    }
                }
            }
        }

        return $data;
    }
}
