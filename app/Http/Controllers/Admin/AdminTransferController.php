<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminTransferController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of transfers.
     */
    public function index(Request $request)
    {
        // Authorization check: Only admins can view all transfers
        try {
            $this->authorize('viewAny', Transfer::class);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized transfer list access attempt', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can view all transfers.');
        }
        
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
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Log URL tampering attempt
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted transfer ID', [
                'user_id' => auth()->id(),
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted transfer ID access attempt', [
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $transfer = Transfer::with(['sender', 'receiver', 'beneficiary', 'agent'])->findOrFail($id);
        
        // Authorization check: Only admins can view transfer details
        try {
            $this->authorize('view', $transfer);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized transfer view attempt', [
                'user_id' => auth()->id(),
                'transfer_id' => $id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can view transfer details.');
        }
        
        return view('admin.transfers.show', compact('transfer'));
    }
}

