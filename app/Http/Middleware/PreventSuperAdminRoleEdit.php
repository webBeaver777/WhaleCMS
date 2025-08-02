<?php

namespace App\Http\Middleware;

use Closure;

class PreventSuperAdminRoleEdit
{
    public function handle($request, Closure $next)
    {
        $userRole = $request->route('userRole');
        if ($userRole->name === 'SuperAdmin') {
            return redirect()->back()->with('error', 'Cannot edit SuperAdmin role');
        }
        return $next($request);
    }
}