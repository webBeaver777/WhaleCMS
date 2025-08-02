<?php

declare(strict_types=1);

namespace App\Http\Requests\Setting;

use App\Http\Requests\AbstractAdminRequest;

class EditRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->settings()->isAllowSettingEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'photo' => [
                'sometimes',
                'mimes:png,jpg',
                'max:2048'
            ],
            'password' => [
                $this->route()->user ? 'required_with:password_confirmation' : 'sometimes',
                'nullable',
                'confirmed',
                'min:6'
            ],
        ];
    }
}
