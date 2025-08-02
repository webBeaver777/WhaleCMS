<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\AbstractAdminRequest;

class StoreAdminRequest extends AbstractAdminRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->getACL()->admins()->isAllowAdminsStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'account' => 'required|string|unique:admins,account',
            'password' => 'required|min:6|confirmed',
            'role_id' => 'required|exists:user_roles,id'
        ];
    }
}
