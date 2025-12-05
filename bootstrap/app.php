<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        channels: __DIR__.'/../routes/channels.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\Role::class,
            'checkRole' => \App\Http\Middleware\CheckRole::class,
            'whatsapp.verified' => \App\Http\Middleware\EnsureWhatsAppVerified::class,
            'profile.completed' => \App\Http\Middleware\EnsureProfileCompleted::class,
            'check.admin.approval' => \App\Http\Middleware\CheckAdminApproval::class,
        ]);
        
        // Add session timeout middleware to web group
        $middleware->appendToGroup('web', \App\Http\Middleware\SessionTimeout::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom error logging - logs all exceptions
        $exceptions->reportable(function (Throwable $e) {
            try {
                $message =
                    "=============================\n" .
                    "Date: " . now()->toDateTimeString() . "\n" .
                    "Message: " . $e->getMessage() . "\n" .
                    "File: " . $e->getFile() . "\n" .
                    "Line: " . $e->getLine() . "\n" .
                    "URL: " . request()->fullUrl() . "\n" .
                    "IP: " . request()->ip() . "\n" .
                    "User: " . (Auth::check() ? Auth::id() : 'Guest') . "\n" .
                    "=============================\n";

                Log::channel('custom')->error($message);

            } catch (Throwable $loggingError) {
                Log::error("Error logging failed: " . $loggingError->getMessage());
            }
        });

        // COMMENTED OUT TO SEE LARAVEL DEFAULT ERROR PAGE WITH STACK TRACE
        // When APP_DEBUG=true, Laravel will show full error details
        
        // // Prevent crashes - show friendly error page
        // $exceptions->render(function (Throwable $e, $request) {
        //     // JSON/API responses
        //     if ($request->expectsJson()) {
        //         return response()->json([
        //             'status' => 'error',
        //             'message' => 'An unexpected error occurred. It has been logged.',
        //         ], 500);
        //     }

        //     // Web pages - show friendly error message
        //     return response()->view('errors.general', [
        //         'message' => 'Something went wrong. Our team is working on it.',
        //     ], 500);
        // });
    })->create();
