<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminApproval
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

        // Always allow access to dashboard, profile, and logout routes
        $allowedRoutes = [
            'dashboard',
            'user.dashboard',
            'agent.dashboard',
            'admin.dashboard',
            'profile.edit',
            'profile.update',
            'complete-profile',
            'complete-profile.store',
            'logout',
        ];

        $routeName = $request->route()?->getName();
        
        // Allow dashboard and profile routes even if pending approval
        if (in_array($routeName, $allowedRoutes) || 
            $request->is('dashboard') || 
            $request->is('user/dashboard') || 
            $request->is('agent/dashboard') || 
            $request->is('admin/dashboard') ||
            $request->is('complete-profile*') ||
            $request->is('logout') ||
            $request->is('profile*')) {
            return $next($request);
        }

        // Only allow actions if user status is 'active'
        // Block all other statuses (pending_approval, inactive, rejected, blocked)
        if ($user->status !== 'active') {
            if ($user->status === 'pending_approval') {
                return redirect()->route('dashboard')
                    ->with('warning', 'Your account is pending admin approval. You cannot perform actions until your account is approved.');
            }
            
            // Block if account is inactive, rejected, or blocked
            return redirect()->route('dashboard')
                ->with('error', 'Your account is ' . $user->status . '. Please contact support.');
        }

        return $next($request);
    }
}

