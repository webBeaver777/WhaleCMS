<?php

namespace App\Http\Controllers\FAQ;

use App\Enum\Locale;
use App\Http\Controllers\Controller;
use App\Http\Requests\FAQ\CreateFaqSectionRequest;
use App\Http\Requests\FAQ\UpdateFaqSectionRequest;
use App\Http\Requests\FAQ\UpdateFaqSectionTranslationRequest;
use App\Http\Requests\FAQ\UpdateFaqTranslationRequest;
use App\Models\FaqSection;
use App\Services\FAQ\FaqSectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqSectionController extends Controller
{
    protected FaqSectionService $faqSectionService;

    public function __construct(FaqSectionService $faqSectionService)
    {
        $this->faqSectionService = $faqSectionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $sections = FaqSection::withCount('items')->get();
        // Теперь в view нужно использовать $section->getSection('en')
        return view('faq.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('faq.sections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateFaqSectionRequest $request): RedirectResponse
    {
        try {
            $this->faqSectionService->create($request->validated());
            return redirect()
                ->route('faq.sections.index')
                ->with('success', 'FAQ section created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FaqSection $section): View
    {
        return view('faq.sections.edit', [
            'faqSection' => $section,
            'locales' => Locale::values()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateFaqSectionTranslationRequest $request,
        FaqSection $section
    ): RedirectResponse {
        try {
            $this->faqSectionService->updateTranslations(
                $section,
                'en',
                $request->validated()
            );
            return redirect()
                ->route('faq.sections.index')
                ->with('success', 'FAQ section updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FaqSection $section): RedirectResponse
    {
        if ($section->items()->count() > 0) {
            return back()
                ->with('error', 'Cannot delete section with questions.');
        }

        $section->delete();

        return redirect()
            ->route('faq.sections.index')
            ->with('success', 'FAQ section deleted successfully.');
    }

    public function translations(FaqSection $section): View
    {
        $translations = $section->translations()
            ->get()
            ->groupBy('language');

        return view('faq.sections.translations', [
            'faqSection' => $section,
            'translations' => $translations,
            'locales' => Locale::values()
        ]);
    }

    public function updateTranslations(
        UpdateFaqSectionTranslationRequest $request,
        FaqSection $section
    ): RedirectResponse {
        try {
            $data = $request->validated();

            $this->faqSectionService->updateTranslations(
                $section,
                $data['language'],
                ['section' => $data['section']]
            );

            return back()->with('success', 'Translations updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
