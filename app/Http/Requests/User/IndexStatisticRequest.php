<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\Http\Requests\AbstractAdminRequest;

class IndexStatisticRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->user_statistic()->isAllowUserStatisticView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [];
    }
}
