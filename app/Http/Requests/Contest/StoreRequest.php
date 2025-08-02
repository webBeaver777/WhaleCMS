<?php

declare(strict_types=1);

namespace App\Http\Requests\Contest;

use App\DTO\Contest\StoreDTOInterface;
use App\DTO\Contest\TemplateDTO;
use App\Http\Requests\AbstractAdminRequest;

class StoreRequest extends AbstractAdminRequest implements StoreDTOInterface
{
    public function authorize(): bool
    {
        return $this->getACL()->contest()->isAllowContestStore($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'dateOf' => 'required|date',
            'templates' => 'array',
            'templates.*' => 'array',
            'templates.*.field' => 'array',
            'templates.*.title.text' => 'required|max:255|string',
            'templates.*.content.text' => 'required|max:255|string',
            'templates.*.desc.text' => 'required|max:2048|string',
        ];
    }

    public function getTemplates(): array
    {
        $templates = [];

        foreach ($this->input('templates') as $language => $template) {
            $templates[] = new TemplateDTO(
                language: $language,
                title: $template['title']['text'],
                content: $template['content']['text'],
                desc: $template['desc']['text'],
            );
        }

        return $templates;
    }

    public function getDateOf(): string
    {
        return $this->input('dateOf');
    }

    public function getDateTo(): string
    {
        return $this->input('dateTo') ?? '';
    }

    public function getDesc(): string
    {
        return $this->input('desc');
    }

    public function getImageEn(): string
    {
        $img = $this->input('img_en');

        if(!is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return '';
    }

    public function getImageRu(): string
    {
        $img = $this->input('img_ru');

        if(!is_null($img)) {
            return str_replace('do/', '', $img);
        }

        return '';
    }

    public function getWinner(): ?array
    {
        $winner = null;

        if (is_array($this->input('winners'))) {
            foreach ($this->input('winners') as $item) {
                if (isset($item['acc'], $item['id'])) {
                    $winner[] = [
                        'acc' => $item['acc'],
                        'id' => $item['id'],
                    ];
                }
            }
        }

        return $winner;
    }
}
