<?php

namespace App\Http\Controllers;

use App\Http\Requests\Categories\CreateRequest;
use App\Http\Requests\Categories\DeleteRequest;
use App\Http\Requests\Categories\EditRequest;
use App\Http\Requests\Categories\IndexRequest;
use App\Http\Requests\Categories\StoreRequest;
use App\Http\Requests\Categories\UpdateRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(IndexRequest $request)
    {
        $categories = Category::all();
        return view('category.index', [
                'categories' => $categories,
                'canSee' => $request->getACL()->categories()->isAllowCategoriesView($request->getCurrentUser()),
            ]
        );
    }

    public function create(CreateRequest $request)
    {
        return view('category.create');
    }

    public function store(StoreRequest $request)
    {
        Category::create([
            'name' => $request->name,
            'name_ru' => $request->name_ru ?? "",
            'is_hidden' => $request->is_hidden ?? 0
        ]);

        return redirect()->route('category.index')->with('success', 'Категория была успешно добавлена!');
    }

    public function show(Category $category)
    {
        //
    }

    public function edit(EditRequest $request, Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(UpdateRequest $request, Category $category)
    {
        $category->name_ru = $request->name_ru ?? "";
        $category->name = $request->name;
        $category->is_hidden = $request->is_hidden ?? 0;
        $category->save();

        return redirect()->route('category.index')->with('success', 'Категория была успешно изменина!');
    }

    public function destroy(DeleteRequest $request, Category $category)
    {
        if ($category->posts()->exists()) {
            return redirect()->back()->withErrors('Эта категория содержит контент!');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Категория была успешно удалена!');
    }
}
