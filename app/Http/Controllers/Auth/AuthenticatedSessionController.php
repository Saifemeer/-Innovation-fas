<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = Auth::user();

    // 🔄 Role-based redirect
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
    }

    return redirect()->intended(route('user.home'))->with('success', 'Welcome back! You have successfully logged in.');
}


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
{
    $user = Auth::user(); // current logged-in user
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Role-based logout redirect
    if ($user && $user->isAdmin()) {
        return redirect()->route('login')->with('success', 'You have successfully logged out.');
    }

    return redirect()->route('user.home')->with('success', 'You have successfully logged out.');
}


}
