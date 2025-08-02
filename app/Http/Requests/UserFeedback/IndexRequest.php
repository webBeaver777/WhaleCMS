<?php

declare(strict_types=1);

namespace App\Http\Requests\UserFeedback;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required',
        ];
    }
}
