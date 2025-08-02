<?php

declare(strict_types=1);

namespace App\Http\Requests\Contest;

use App\Http\Requests\AbstractAdminRequest;

final class DeleteRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->contest()->isAllowContestDelete($this->getCurrentUser());
    }

}
