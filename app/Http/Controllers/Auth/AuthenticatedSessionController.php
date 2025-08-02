<?php

namespace App\Http\Controllers\Auth;

use App\Facades\MFApi;
use Cache;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Integrations\Metaforce\Requests\LoginRequest as ApiLoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Saloon\Exceptions\Request\FatalRequestException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * @throws ValidationException|\JsonException
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // experimental MFApi client: save remember_token
//        $response = MFApi::send(new ApiLoginRequest($request->email, $request->password));
//        session()->put('remember_token', $response->object()->data->remember_token);
        //

        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::home());
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
