<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Yahaan hum check kar rahe hain ki user logged in hai aur admin hai ya nahi.
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            
            // Agar login nahi hai, toh seedha login page par bhej do.
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            
            // Agar login hai par admin nahi hai, toh 403 (Unauthorized) error de do.
            return abort(403, 'You do not have administrative privileges.');
        }

        return $next($request);
    }
}