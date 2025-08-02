<?php

declare(strict_types=1);

namespace App\Services\Notification;

use App\DTO\Notification\UpdateDTOInterface;
use App\Models\Notification;
use App\Models\Translation;
use App\Repositories\Notification\NotificationRepository;

class NotificationService
{

    public function __construct(
        private readonly NotificationRepository $notificationRepository,
    ) {
    }

    public function getRepository(): NotificationRepository
    {
        return $this->notificationRepository;
    }

    public function update(Notification $notification, UpdateDTOInterface $dto): Notification
    {
        $templates = $dto->getTemplates();

        foreach ($templates as $language => $template) {
            if (!empty($template['title']['text'])) {
                $titleTranslation = $notification->getTitleByLanguage($language);
                if ($titleTranslation) {
                    $titleTranslation->update([
                        'text' => $template['title']['text']
                    ]);
                } else {
                    $notification->title()->create([
                        'language' => $language,
                        'field' => Translation::TYPE_FIELD_TITLE,
                        'text' => $template['title']['text']
                    ]);
                }
            }

            if (!empty($template['content']['text'])) {
                $contentTranslation = $notification->getContentByLanguage($language);
                if ($contentTranslation) {
                    $contentTranslation->update([
                        'text' => $template['content']['text']
                    ]);
                } else {
                    $notification->content()->create([
                        'language' => $language,
                        'field' => Translation::TYPE_FIELD_CONTENT,
                        'text' => $template['content']['text']
                    ]);
                }
            }
        }

        $notification->type = $dto->input('type');
        $notification->save();

        return $notification;
    }
}
