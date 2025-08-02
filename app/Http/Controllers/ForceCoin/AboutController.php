<?php

namespace App\Http\Controllers\ForceCoin;

use App\Http\Controllers\Controller;
use App\Http\Requests\About\StoreLanguageRequest;
use App\Models\ForceCoinAbout;
use App\Models\Translation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about = ForceCoinAbout::paginate(10);
        return view('forcecoin.about.index', compact('about'));
    }

    public function show(ForceCoinAbout $about)
    {
        $translations = Translation::where('translatable_type', 'forcecoin_about')
            ->where('translatable_id', $about->id)
            ->get();
        $about = ForceCoinAbout::find($about->id);
        return view('forcecoin.about.show', compact('translations', 'about'));
    }

    public function store(Request $request)
    {
        $about = new ForceCoinAbout();
        $about->content = $request->content;
        $about->save();

        Translation::create([
            'translatable_type' => 'forcecoin_about',
            'translatable_id' => $about->id,
            'field' => 'content',
            'language' => 'en',
            'text' => $about->content
        ]);

        return redirect()->route('forcecoin.about.index');
    }

    public function destroy($id)
    {
        $about = ForceCoinAbout::find($id);

        if (empty($about)) {
            abort(404);
        }

        Translation::where('translatable_type', 'forcecoin_about')
            ->where('translatable_id', $about->id)
            ->delete();

        $about->delete();

        return redirect()->route('forcecoin.about.index');
    }

    public function showLanguage($id)
    {
        $language = Translation::query()
            ->where('id', $id)
            ->first();

        if (empty($language)) {
            abort(404);
        }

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

        if ($translation->language === 'en') {
            $about = ForceCoinAbout::find($translation->translatable_id);
            $about->content = $translation->text;
            $about->save();
        }
        return redirect()->back()->with('success', 'Language block update successfully!');
    }

    public function storeLanguage(StoreLanguageRequest $request): RedirectResponse
    {
        $request->request->remove('_token');
        $data = $request->all();
        Translation::create($data);
        return redirect()->back()->with('success', 'Language update store successfully!');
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
