<?php

namespace App\Http\Requests\KYC;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->tickets()->isAllowTicketView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
