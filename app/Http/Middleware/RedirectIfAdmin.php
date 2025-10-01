<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdmin
{
    /**
     * Handle an incoming request.
     *
     * If the authenticated user is an admin, redirect them to the admin dashboard.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in AND they have the 'admin' role.
        if (Auth::check() && Auth::user()->isAdmin()) {
            // If they are an admin, redirect them to the admin dashboard.
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
