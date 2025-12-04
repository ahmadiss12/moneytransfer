<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ExchangeController extends Controller
{
    /**
     * Show exchange form
     */
    public function index()
    {
        $user = auth()->user();
        
        return view('exchange.index', [
            'usd_balance' => $user->balance,
            'lbp_balance' => $user->balance_lbp,
        ]);
    }

    /**
     * Fetch exchange rate from multiple APIs with fallback
     * Returns LBP rate (how many LBP per 1 USD)
     */
    private function fetchExchangeRate()
    {
        // Try multiple APIs as fallback
        $apis = [
            // API 1: exchangerate.host
            function() {
                try {
                    $response = Http::timeout(10)
                        ->withoutVerifying() // Fix SSL certificate issue
                        ->get('https://api.exchangerate.host/latest', [
                            'base' => 'USD',
                            'symbols' => 'LBP'
                        ]);
                    
                    Log::info("Exchange API 1 response", [
                        "status" => $response->status(),
                        "successful" => $response->successful(),
                        "body" => $response->body()
                    ]);
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        Log::info("Exchange API 1 JSON", ["data" => $data]);
                        
                        if (isset($data['rates']['LBP']) && $data['rates']['LBP'] > 0) {
                            return (float) $data['rates']['LBP'];
                        }
                    } else {
                        Log::error("Exchange API 1 failed", [
                            "status" => $response->status(),
                            "body" => $response->body()
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error("Exchange API 1 exception: " . $e->getMessage());
                }
                return null;
            },
            // API 2: open.er-api.com (no key required)
            function() {
                try {
                    $response = Http::timeout(10)
                        ->withoutVerifying()
                        ->get('https://open.er-api.com/v6/latest/USD');
                    
                    Log::info("Exchange API 2 response", [
                        "status" => $response->status(),
                        "successful" => $response->successful()
                    ]);
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['rates']['LBP']) && $data['rates']['LBP'] > 0) {
                            return (float) $data['rates']['LBP'];
                        }
                    } else {
                        Log::error("Exchange API 2 failed", [
                            "status" => $response->status(),
                            "body" => $response->body()
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error("Exchange API 2 exception: " . $e->getMessage());
                }
                return null;
            },
            // API 3: exchangerate-api.com (free tier, no key needed for basic)
            function() {
                try {
                    $response = Http::timeout(10)
                        ->withoutVerifying()
                        ->get('https://api.exchangerate-api.com/v4/latest/USD');
                    
                    Log::info("Exchange API 3 response", [
                        "status" => $response->status(),
                        "successful" => $response->successful()
                    ]);
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['rates']['LBP']) && $data['rates']['LBP'] > 0) {
                            return (float) $data['rates']['LBP'];
                        }
                    } else {
                        Log::error("Exchange API 3 failed", [
                            "status" => $response->status(),
                            "body" => $response->body()
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error("Exchange API 3 exception: " . $e->getMessage());
                }
                return null;
            },
        ];

        // Try each API until one works
        $rateLbp = null;
        $lastError = null;

        foreach ($apis as $index => $apiCall) {
            try {
                $rateLbp = $apiCall();
                if ($rateLbp !== null && $rateLbp > 0) {
                    Log::info("Exchange rate fetched successfully from API " . ($index + 1) . ": {$rateLbp}");
                    return $rateLbp;
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Exchange rate API " . ($index + 1) . " failed: " . $lastError);
                continue;
            }
        }

        // If all APIs failed, use a fallback rate (approximate Lebanese Pound rate)
        if ($rateLbp === null || $rateLbp <= 0) {
            Log::error('All exchange rate APIs failed. Using fallback rate.');
            // Approximate LBP rate (around 89,000-90,000 LBP per USD as of 2024)
            $rateLbp = 89500.00;
        }

        return $rateLbp;
    }

    /**
     * Get current exchange rate
     */
    public function getRate()
    {
        $rateLbp = $this->fetchExchangeRate();
        $rateUsd = 1 / $rateLbp;

        return response()->json([
            'success' => true,
            'rate_lbp' => $rateLbp,
            'rate_usd' => $rateUsd,
        ]);
    }

    /**
     * Handle currency exchange
     */
    public function convert(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'direction' => ['required', 'string', 'in:usd_to_lbp,lbp_to_usd'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        try {
            $user = auth()->user();
            $direction = $validated['direction'];
            $amount = $validated['amount'];

            // STEP 1: Fetch exchange rate FIRST (before balance validation)
            Log::info("Starting exchange conversion", [
                "direction" => $direction,
                "amount" => $amount,
                "user_id" => $user->id
            ]);

            $rateLbp = $this->fetchExchangeRate();

            // Validate rate was fetched
            if ($rateLbp === null || $rateLbp <= 0) {
                Log::error("Exchange rate is null or invalid", ["rate" => $rateLbp]);
                return response()->json([
                    'success' => false,
                    'message' => 'Exchange rate unavailable. Please try again later.'
                ], 500);
            }

            Log::info("Exchange rate fetched", ["rate_lbp" => $rateLbp]);

            // STEP 2: Check balance AFTER rate is confirmed
            if ($direction === 'usd_to_lbp') {
                if ($user->balance < $amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You do not have enough USD balance.'
                    ], 400);
                }
            } else {
                if ($user->balance_lbp < $amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You do not have enough LBP balance.'
                    ], 400);
                }
            }

            // STEP 3: Calculate exchanged amount
            // USD → LBP: multiply by rate (e.g., 50 USD * 89500 = 4,475,000 LBP)
            // LBP → USD: divide by rate (e.g., 4,475,000 LBP / 89500 = 50 USD)
            if ($direction === 'usd_to_lbp') {
                $converted = round($amount * $rateLbp, 2);
            } else {
                $converted = round($amount / $rateLbp, 2);
            }

            Log::info("Exchange calculation", [
                "direction" => $direction,
                "amount" => $amount,
                "rate" => $rateLbp,
                "converted" => $converted
            ]);

            // STEP 4: Process exchange in transaction
            DB::beginTransaction();
            try {
                if ($direction === 'usd_to_lbp') {
                    $user->decrement('balance', $amount);
                    $user->increment('balance_lbp', $converted);
                    $message = "Exchanged successfully! You received " . number_format($converted, 2) . " LBP.";
                } else {
                    $user->decrement('balance_lbp', $amount);
                    $user->increment('balance', $converted);
                    $message = "Exchanged successfully! You received $" . number_format($converted, 2) . " USD.";
                }

                DB::commit();

                Log::info("Exchange completed successfully", [
                    "user_id" => $user->id,
                    "direction" => $direction,
                    "amount" => $amount,
                    "converted" => $converted
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'received' => $converted,
                    'new_usd_balance' => $user->fresh()->balance,
                    'new_lbp_balance' => $user->fresh()->balance_lbp,
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Exchange transaction failed: ' . $e->getMessage(), [
                    "trace" => $e->getTraceAsString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Exchange failed. Please try again.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Exchange error: ' . $e->getMessage(), [
                "trace" => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.'
            ], 500);
        }
    }
}

