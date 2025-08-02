<?php

namespace App\Services;

use App\Models\Footer;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FooterService
{
    public function index(): Collection
    {
        return Footer::all();
    }

    public function store(Request $request): Model|Builder
    {
        $data = $request->all();

        $menuItem = Footer::query()->create($data);
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $name = Str::random(32) . '.' . $file->getClientOriginalExtension();

            Storage::disk('do')->putFileAs('images', $file, $name, 'public');
            $menuItem->icon = "images/$name";
            $menuItem->save();
        }

        if ($data['type'] && isset($data['parent_id'])) {
            $languageEn = [
                'id' => null,
                'translatable_type' => 'footer',
                'translatable_id' => $menuItem->id,
                'field' => 'title',
                'language' => 'en',
                'text' => $data['name'],
                'link' => $data['link'],
            ];
            $this->storeLanguage($languageEn);
        }

        return $menuItem;
    }

    public function update($id, $request): Model
    {
        $footer = Footer::query()->find($id);

        if (empty($footer)) {
            abort(404);
        }

        $footer->update($request->all());

        return $footer;
    }

    public function destroy(Footer $footer): void
    {
        $footer->delete();
    }

    public function showLanguages($id): Model|Collection|Builder|array|null
    {
        return Footer::query()->findOrFail($id);
    }

    public function showLanguage($id): Model|Collection|Builder|array|null
    {
        return Translation::query()->findOrFail($id);
    }

    public function storeLanguage($request): void
    {
        if (!$request->has('id')) {
            $request->request->remove('_token');
            $data = $request->all();
            $data['id'] = null;
        } else {
            $request->request->remove('_token');
            $request->request->remove('_method');
            $data = $request->all();
        }
        Translation::query()
            ->updateOrCreate(
                [
                    'id' => $data['id'],
                ],

                $data
            );
    }

    public function destroyLanguage($id): void
    {
        Translation::query()
            ->findOrFail($id)
            ->delete();
    }
}
