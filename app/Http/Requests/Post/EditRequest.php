<?php

declare(strict_types=1);

namespace App\Http\Requests\Post;

use App\DTO\Post\UpdateDTOInterface;
use App\Http\Requests\AbstractAdminRequest;

class EditRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->posts()->isAllowPostEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }
}
