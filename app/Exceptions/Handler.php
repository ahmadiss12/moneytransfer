<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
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
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        // COMMENTED OUT TO SEE LARAVEL DEFAULT ERROR PAGE WITH STACK TRACE
        // When APP_DEBUG=true, Laravel will show full error details
        
        // // JSON/API responses
        // if ($request->expectsJson()) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'An unexpected error occurred. It has been logged.',
        //     ], 500);
        // }

        // // Web pages - show friendly error message
        // return response()->view('errors.general', [
        //     'message' => 'Something went wrong. Our team is working on it.',
        // ], 500);

        // Let Laravel handle the error display (will show stack trace when APP_DEBUG=true)
        return parent::render($request, $e);
    }
}

