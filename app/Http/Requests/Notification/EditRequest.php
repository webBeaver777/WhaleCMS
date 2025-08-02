<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use App\Http\Requests\AbstractAdminRequest;
class EditRequest extends AbstractAdminRequest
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
