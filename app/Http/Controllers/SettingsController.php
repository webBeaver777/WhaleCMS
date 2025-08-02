<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Setting\EditRequest;
use App\Traits\SyncUser;
use App\Traits\UploadAvatar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    use UploadAvatar, SyncUser;

    public function edit(EditRequest $request)
    {
        $user = Auth::user();

        return view('settings.edit', ['user' => $user]);
    }

    public function update(EditRequest $request)
    {
        $user = Auth::user();

        $this->uploadAvatar($request, $user);

        if ($request->get('password')) {
            $user->password = Hash::make($request->get('password'));
        }

        $user->save();

        $this->syncUser($user->id);

        return redirect()->route('settings.edit')->withStatus(__('User successfully updated.'));
    }
}
