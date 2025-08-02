<?php

declare(strict_types=1);

namespace App\Http\Controllers\Contest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contest\CreateRequest;
use App\Http\Requests\Contest\DeleteRequest;
use App\Http\Requests\Contest\EditRequest;
use App\Http\Requests\Contest\IndexRequest;
use App\Http\Requests\Contest\StoreRequest;
use App\Http\Requests\Contest\UpdateRequest;
use App\Models\Contest;
use App\Services\Contest\ContestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

final class ContestController extends Controller
{
    public function __construct(
        private readonly ContestService $contestService,
    ) {
    }

    public function index(IndexRequest $request): View
    {
        $contests = $this->contestService->getRepository()->getAll();

        return view('contest.index', compact('contests'));
    }

    public function create(CreateRequest $request): View
    {
        return view('contest.create');
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $this->contestService->store($request);

        return redirect()->route('contest.index')->with('success', 'Конкурс был успешно создан!');
    }

    public function edit(EditRequest $request, Contest $contest): View
    {
        return view('contest.edit', compact('contest'));
    }

    public function update(Contest $contest, UpdateRequest $request): RedirectResponse
    {
        $this->contestService->update($contest, $request);

        return redirect()->route('contest.index')->with('success', 'Конкурс был успешно обновлён!');
    }

    public function destroy(Contest $contest, DeleteRequest $request): RedirectResponse
    {
        $contest->delete();

        return redirect()->back()->with('success', 'Пост удален!');
    }
}
