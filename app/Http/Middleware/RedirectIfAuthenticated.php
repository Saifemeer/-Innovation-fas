<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                
                // 1. Agar user admin hai, toh use admin dashboard par redirect karo.
                if (Auth::user()->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                }
                
                // 2. CRITICAL FIX: Agar normal user hai, toh usko 'user.home' named route par redirect karo.
                return redirect()->route('user.home'); 
            }
        }

        return $next($request);
    }
}