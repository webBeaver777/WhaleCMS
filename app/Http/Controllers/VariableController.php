<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Variable;
use App\Services\Variable\VariableService;
use App\Http\Requests\Variable\EditRequest;
use App\Http\Requests\Variable\IndexRequest;
use App\Http\Requests\Variable\CreateRequest;
use App\Http\Requests\Variable\DeleteRequest;
use App\Http\Requests\Variable\VariableStoreRequest;
use App\Http\Requests\Variable\VariableUpdateRequest;

class VariableController extends Controller
{
    public function __construct(
        private readonly VariableService $variableService,
    ) {
    }
    
    public function index(IndexRequest $request)
    {
        $variables = $this->variableService->getAll();
        return view('variable.index', ['variables' => $variables]);
    }

    public function create(CreateRequest $request)
    {
        return view('variable.create');
    }

    public function store(VariableStoreRequest $request)
    {
        Variable::create([
            'key' => $request->key,
            'value' => $request->value
        ]);

        return redirect()->route('variable.index')->with('success', 'Статистика была успешно добавлена!');
    }

    public function edit(Variable $variable, EditRequest $request)
    {
        return view('variable.edit', compact('variable'));
    }

    public function update(VariableUpdateRequest $request, Variable $variable)
    {
        $variable->value = $request->value;
        $variable->key = $request->key;
        $variable->save();

        return redirect()->route('variable.index')->with('success', 'Статистика была успешно изменина!');
    }

    public function destroy(Variable $variable, DeleteRequest $request)
    {
        $variable->delete();
        return redirect()->back()->with('success', 'Статистика была успешно удалена!');
    }
}
