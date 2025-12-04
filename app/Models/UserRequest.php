<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class UserRequest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // Step 1 fields
        'account_type',
        'first_name',
        'last_name',
        'email',
        'social_id',
        'social_provider',
        'phone',
        'password',
        
        // Email verification fields
        'email_verified',
        'email_verification_token',
        'email_verification_expires',
        'status',
        
        // Step 2 - KYC fields
        'gender',
        'dob',
        'city',
        'country',
        'address',
        'proof_of_address_path',
        'id_type',
        'id_number',
        'id_front_path',
        'id_back_path',
        'selfie_path',
        
        // Agent-only fields
        'store_name',
        'latitude',
        'longitude',
        'working_hours_start',
        'working_hours_end',
        'commission_rate',
        
        // Admin fields
        'admin_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Note: dob is encrypted via Attribute mutator, so we don't cast it as 'date' here
            'working_hours_start' => 'datetime',
            'working_hours_end' => 'datetime',
            'email_verification_expires' => 'datetime',
            'email_verified' => 'boolean',
            'commission_rate' => 'decimal:2',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    /**
     * Encrypt sensitive fields before storing, decrypt when retrieving.
     * Fields: phone, first_name, last_name, dob, address, id_number, 
     * id_front_path, id_back_path, selfie_path, proof_of_address_path
     */
    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function dob(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString((string)$value) : null,
        );
    }

    protected function address(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function idNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function idFrontPath(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function idBackPath(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function selfiePath(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function proofOfAddressPath(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    return $value;
                }
            })() : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }
}
