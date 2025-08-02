<?php

declare(strict_types=1);

namespace App\Http\Requests\TicketCloseMessage;

use App\Http\Requests\AbstractAdminRequest;

class UpdateTicketCloseMessageRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->options()->isAllowOptionEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
       return [
           'message' => 'string',
           'language' => 'string',
       ];
    }

    public function getLanguage(): string
    {
        return $this->input('language');
    }

    public function getMessage(): string
    {
        return $this->input('message');
    }
}
