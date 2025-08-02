<?php

declare(strict_types=1);

namespace App\Http\Requests\Profile;

use App\Http\Requests\AbstractAdminRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class UpdateRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->profiles()->isAllowProfileEdit($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
        ];
    }
}
