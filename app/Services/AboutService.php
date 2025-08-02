<?php

namespace App\Services;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AboutService
{
    public function index()
    {
        return Translation::query()
            ->select('translatable_id', 'field', 'text', 'language')
            ->where('translatable_type', 'about')
            ->where('language', 'en')
            ->get();
    }

    public function show($block)
    {
        return Translation::query()
            ->where('translatable_type', 'about')
            ->where('translatable_id', substr($block, -1))
            ->get();
    }

    public function storeLanguage($request): void
    {
        $request->request->remove('_token');
        $data = $request->all();

        Translation::query()
            ->updateOrCreate(
                [
                    'translatable_type' => $data['translatable_type'],
                    'translatable_id' => $data['translatable_id'],
                    'field' => $data['field'],
                    'language' => $data['language'],
                ],

                $data
            );
    }

    public function showLanguage($id): Model|Collection|Builder|array|null
    {
        return Translation::query()
            ->findOrFail($id);
    }

    public function updateLanguage($id, $request): Model|Collection|Builder|array|null
    {
        $language = Translation::query()
            ->findOrFail($id);

        $language?->update($request->all());

        return $language;
    }

    public function destroyLanguage($id): void
    {
        $language = Translation::query()
            ->findOrFail($id);

        $language?->delete();
    }
}
