<?php

namespace App\Http\Requests\About;

use Illuminate\Foundation\Http\FormRequest;

class StoreLanguageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'translatable_type' => 'required',
            'translatable_id' => 'required',
            'field' => 'required|string',
            'language' => 'required|string',
            'text' => 'required|string',
        ];
    }
}
