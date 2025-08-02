<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\UserRole;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::with('userRole')
            ->whereNotNull('user_role_id')
            ->paginate(10);
        return view('admin.management.index', compact('admins'));
    }

    public function create()
    {
        $roles = UserRole::all();
        return view('admin.management.create', compact('roles'));
    }

    public function store(StoreAdminRequest $request)
    {
        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'account' => $request->account,
            'password' => Hash::make($request->password),
            'user_role_id' => $request->role_id
        ]);

        return redirect()->route('admin.management.index')
            ->with('success', 'Administrator created successfully');
    }

    public function edit(Admin $admin)
    {
        $roles = UserRole::all();
        return view('admin.management.edit', compact('admin', 'roles'));
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'account' => $request->account,
            'user_role_id' => $request->role_id
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.management.index')
            ->with('success', 'Administrator updated successfully');
    }

    public function destroy(Admin $admin)
    {
        if ($admin->userRole && $admin->userRole->name === 'SuperAdmin') {
            return back()->with('error', 'Cannot delete SuperAdmin');
        }

        $admin->delete();
        return back()->with('success', 'Administrator deleted successfully');
    }
}