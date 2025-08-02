<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\User\Role\CreateRequest;
use App\Http\Requests\User\Role\DeleteRequest;
use App\Http\Requests\User\Role\EditRequest;
use App\Http\Requests\User\Role\IndexRequest;
use App\Http\Requests\User\Role\StoreRequest;
use App\Http\Requests\User\Role\UpdateRequest;
use App\Models\UserRole;
use App\Services\User\UserRoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserRoleController extends Controller
{

    public function __construct(
        private readonly UserRoleService $userRoleService,
    ) {
    }

    public function index(IndexRequest $request): View
    {
        $userRoles = $this->userRoleService->getRepository()->getAll();

        return view('roles.index', [
                'userRoles' => $userRoles
            ]);
    }

    public function create(CreateRequest $request): View
    {
        return view('roles.create');
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $this->userRoleService->store($request);

        return redirect(route('user.role.index'))->with('success', 'Role created successfully.');
    }

    public function edit(EditRequest $request, UserRole $userRole): View
    {
        return view('roles.edit', [
            'userRole' => $userRole,
        ]);
    }

    public function update(UpdateRequest $request, UserRole $userRole): RedirectResponse
    {
        $this->userRoleService->update($userRole, $request);

        return back();
    }

    public function destroy(DeleteRequest $request, UserRole $userRole): RedirectResponse
    {
        $userRole->delete();

        return redirect()->back()->with('success', 'Роль было успешно удалено');
    }
}
