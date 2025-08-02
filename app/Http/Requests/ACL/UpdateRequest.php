<?php

declare(strict_types=1);

namespace App\Http\Requests\ACL;

use App\DTO\ACL\StoreDTOInterface;
use App\Enum\ACL\ACLMap;
use App\Http\Requests\AbstractAdminRequest;
use App\Models\UserRole;
use App\Repositories\UserRoleRepository;
use Illuminate\Validation\Rule;

class UpdateRequest extends AbstractAdminRequest implements StoreDTOInterface
{

    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsEdit($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'group' => ['required', Rule::in(ACLMap::ALL_GROUPS)],
            'name' => ['required', Rule::in(ACLMap::ALL_NAMES)],
            'type' => ['required', Rule::in(ACLMap::ALL_TYPES)],
            'action' => ['required', Rule::in(ACLMap::ALL_ACTIONS)],
            'isEnable' => ['required', 'boolean'],
        ];
    }

    public function getUserRole(): ?UserRole
    {
        /** @var UserRole $userRole */
        $userRole = $this->route('userRole');

        if (is_null($userRole)) {
            return null;
        }

        return (new UserRoleRepository())->getById((int)$userRole);
    }

    public function getGroup(): string
    {
        return $this->input('group');
    }

    public function getName(): string
    {
        return $this->input('name');
    }

    public function getType(): string
    {
        return $this->input('type');
    }

    public function getAction(): string
    {
        return $this->input('action');
    }

    public function isEnable(): bool
    {
        return (bool)$this->input('isEnable');
    }
}
