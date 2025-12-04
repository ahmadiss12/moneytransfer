<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AgentCommissionController extends Controller
{
    /**
     * Display a listing of commissions
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.dashboard')
                ->with('error', 'Agent profile not found.');
        }
        
        $query = AgentCommission::where('agent_id', $agent->id)
            ->with(['transfer.sender', 'transfer.beneficiary']);
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $commissions = $query->latest()->paginate(15);
        
        $stats = [
            'total_earned' => $agent->total_commission_earned ?? 0,
            'account_balance' => $user->balance ?? 0,
        ];
        
        return view('agent.commissions.index', compact('commissions', 'stats'));
    }
    
    /**
     * Display the specified commission
     */
    public function show(Request $request, $encryptedCommissionId)
    {
      
        try {
            $commissionId = decryptId($encryptedCommissionId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
       
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted commission ID', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedCommissionId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted commission ID access attempt', [
                'encrypted_value' => $encryptedCommissionId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $commission = AgentCommission::findOrFail($commissionId);
        $user = Auth::user();
        $agent = $user->agent;
        
        if ($commission->agent_id !== $agent->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $commission->load(['transfer.sender', 'transfer.beneficiary', 'agent']);
        
        return view('agent.commissions.show', compact('commission'));
    }
}

