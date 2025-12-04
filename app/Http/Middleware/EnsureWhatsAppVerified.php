<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWhatsAppVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Skip WhatsApp verification for admin users
        if (!$user->whatsapp_verified && $user->role !== 'admin') {
            return redirect()->route('verify.whatsapp', ['user_id' => $user->id])
                ->withErrors(['error' => 'You must verify your WhatsApp number before accessing this page.']);
        }

        return $next($request);
    }
}
