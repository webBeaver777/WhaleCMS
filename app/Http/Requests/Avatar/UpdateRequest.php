<?php

declare(strict_types=1);

namespace App\Http\Requests\Avatar;

use App\Http\Requests\AbstractAdminRequest;

class UpdateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->avatar()->isAllowAvatarEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'avatar' => 'required|string'
        ];
    }

    public function getAvatar(): string
    {
        return $this->input('avatar');
    }
}
