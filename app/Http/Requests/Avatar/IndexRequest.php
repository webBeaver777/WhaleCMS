<?php

declare(strict_types=1);

namespace App\Http\Requests\Avatar;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->avatar()->isAllowAvatarView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [

        ];
    }

    public function getName(): ?string
    {
        return $this->input('name');
    }

}
