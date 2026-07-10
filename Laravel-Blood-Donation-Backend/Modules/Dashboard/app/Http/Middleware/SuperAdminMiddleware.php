<?php

namespace Modules\Dashboard\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->hasRole('super-admin')) {
            return redirect()->route('dashboard.login')->withErrors([
                'message' => 'You do not have permission to access this page. Only super-admins are allowed.',
            ]);
        }

        return $next($request);
    }
}

