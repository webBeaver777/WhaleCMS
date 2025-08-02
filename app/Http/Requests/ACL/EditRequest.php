<?php

declare(strict_types=1);

namespace App\Http\Requests\ACL;

use App\Http\Requests\AbstractAdminRequest;
use App\Models\UserRole;

class EditRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }

    public function getUserRole(): ?UserRole
    {
        $userRole = $this->route('userRole');
        /** @var UserRole $userRole */
        return $userRole;
    }
}
