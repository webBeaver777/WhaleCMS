<?php

namespace App\Http\Controllers\ForceCoin;

use App\Http\Controllers\Controller;
use App\Models\ForceCoinFAQ;
use App\Models\ForcecoinSmartContracts;
use App\Models\Translation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $faq = ForceCoinFAQ::paginate(10);
        return view('forcecoin.faq.index', compact('faq'));
    }

    public function show($id)
    {
        $translations = Translation::where('translatable_type', 'forcecoin_faq')
            ->where('translatable_id', $id)
            ->get();
        $faq = ForceCoinFAQ::find($id);
        return view('forcecoin.faq.show', compact('translations', 'faq'));
    }

    public function store(Request $request)
    {
        $faq = new ForceCoinFAQ();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();

        Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'question',
            'language' => 'en',
            'text' => $faq->question
        ]);

        Translation::create([
            'translatable_type' => 'forcecoin_faq',
            'translatable_id' => $faq->id,
            'field' => 'answer',
            'language' => 'en',
            'text' => $faq->answer
        ]);

        return redirect()->route('forcecoin.faq.index');
    }

    public function destroy($id)
    {
        $faq = ForceCoinFAQ::find($id);
        Translation::where('translatable_type', 'forcecoin_faq')
            ->where('translatable_id', $faq->id)
            ->delete();
        $faq->delete();

        return redirect()->route('forcecoin.faq.index');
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

        if ($translation->language) {
            $faq = ForceCoinFAQ::find($translation->translatable_id);
            if ($translation->field == 'question') {
                $faq->question = $translation->text;
            } else {
                $faq->answer = $translation->text;
            }
            $faq->save();
        }
        return redirect()->back()->with('success', 'Language block update successfully!');
    }

    public function storeLanguage(Request $request): RedirectResponse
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
