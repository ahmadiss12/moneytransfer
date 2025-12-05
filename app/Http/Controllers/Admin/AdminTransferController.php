<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;

class AdminTransferController extends Controller
{

    /**
     * Display a listing of transfers.
     */
    public function index(Request $request)
    {
        
        $query = Transfer::with(['sender', 'receiver', 'beneficiary', 'agent']);
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%")
                  ->orWhere('sender_phone', 'like', "%{$search}%")
                  ->orWhere('receiver_phone', 'like', "%{$search}%")
                  ->orWhereHas('sender', function($senderQuery) use ($search) {
                      $senderQuery->where('first_name', 'like', "%{$search}%")
                                   ->orWhere('last_name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by status (from stat card clicks)
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transfers = $query->latest()->paginate(15);
        
        // Calculate summary stats
        $stats = [
            'total' => Transfer::count(),
            'pending' => Transfer::where('status', 'pending')->count(),
            'completed' => Transfer::where('status', 'completed')->count(),
            'total_revenue' => Transfer::where('status', 'completed')->sum('fee_amount'),
        ];
        
        return view('admin.transfers.index', compact('transfers', 'stats'));
    }

    /**
     * Display the specified transfer.
     */
    public function show(Request $request, $encryptedId)
    {
        // Decrypt the transfer ID from URL
        try {
            $id = decryptId($encryptedId);
        } catch (\Exception $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $transfer = Transfer::with(['sender', 'receiver', 'beneficiary', 'agent'])->findOrFail($id);
        
        return view('admin.transfers.show', compact('transfer'));
    }
}

