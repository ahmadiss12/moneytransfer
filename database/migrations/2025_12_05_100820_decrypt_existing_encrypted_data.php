<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Decrypt all existing encrypted data in the database.
     */
    public function up(): void
    {
        // Helper function to safely decrypt a value
        $decryptValue = function ($value) {
            if (empty($value)) {
                return $value;
            }
            try {
                // Try to decrypt - if it fails, assume it's already decrypted
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                // If decryption fails, return original value (already decrypted or invalid)
                return $value;
            }
        };

        // Decrypt users table
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $updates = [];
            
            $fields = ['phone', 'first_name', 'last_name', 'dob', 'address', 'city', 'country', 
                      'id_number', 'id_front_path', 'id_back_path', 'selfie_path'];
            
            foreach ($fields as $field) {
                if (isset($user->$field) && $user->$field !== null) {
                    $decrypted = $decryptValue($user->$field);
                    if ($decrypted !== $user->$field) {
                        $updates[$field] = $decrypted;
                    }
                }
            }
            
            if (!empty($updates)) {
                DB::table('users')->where('id', $user->id)->update($updates);
            }
        }

        // Decrypt user_requests table
        $userRequests = DB::table('user_requests')->get();
        foreach ($userRequests as $request) {
            $updates = [];
            
            $fields = ['phone', 'first_name', 'last_name', 'dob', 'address', 'id_number', 
                      'id_front_path', 'id_back_path', 'selfie_path', 'proof_of_address_path'];
            
            foreach ($fields as $field) {
                if (isset($request->$field) && $request->$field !== null) {
                    $decrypted = $decryptValue($request->$field);
                    if ($decrypted !== $request->$field) {
                        $updates[$field] = $decrypted;
                    }
                }
            }
            
            if (!empty($updates)) {
                DB::table('user_requests')->where('id', $request->id)->update($updates);
            }
        }

        // Decrypt transfers table
        $transfers = DB::table('transfers')->get();
        foreach ($transfers as $transfer) {
            $updates = [];
            
            $fields = ['sender_phone', 'sender_name', 'receiver_phone', 'receiver_name',
                      'sender_id_front', 'sender_id_back', 'receiver_id_front', 'receiver_id_back',
                      'receiver_first_name', 'receiver_last_name', 'description'];
            
            foreach ($fields as $field) {
                if (isset($transfer->$field) && $transfer->$field !== null) {
                    $decrypted = $decryptValue($transfer->$field);
                    if ($decrypted !== $transfer->$field) {
                        $updates[$field] = $decrypted;
                    }
                }
            }
            
            if (!empty($updates)) {
                DB::table('transfers')->where('id', $transfer->id)->update($updates);
            }
        }

        // Decrypt beneficiaries table
        $beneficiaries = DB::table('beneficiaries')->get();
        foreach ($beneficiaries as $beneficiary) {
            $updates = [];
            
            $fields = ['first_name', 'last_name', 'phone', 'notes'];
            
            foreach ($fields as $field) {
                if (isset($beneficiary->$field) && $beneficiary->$field !== null) {
                    $decrypted = $decryptValue($beneficiary->$field);
                    if ($decrypted !== $beneficiary->$field) {
                        $updates[$field] = $decrypted;
                    }
                }
            }
            
            if (!empty($updates)) {
                DB::table('beneficiaries')->where('id', $beneficiary->id)->update($updates);
            }
        }

        // Decrypt agents table
        $agents = DB::table('agents')->get();
        foreach ($agents as $agent) {
            $updates = [];
            
            $fields = ['address', 'owner_id_number', 'owner_id_front_path', 'owner_id_back_path'];
            
            foreach ($fields as $field) {
                if (isset($agent->$field) && $agent->$field !== null) {
                    $decrypted = $decryptValue($agent->$field);
                    if ($decrypted !== $agent->$field) {
                        $updates[$field] = $decrypted;
                    }
                }
            }
            
            if (!empty($updates)) {
                DB::table('agents')->where('id', $agent->id)->update($updates);
            }
        }

        // Decrypt messages table
        $messages = DB::table('messages')->get();
        foreach ($messages as $message) {
            if (isset($message->message) && $message->message !== null) {
                $decrypted = $decryptValue($message->message);
                if ($decrypted !== $message->message) {
                    DB::table('messages')->where('id', $message->id)->update(['message' => $decrypted]);
                }
            }
        }

        // Decrypt phone_verifications table (OTP)
        $phoneVerifications = DB::table('phone_verifications')->get();
        foreach ($phoneVerifications as $verification) {
            if (isset($verification->otp) && $verification->otp !== null) {
                try {
                    // PhoneVerification uses encrypt() not Crypt::encryptString()
                    $decrypted = decrypt($verification->otp);
                    if ($decrypted !== $verification->otp) {
                        DB::table('phone_verifications')->where('id', $verification->id)->update(['otp' => $decrypted]);
                    }
                } catch (\Exception $e) {
                    // Already decrypted or invalid
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     * Note: This cannot re-encrypt data as we don't know which values were originally encrypted.
     */
    public function down(): void
    {
        // Cannot reverse - we don't know which values were originally encrypted
        // Data will remain decrypted
    }
};
