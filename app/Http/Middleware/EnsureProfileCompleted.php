<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Don't check for guests - let auth middleware handle that
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // Exclude auth-related routes from profile completion check
        $excludedRoutes = [
            'login',
            'register',
            'register.store',
            'verify.whatsapp',
            'verify.whatsapp.store',
            'verify.whatsapp.resend',
            'logout',
            'complete-profile',
            'complete-profile.store',
            'password.request',
            'password.send-code',
            'password.verify',
            'password.verify-code',
            'password.new',
            'password.reset-update',
            'github.login',
            'github.callback',
            'google.login',
            'google.callback',
        ];

        $routeName = $request->route()?->getName();
        
        // Skip check for excluded routes
        if (in_array($routeName, $excludedRoutes) || 
            $request->is('login') || 
            $request->is('register*') || 
            $request->is('verify*') ||
            $request->is('forgot-password*') ||
            $request->is('auth/*')) {
            return $next($request);
        }

        // If profile not completed, allow dashboard but block other actions
        if (!$user->profile_completed) {
            // Allow access to dashboard and profile routes
            $allowedRoutes = [
                'dashboard',
                'user.dashboard',
                'agent.dashboard',
                'admin.dashboard',
                'complete-profile',
                'complete-profile.store',
                'logout',
                'profile.edit',
                'profile.update',
            ];

            $isAllowedRoute = in_array($routeName, $allowedRoutes) || 
                             $request->is('dashboard') || 
                             $request->is('user/dashboard') || 
                             $request->is('agent/dashboard') || 
                             $request->is('admin/dashboard') ||
                             $request->is('complete-profile*') ||
                             $request->is('logout') ||
                             $request->is('profile*');

            if ($isAllowedRoute) {
                return $next($request);
            }

            // Block all other actions (transfers, withdrawals, etc.)
            return redirect()->route('dashboard')
                ->with('error', 'Please complete your profile to access all features.');
        }

        return $next($request);
    }
}
