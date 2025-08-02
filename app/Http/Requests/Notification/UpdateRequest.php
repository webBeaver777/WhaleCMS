<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use App\DTO\Notification\UpdateDTOInterface;
use App\Http\Requests\AbstractAdminRequest;

class UpdateRequest extends AbstractAdminRequest implements UpdateDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->notifications()->isAllowNotificationsEdit($this->getCurrentUser());
    }
    public function rules(): array
    {
        return [
            'type' => 'required',
            'templates' => 'required|array'
        ];
    }

    public function getTemplates(): array
    {
        $templates = $this->input('templates', []);

        // Фильтруем пустые значения
        return array_filter($templates, function($langData) {
            return !empty($langData['title']['text']) || !empty($langData['content']['text']);
        });
    }
}
