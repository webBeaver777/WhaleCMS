<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\AbstractAdminRequest;
use App\Models\Admin;
use App\Models\User;
use App\Models\UserRole;
use App\Repositories\UserRoleRepository;
use Illuminate\Validation\Rule;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'account' => [
                'required',
                'max:255',
                'unique:admins,account',
                Rule::exists(User::class, 'account')
            ],
            'name' => [
                'required',
                'min:3'
            ],
            'email' => [
                'required',
                'email',
                Rule::unique((new Admin())->getTable()),
//                Rule::unique(User::class)
            ],
            'role_id' => [
                'required',
                'exists:user_roles,id'
            ],
            'password' => [
                $this->route()->user ? 'required_with:password_confirmation' : 'required',
                'nullable',
                'confirmed',
                'min:6'
            ],
        ];
    }

    public function getUserRole(): ?UserRole
    {
        $userRole = $this->input('role_id');

        if (is_null($userRole)) {
            return null;
        }

        return (new UserRoleRepository())->getById((int)$userRole);
    }

    public function getAccount(): string
    {
        return $this->input('account');
    }

    public function getName(): string
    {
        return $this->input('name');
    }

    public function getEmail(): string
    {
        return $this->input('email');
    }

    public function getUserPassword(): string
    {
        return $this->input('password');
    }
}
