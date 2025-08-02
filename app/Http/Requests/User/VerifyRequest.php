<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\DTO\User\Role\StoreDTOInterface;
use App\Http\Requests\User\Role\StoreRequest;
use App\Models\Admin;
use App\Models\User;
use App\Models\UserRole;
use App\Repositories\UserRoleRepository;
use Illuminate\Validation\Rule;

final class VerifyRequest extends StoreRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return true;//$this->getACL()->admins()->isAllowAdminsEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|min:3',
            'surname' => 'required|min:3',
            'img' => 'required|min:3',
        ];
    }
}
