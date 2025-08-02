<?php

namespace App\Http\Controllers\ForceCoin;

use App\Http\Controllers\Controller;
use App\Models\ForceCoinFAQ;
use App\Models\ForceCoinRoadmap;
use App\Models\ForcecoinSmartContracts;
use App\Models\Translation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoadmapController extends Controller
{
    public function index()
    {
        $roadmaps = ForceCoinRoadmap::query()
            ->get();

        return view('forcecoin.roadmap.index', compact('roadmaps'));
    }

    public function update($roadmap, Request $request): RedirectResponse
    {
        $roadmap = ForceCoinRoadmap::find($roadmap);
        $roadmap->update($request->all());

        return redirect()->back()->with('success', 'Static data update successfully!');
    }

    public function show($id)
    {
        $translations = Translation::where('translatable_type', 'forcecoin_roadmap')->where('translatable_id', $id)->get();
        $roadmap = ForceCoinRoadmap::find($id);

        return view('forcecoin.roadmap.show', compact('translations', 'roadmap'));
    }

    public function showLanguage($id)
    {
        $language = Translation::query()
            ->where('id', $id)
            ->first();

        return response()->json($language);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateLanguage(Request $request, string $id)
    {
        $translation = Translation::query()
            ->findOrFail($id);
        $translation->update($request->all());

        if ($translation->language == 'en') {
            $roadmap = ForceCoinRoadmap::find($translation->translatable_id);
            $roadmap->update([
                $translation->field => $translation->text
            ]);
        }

        return redirect()->back()->with('success', 'Language block update successfully!');
    }

    public function storeLanguage(Request $request): RedirectResponse
    {
        Translation::create([
            'translatable_type' => 'forcecoin_roadmap',
            'translatable_id' => $request->get('translatable_id'),
            'language' => $request->get('language'),
            'text' => $request->get('text'),
            'field' => $request->get('field'),
        ]);

        return redirect()->back()->with('success', 'Language block create successfully!');
    }

    public function destroyLanguage($id): RedirectResponse
    {
        $translation = Translation::query()
            ->findOrFail($id);

        if (empty($translation)) {
            abort(404);
        }

        $translation->delete();

        return redirect()->back()->with('success', 'Language block delete successfully!');
    }
}
