<?php

namespace App\Http\Controllers\ForceCoin;

use App\Http\Controllers\Controller;
use App\Models\ForcecoinSmartContracts;
use Illuminate\Http\Request;

class SmartContractController extends Controller
{
    public function index()
    {
        $smartContracts = ForcecoinSmartContracts::paginate(10);
        return view('forcecoin.smart-contracts.index', compact('smartContracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function show(ForcecoinSmartContracts $smartContract)
    {
        return response()->json($smartContract);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contract' => ['required'],
            'title' => ['required'],
        ]);

        $contract = new ForcecoinSmartContracts();
        $contract->contract = $request->contract;
        $contract->title = $request->title;
        $contract->save();

        return redirect()->route('forcecoin.smart-contracts.index');
    }

    public function update(Request $request, $id)
    {
        $contract = ForcecoinSmartContracts::find($id);
        $contract->contract = $request->contract;
        $contract->title = $request->title;
        $contract->save();

        return redirect()->route('forcecoin.smart-contracts.index');
    }

    public function destroy(ForcecoinSmartContracts $smartContract)
    {
        $smartContract->delete();

        return redirect()->route('forcecoin.smart-contracts.index');
    }
}
