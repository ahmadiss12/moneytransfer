<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EncryptIdController extends Controller
{
    /**
     * Encrypt an ID for use in URLs (for JavaScript clients)
     */
    public function encrypt(Request $request, $id)
    {
        try {
            // Validate that ID is numeric
            if (!is_numeric($id)) {
                return response()->json([
                    'error' => 'Invalid ID format'
                ], 400);
            }

            $encryptedId = encryptId($id);

            return response()->json([
                'encrypted_id' => $encryptedId
            ]);
        } catch (\Exception $e) {
            Log::channel('custom')->error('Error encrypting ID', [
                'id' => $id,
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'error' => 'Failed to encrypt ID'
            ], 500);
        }
    }
}

