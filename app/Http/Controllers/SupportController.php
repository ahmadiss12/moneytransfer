<?php

namespace App\Http\Controllers;

use App\Mail\SupportTicketMail;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SupportController extends Controller
{
    /**
     * Show the contact form.
     */
    public function showForm(): View
    {
        return view('support.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitForm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        // Create support ticket
        $supportTicket = SupportTicket::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        // Send email to admin
        $adminEmail = config('mail.from.address');
        Mail::to($adminEmail)->send(new SupportTicketMail($supportTicket));

        return redirect()->back()
            ->with('success', 'Your message has been sent. The support team will contact you soon.');
    }
}
