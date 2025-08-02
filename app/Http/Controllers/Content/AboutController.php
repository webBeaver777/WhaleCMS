<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\About\StoreLanguageRequest;
use App\Http\Requests\About\UpdateLanguageRequest;
use App\Services\AboutService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutController extends Controller
{
    private array $blocks = [
        'block_1',
        'block_2',
        'block_3',
        'block_4',
        'address_5',
    ];

    private AboutService $service;

    public function __construct(AboutService $service)
    {
        $this->service = $service;
    }

    public function index(): Application|Factory|View
    {
        \Session::forget('redirect_url');

        $translations = $this->service->index();

        return view('content.about.index', [
            'blocks' => $this->blocks,
            'translations' => $translations,
        ]);
    }

    public function show($block): Application|Factory|View
    {
        if (!in_array($block, $this->blocks)) {
            abort(404);
        }

        $translations = $this->service->show($block);

        return view('content.about.show', compact('translations', 'block'));
    }

    public function storeLanguage(StoreLanguageRequest $request): RedirectResponse
    {
        $this->service->storeLanguage($request);

        return redirect()->back()->with('success', 'Language block store successfully!');
    }

    public function showLanguage($id): JsonResponse
    {
        $language = $this->service->showLanguage($id);

        return response()->json($language);
    }

    public function updateLanguage($id, UpdateLanguageRequest $request): RedirectResponse
    {
        $this->service->updateLanguage($id, $request);

        return redirect()->back()->with('success', 'Language block update successfully!');
    }

    public function destroyLanguage($id): RedirectResponse
    {
        $this->service->destroyLanguage($id);

        return redirect()->back()->with('success', 'Language block delete successfully!');
    }
}
