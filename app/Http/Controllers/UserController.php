<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\User\CreateRequest;
use App\Http\Requests\User\DeleteRequest;
use App\Http\Requests\User\EditRequest;
use App\Http\Requests\User\IndexRequest;
use App\Http\Requests\User\IndexStatisticRequest;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Requests\User\VerifyRequest;
use App\Models\Admin;
use App\Models\User;
use App\Services\User\UserRoleService;
use App\Traits\SyncUser;
use App\Traits\UploadAvatar;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    use SyncUser, UploadAvatar;

    public function __construct(
	private readonly UserRoleService $userRoleService
    ) {
    }

    public function index(IndexRequest $request, Admin $model): View
    {
        return view('users.index', ['users' => $model->get()]);
    }

    public function create(CreateRequest $request): View
    {
        $roles = $this->userRoleService->getRepository()->getAll();

        return view('users.create', ['roles' => $roles]);
    }

    public function store(StoreRequest $request, Admin $model): RedirectResponse
    {
        $user = User::where('account', $request->account)->first();

        $admin = $model->create([
            'id' => $user->id,
            'account' => $request->account,
            'picture' => $request->photo ? $request->photo->store('profile', 'public') : null,
            'password' => Hash::make($request->get('password')),
            'name' => $request->name,
            'email' => $request->email,
            'email_verified_at' => Carbon::now()->toDateTimeString(),
            'user_role_id' => (int) $request->input('role_id'),
        ]);

        $this->uploadAvatar($request, $admin);

        $this->syncUser($user->id);

        return redirect()->route('user.index')->withStatus(__('User successfully created.'));
    }

    public function edit(EditRequest $request, Admin $user): View
    {
        $roles = $this->userRoleService->getRepository()->getAll();

        return view('users.edit', ['user' => $user, 'roles' => $roles]);
    }

    public function update(UpdateRequest $request, Admin $user): RedirectResponse
    {
        $hasPassword = $request->get('password');

        $user->update(
            $request->merge([
                'password' => Hash::make($request->get('password')),
            ])->except([$hasPassword ? '' : 'password', 'role_id'])
        );

        $this->uploadAvatar($request, $user);

        $user->updateUserRole($request->getUserRole());

        $this->syncUser($user->id);

        return redirect()->route('user.index')->withStatus(__('User successfully updated.'));
    }

    public function destroy(DeleteRequest $request, Admin $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('user.index')->withStatus(__('User successfully deleted.'));
    }

    public function verify(VerifyRequest $request, User $user)
    {
        $user->settings()->updateOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'verification' => [
                    'admin_id' => $request->admin_id,
                    'name' => $request->name,
                    'surname' => $request->surname,
                    'img' => $request->img,
                ],
            ]
        );

        return view('ticket.buttons', [
            'user' => $user,
        ]);
    }

    public function statistic(IndexStatisticRequest $request): View
    {
        $monthUsers = User::query()
            ->whereBetween('created_at', [
                now()->subDays(30),
                now(),
            ]);

        $monthCount = $monthUsers->count();

        $weekUsers = $monthUsers->whereBetween('created_at', [
            now()->subDays(7),
            now(),
        ]);

        $weekCount = $weekUsers->count();

        $dayUsers = $weekUsers->whereBetween('created_at', [
            now()->subDay(),
            now(),
        ]);

        $dayCount = $dayUsers->count();

        return view('users.statistic', [
            'monthCount' => $monthCount,
            'weekCount' => $weekCount,
            'dayCount' => $dayCount,
        ]);
    }
}
