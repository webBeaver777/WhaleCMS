<?php

namespace App\Http\Requests\Notification;

use App\Http\Requests\AbstractAdminRequest;

class DeleteRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->notifications()->isAllowNotificationsDelete($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
