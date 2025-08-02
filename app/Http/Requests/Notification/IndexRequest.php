<?php

namespace App\Http\Requests\Notification;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->notifications()->isAllowNotificationsView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
