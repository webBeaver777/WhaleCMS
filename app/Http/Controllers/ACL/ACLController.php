<?php

declare(strict_types=1);

namespace App\Http\Controllers\ACL;

use App\Http\Controllers\Controller;
use App\Http\Requests\ACL\EditRequest;
use App\Http\Requests\ACL\UpdateRequest;
use App\Models\UserRole;
use App\Services\ACL\ACLService;
use Illuminate\View\View;

class ACLController extends Controller
{

    public function __construct(
        private readonly ACLService $ACLService,
    ) {
    }

    public function index()
    {
        $this->ACLService->getRepository()->getAll();
    }

    public function edit(EditRequest $request, UserRole $userRole): View
    {
        $aclMap = $this->ACLService->getRepository()->getACLMap($request->getUserRole());

        return view('acl.edit',[
            'aclMap' => $aclMap,
            'userRole' => $userRole,
        ]);
    }

    public function update(UpdateRequest $request)
    {
        $this->ACLService->update($request);

        return back();
    }
}
