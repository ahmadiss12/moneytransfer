<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhoneVerificationController extends Controller
{
    /**
     * Display the phone verification form (UI only).
     */
    public function showPhoneForm(): View
    {
        return view('auth.phone-verify');
    }

    /**
     * Handle phone form submission (no validation, just redirect).
     */
    public function submitPhone(Request $request): RedirectResponse
    {
        // No validation, no session, just redirect to registration
        return redirect()->route('register');
    }
}
