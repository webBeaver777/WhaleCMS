<?php

namespace App\Http\Controllers;

use App\Http\Requests\Footer\StoreLanguageRequest;
use App\Http\Requests\Footer\StoreRequest;
use App\Http\Requests\Footer\UpdateRequest;
use App\Models\Footer;
use App\Services\FooterService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class FooterController extends Controller
{
    private FooterService $service;

    public function __construct(FooterService $service)
    {
        $this->service = $service;
    }

    public function index(): View
    {
        $footer = $this->service->index();

        return view('content.footer.index', compact('footer'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $this->service->store($request);

        return redirect()->back()->with('success', 'Footer block create successfully!');
    }

    public function update($id, UpdateRequest $request): JsonResponse
    {
        $footer = $this->service->update($id, $request);

        return response()->json($footer);
    }

    public function destroy(Footer $footer): RedirectResponse
    {
        $this->service->destroy($footer);

        return redirect()->back()->with('success', 'Footer block delete successfully!');
    }

    public function showLanguages($id): View
    {
        $footer = $this->service->showLanguages($id);

        return view('content.footer.translations.show', compact('footer'));
    }

    public function showLanguage($id): JsonResponse
    {
        $language = $this->service->showLanguage($id);

        return response()->json($language);
    }

    public function storeLanguage(StoreLanguageRequest $request): RedirectResponse
    {
        $this->service->storeLanguage($request);

        return redirect()->back()->with('success', 'Language update store successfully!');
    }

    public function destroyLanguage($id): RedirectResponse
    {
        $this->service->destroyLanguage($id);

        return redirect()->back()->with('success', 'Language block delete successfully!');
    }
}
