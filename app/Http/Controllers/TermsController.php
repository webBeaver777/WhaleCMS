<?php

namespace App\Http\Controllers;

use App\Http\Requests\Terms\StoreRequest;
use App\Http\Requests\Terms\UpdateRequest;
use App\Models\Terms;
use App\Models\Translation;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terms = Terms::first();
        if (!$terms) {
            Terms::create([
                'title' => '',
                'content' => '',
            ]);
            $terms = Terms::first();
        }
        return redirect()->route('content.terms.show', ['term' => $terms]);
    }

    public function storeLanguage(Request $request): RedirectResponse
    {
        $request->request->remove('_token');
        $data = $request->all();

        $terms = Terms::first();
        Translation::query()
            ->updateOrCreate(
                [
                    'translatable_type' => $data['translatable_type'],
                    'translatable_id' => $terms->id,
                    'field' => $data['field'],
                    'language' => $data['language'],
                ],

                $data
            );

        return redirect()->back()->with('success', 'Language block store successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $translations = Translation::query()
            ->where('translatable_type', 'terms')
            ->where('translatable_id', $id)
            ->get();

        return view('terms.show', compact('translations'));
    }

    public function showLanguage($id): Application|Factory|View|\Illuminate\Foundation\Application
    {
        $language = Translation::query()
            ->where('id', $id)
            ->first();

        return view('terms.partial.edit-translations-fields', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateLanguage(UpdateRequest $request, string $id)
    {
        $language = Translation::query()
            ->findOrFail($id);
        $language->update($request->all());

        return redirect()->route('content.terms.index')->with('success', 'Terms updated successfully!');
    }

    public function destroyLanguage($id)
    {
        Translation::query()
            ->findOrFail($id)
            ->delete();

        return redirect()->back()->with('success', 'Terms translation delete successfully!');
    }
}
