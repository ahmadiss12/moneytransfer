<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    // Step 1: Show phone number form
    public function showPhoneForm()
    {
        return view('auth.register-phone');
    }

    // Step 2: Send verification code
    public function sendCode(Request $request)
    {
        $request->validate([
            'phone' => 'required|phone:AUTO|unique:users,phone',
        ]);

        $this->smsService->sendVerificationCode($request->phone);
        
        Session::put('registration_phone', $request->phone);
        
        return redirect()->route('register.verify-phone');
    }

    // Step 3: Show verification code form
    public function showVerifyForm()
    {
        if (!Session::has('registration_phone')) {
            return redirect()->route('register.phone');
        }
        
        return view('auth.verify-phone');
    }

    // Step 4: Verify code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $phone = Session::get('registration_phone');
        
        if ($this->smsService->verifyCode($phone, $request->code)) {
            Session::put('phone_verified', true);
            return redirect()->route('register.complete');
        }

        return back()->withErrors(['code' => 'Invalid or expired verification code.']);
    }

    // Step 5: Show complete registration form
    public function showCompleteForm()
    {
        if (!Session::get('phone_verified')) {
            return redirect()->route('register.phone');
        }
        
        return view('auth.register-complete');
    }

    // Step 6: Complete registration
    public function completeRegistration(Request $request)
    {
        if (!Session::get('phone_verified')) {
            return redirect()->route('register.phone');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:user,agent',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => Session::get('registration_phone'),
            'phone_verified' => true,
            'role' => $request->role,
            'is_active' => true,
        ]);

        // If agent, create agent profile
        if ($request->role === 'agent') {
            $user->agent()->create([
                'is_approved' => false,
            ]);
        }

        Session::forget(['registration_phone', 'phone_verified']);

        auth()->login($user);

        return redirect()->route($user->role . '.dashboard');
    }
}
