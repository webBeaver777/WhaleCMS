<?php

namespace App\Http\Requests\Notification;

use App\Http\Requests\AbstractAdminRequest;

class CreateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->notifications()->isAllowNotificationsEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
