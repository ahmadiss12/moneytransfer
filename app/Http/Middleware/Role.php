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
     * Checks if the authenticated user's role is 'agent' or 'user'.
     * Admins are not allowed through this middleware.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user role is 'agent' or 'user'
        if ($user->role !== 'agent' && $user->role !== 'user') {
            abort(403, 'Unauthorized access. This route is only accessible by agents and users.');
        }

        return $next($request);
    }
}

