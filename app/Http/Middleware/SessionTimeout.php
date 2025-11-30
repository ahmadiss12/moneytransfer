<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    public function handle($request, Closure $next)
    {
        $timeout = 30 * 60; // 30 minutes 

        if (Auth::check()) {
            $lastActivity = session('last_activity_time');

            if ($lastActivity && (time() - $lastActivity > $timeout)) {
                Auth::logout();
                session()->flush();

                return redirect()->route('login')
                    ->withErrors(['session' => 'Session expired due to inactivity.']);
            }

            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}

