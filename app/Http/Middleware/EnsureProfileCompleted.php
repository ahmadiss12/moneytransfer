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
            'application.form',
            'application.submit',
            'pending.approval',
            'account.blocked',
            'inactive.account',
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
            $request->is('auth/*') ||
            $request->is('pending-approval') ||
            $request->is('account-blocked') ||
            $request->is('inactive-account') ||
            $request->is('application*')) {
            return $next($request);
        }

        // Check user status first (blocked/inactive/rejected)
        if ($user->status === 'inactive') {
            return redirect()->route('inactive.account')
                ->with('error', 'Your account is inactive. Please contact support.');
        }

        if (in_array($user->status, ['rejected', 'blocked'])) {
            return redirect()->route('account.blocked')
                ->with('error', 'Your account has been ' . $user->status . '. Please contact support.');
        }

        // Allow dashboard home to be visible even if pending/incomplete
        $dashboardHomeRoutes = [
            'dashboard',
            'user.dashboard',
            'agent.dashboard',
            'admin.dashboard',
        ];

        $isDashboardHome = in_array($routeName, $dashboardHomeRoutes) || 
                          $request->is('dashboard') || 
                          $request->is('user/dashboard') || 
                          $request->is('agent/dashboard') || 
                          $request->is('admin/dashboard');

        // Always allow dashboard home access (will show banners)
        if ($isDashboardHome) {
            return $next($request);
        }

        // Block ACTION routes if profile not completed
        if (!$user->profile_completed) {
            // Allow access to profile completion and logout
            $allowedRoutes = [
                'complete-profile',
                'complete-profile.store',
                'application.form',
                'application.submit',
                'logout',
                'profile.edit',
                'profile.update',
            ];

            $isAllowedRoute = in_array($routeName, $allowedRoutes) || 
                             $request->is('complete-profile*') ||
                             $request->is('application*') ||
                             $request->is('logout') ||
                             $request->is('profile*');

            if ($isAllowedRoute) {
                return $next($request);
            }

            // Block all action routes - redirect to application form
            return redirect()->route('application.form')
                ->with('error', 'Please complete your profile to access all features.');
        }

        // Block ACTION routes if status is pending_approval
        if ($user->status === 'pending_approval') {
            // Allow access to profile completion and logout
            $allowedRoutes = [
                'complete-profile',
                'complete-profile.store',
                'application.form',
                'application.submit',
                'logout',
                'profile.edit',
                'profile.update',
            ];

            $isAllowedRoute = in_array($routeName, $allowedRoutes) || 
                             $request->is('complete-profile*') ||
                             $request->is('application*') ||
                             $request->is('logout') ||
                             $request->is('profile*');

            if ($isAllowedRoute) {
                return $next($request);
            }

            // Block all action routes for pending users
            return redirect()->route('pending.approval')
                ->with('info', 'Your account is pending admin approval. Please wait for approval to access all features.');
        }

        return $next($request);
    }
}
