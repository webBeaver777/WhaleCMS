<?php

namespace App\Http\Controllers;

use App\DTO\SmartContract\StoreDTO;
use App\DTO\SmartContract\UpdateDTO;
use App\Http\Requests\SmartContract\StoreRequest;
use App\Http\Requests\SmartContract\UpdateRequest;
use App\Models\SmartContract;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SmartContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Factory|Application|View|\Illuminate\Contracts\Foundation\Application
    {
        $smartContracts = SmartContract::paginate(10);

        return view('smart-contracts.index', compact('smartContracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $dto = new StoreDTO($request);
        SmartContract::store($dto);

        return redirect()->route('content.smart-contracts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $smartContract = SmartContract::find($id);

        return response()->json($smartContract);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $smartContract = SmartContract::find($id);

        return view('smart-contracts.show', compact('smartContract'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $smartContract = SmartContract::find($id);

        $updateDTO = new UpdateDTO($request);
        $smartContract->title = $updateDTO->getTitle();
        $smartContract->contract_code = $updateDTO->getContractCode();
        $smartContract->label = $updateDTO->getLabel();

        $smartContract->save();

        return redirect()->route('content.smart-contracts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $smartContract = SmartContract::find($id);

        $smartContract->delete();

        return redirect()->route('content.smart-contracts.index');
    }
}
