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

        // Force session regeneration and delete old session to prevent session fixation
        $request->session()->regenerate(true);
        session(['last_activity_time' => time()]);

        
        $user = Auth::user();

        // Allow dashboard access even if profile not completed
        // User will see warning banner in dashboard

        // Redirect based on user role
        if ($user->role === 'user') {
            return redirect()->intended(route('user.dashboard', absolute: false));
        } elseif ($user->role === 'agent') {
            return redirect()->intended(route('agent.dashboard', absolute: false));
        } elseif ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        // Fallback to user dashboard
        return redirect()->intended(route('user.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
