<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use App\Http\Requests\AbstractAdminRequest;

class StoreRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->notifications()->isAllowNotificationsStore($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'title' => 'required|array',
            'title.*' => 'array',
            'title.*.language' => 'in:ru,en,cn,hi,vi,es,id,fr,ko,ar,ur',
            'title.*.field' => 'required|string',
            // Обязательные поля только для английского языка
            'title.0.text' => 'required|max:255|string', // Английский заголовок
            'title.*.text' => 'nullable|max:255|string', // Остальные языки

            'content' => 'required|array',
            'content.*' => 'array',
            'content.*.language' => 'in:ru,en,cn,hi,vi,es,id,fr,ko,ar,ur',
            'content.*.field' => 'required|string',
            // Обязательные поля только для английского языка
            'content.0.text' => 'required|string', // Английское описание
            'content.*.text' => 'nullable|string', // Остальные языки

            'type' => 'required'
        ];
    }
}
