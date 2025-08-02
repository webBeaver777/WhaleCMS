<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Roadmap\IndexRequest;
use App\Http\Requests\Roadmap\StoreRequest;
use App\Http\Requests\Roadmap\UpdateRequest;
use App\Models\Roadmap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class RoadmapController extends Controller
{
    public function index(IndexRequest $request): View
    {
        $roadmap = Roadmap::orderBy('sort_id', 'asc')->paginate(10);

        return view('content.roadmap.index', compact('roadmap'));
    }

    public function show($id): JsonResponse
    {
        $data = Roadmap::findOrFail($id);

        return response()->json($data);
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $data = $request->all();
        if (Roadmap::where('sort_id', $data['sort_id'])->exists()) {
            $roadmap = Roadmap::where('sort_id', $data['sort_id'])->first();
            $roadmap->sort_id = Roadmap::count() + 1;
            $roadmap->save();
        }
        Roadmap::create($data);

        return redirect()->route('content.roadmap.index')->with('success', 'Roadmap created successfully!');
    }

    public function update(UpdateRequest $request, $id): RedirectResponse
    {
        $data = $request->all();
        $roadmap = Roadmap::findOrFail($id);
        if (Roadmap::where('sort_id', $data['sort_id'])->exists()) {
            $roadmapOld = Roadmap::where('sort_id', $data['sort_id'])->first();
            $roadmapOld->sort_id = $roadmap->sort_id;
            $roadmapOld->save();
        }
        $roadmap->update($data);

        return redirect()->route('content.roadmap.index')->with('success', 'Roadmap updated successfully!');
    }

    public function destroy(Roadmap $roadmap): RedirectResponse
    {
        $roadmap->delete();

        return redirect()->route('content.roadmap.index')->with('success', 'Roadmap delete successfully!');
    }
}
