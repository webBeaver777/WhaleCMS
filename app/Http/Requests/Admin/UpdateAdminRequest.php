<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\AbstractAdminRequest;
use Illuminate\Validation\Rule;

class UpdateAdminRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('admins')->ignore($this->route('admin'))
            ],
            'account' => [
                'required',
                'string',
                Rule::unique('admins')->ignore($this->route('admin'))
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'role_id' => 'required|exists:user_roles,id'
        ];
    }

    protected function passedValidation()
    {
        // Удаляем пустые поля из запроса
        if (empty($this->password)) {
            $this->request->remove('password');
        }
    }
}
