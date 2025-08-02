<?php

declare(strict_types=1);

namespace App\Services\Contest;

use App\DTO\Contest\StoreDTOInterface;
use App\DTO\Contest\TemplateDTO;
use App\DTO\Contest\UpdateDTOInterface;
use App\Models\Contest;
use App\Repositories\ContestRepository;

final class ContestService
{
    public function __construct(
        private readonly ContestRepository $contestRepository,
    ) {
    }

    public function getRepository(): ContestRepository
    {
        return $this->contestRepository;
    }

    public function store(StoreDTOInterface $dto): Contest
    {
        $contest = Contest::store($dto);

        /** @var TemplateDTO $template */
        foreach ($dto->getTemplates() as $template) {
            $contest->title()->create(
                [
                    'language' => $template->getLanguage(),
                    'field' => 'title',
                    'text' => $template->getTitle(),
                ]
            );
            $contest->content()->create(
                [
                    'language' => $template->getLanguage(),
                    'field' => 'content',
                    'text' => $template->getContent(),
                    'img' => $template->getLanguage() === 'en' ? $dto->getImageEn() : $dto->getImageRu()
                ]
            );
            $contest->desc()->create(
                [
                    'language' => $template->getLanguage(),
                    'field' => 'desc',
                    'text' => $template->getDesc(),
                ]
            );
        }

        return $contest;
    }

    public function update(Contest $contest, UpdateDTOInterface $dto): Contest
    {
        $contest->winner = $dto->getWinner();

        $contest->save();

        $contest->updateDetails($dto->getDateOf(), $dto->getDateTo());

        foreach ($dto->getTemplates() as $template) {

            $language = $template->getLanguage();
            $title = $template->getTitle();
            $desc = $template->getDesc();
            $content = $template->getContent();

            // init empty data array
            $createData = [];

            // handle title
            $modelTitle = $contest->translatable()->where([
                'language' => $language,
                'field' => 'title',
            ])->first();

            if (empty($modelTitle)) {
                $createData[] = [
                    'language' => $language,
                    'field' => 'title',
                    'text' => $title,
                ];
            } else {
                $modelTitle->update([
                    'text' => $title,
                ]);
            }

            // handle desc
            $modelDesc = $contest->translatable()->where([
                'language' => $language,
                'field' => 'desc',
            ])->first();

            if (empty($modelDesc)) {
                $createData[] = [
                    'language' => $language,
                    'field' => 'desc',
                    'text' => $desc,
                ];

            } else {
                $modelDesc->update([
                    'text' => $desc,
                ]);
            }

            // handle content
            $modelContent = $contest->translatable()->where([
                'language' => $language,
                'field' => 'content',
            ])->first();

            if (empty($modelContent)) {
                $createData[] = [
                    'language' => $language,
                    'field' => 'content',
                    'text' => $content,
                    'img' => $language === 'en' ? $dto->getImageEn() : $dto->getImageRu(),
                ];
            } else {
                $modelContent->update([
                    'text' => $content,
                    'img' => $language === 'en' ? $dto->getImageEn() : $dto->getImageRu(),
                ]);
            }

            if ($createData) {
                $contest->translatable()->createMany($createData);
            }
        }

        //        foreach ($dto->getTemplates() as $template) {
        //
        //            if ($translations->isEmpty()) {
        //
        //                $contest->translatable()->createMany([
        //                    [
        //                        'language' => $template->getLanguage(),
        //                        'field' => 'title',
        //                        'text' => $template->getTitle(),
        //                    ],
        //                    [
        //                        'language' => $template->getLanguage(),
        //                        'field' => 'desc',
        //                        'text' => $template->getDesc(),
        //                    ],
        //                    [
        //                        'language' => $template->getLanguage(),
        //                        'field' => 'content',
        //                        'text' => $template->getContent(),
        //                        'img' => $template->getLanguage() === 'en' ? $dto->getImageEn() : $dto->getImageRu(),
        //                    ],
        //                ]);
        //
        //                // Add other fields
        //            } else {
        //                foreach ($translations as $translation) {
        //                    if ($translation->language === $template->getLanguage()) {
        //
        //                        $contest->updateDetails($dto->getDateOf(), $dto->getDateTo());
        //
        //                        if ($translation->field == 'title') {
        //                            $translation->update(
        //                                [
        //                                    'language' => $template->getLanguage(),
        //                                    'field' => 'title',
        //                                    'text' => $template->getTitle(),
        //                                ],
        //                            );
        //                        } elseif ($translation->field == 'desc') {
        //                            $translation->update(
        //                                [
        //                                    'language' => $template->getLanguage(),
        //                                    'field' => 'desc',
        //                                    'text' => $template->getDesc(),
        //                                ],
        //                            );
        //                        } else {
        //                            $translation->update(
        //                                [
        //                                    'language' => $template->getLanguage(),
        //                                    'field' => 'content',
        //                                    'text' => $template->getContent(),
        //                                    'img' => $template->getLanguage() == 'en' ? $dto->getImageEn() : $dto->getImageRu(),
        //                                ],
        //                            );
        //                        }
        //                    }
        //                }
        //            }
        //        }

        return $contest;
    }
}
