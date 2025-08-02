<?php

namespace App\Http\Controllers\FAQ;

use App\Enum\Locale;
use App\Http\Controllers\Controller;
use App\Http\Requests\FAQ\CreateFaqItemRequest;
use App\Http\Requests\FAQ\UpdateFaqItemOrderRequest;
use App\Http\Requests\FAQ\UpdateFaqTranslationRequest;
use App\Models\FaqItem;
use App\Models\FaqSection;
use App\Services\FAQ\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\View\View;

class FaqItemController extends Controller
{
    protected FaqService $faqService;

    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
    }

    /**
     * Display a listing of the items in section.
     */
    public function index(FaqSection $section): View
    {
        $items = $section->items()
            ->orderBy('sort_order')
            ->get();

        return view('faq.items.index', compact('section', 'items'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(FaqSection $section): View
    {
        return view('faq.items.create', compact('section'));
    }

    /**
     * Store a newly created item.
     */
    public function store(
        CreateFaqItemRequest $request,
        FaqSection $section
    ): RedirectResponse
    {
        try {
            $this->faqService->create($section->id, $request->validated());

            return redirect()
                ->route('faq.sections.items.index', $section)
                ->with('success', 'FAQ item created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing translations.
     */
    public function translations(FaqItem $item): View
    {
        $translations = $item->translations()
            ->get()
            ->groupBy('language');

        return view('faq.items.translations', [
            'faqItem' => $item,
            'translations' => $translations,
            'locales' => Locale::values()
        ]);
    }

    /**
     * Update the translations for the item.
     */
    public function updateTranslations(
        UpdateFaqTranslationRequest $request,
        FaqItem $item
    ): RedirectResponse
    {
        try {
            $data = $request->validated();

            if (!in_array($data['language'], Locale::values())) {
                throw new \InvalidArgumentException('Invalid language code');
            }

            $this->faqService->updateTranslations(
                $item,
                $data['language'],
                [
                    'question' => $data['question'],
                    'answer' => $data['answer']
                ]
            );
            return back()->with('success', 'Translations updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the item.
     */
    public function destroy(FaqItem $item): RedirectResponse
    {
        try {
            $sectionId = $item->section_id;
            $this->faqService->delete($item);

            return redirect()
                ->route('faq.sections.items.index', $sectionId)
                ->with('success', 'FAQ item deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the order of FAQ items.
     *
     * @param UpdateFaqItemOrderRequest $request
     * @return JsonResponse
     */
    public function updateOrder(UpdateFaqItemOrderRequest $request): JsonResponse
    {
        try {
            $this->faqService->updateOrder($request->validated('items'));

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
