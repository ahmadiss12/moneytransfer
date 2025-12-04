<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     * 
     * Checks if the authenticated user's role matches the required role(s).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user role matches any of the required roles
        if (!in_array($user->role, $roles)) {
            // Instead of showing 403, redirect to appropriate dashboard based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'agent':
                    return redirect()->route('agent.dashboard');
                case 'user':
                    return redirect()->route('user.dashboard');
                default:
                    // If role is not set or invalid, redirect to login
                    Auth::logout();
                    return redirect()->route('login')
                        ->with('error', 'Your account role is not properly configured. Please contact support.');
            }
        }

        return $next($request);
    }
}

