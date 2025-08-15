<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AuthAdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('admin_ci')) {
            return redirect()->route('admin.login')->with('error', 'Debes iniciar sesión');
        }

        return $next($request);
    }
}

