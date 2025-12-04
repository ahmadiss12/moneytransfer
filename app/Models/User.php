<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'gender',
        'email',
        'password',
        'role',
        'user_type',
        'balance',
        'balance_lbp',
        'preferred_currency',
        'phone',
        'phone_verified',
        'whatsapp_verified',
        'profile_completed',
        'social_id',
        'social_provider',
        'is_active',
        'dob',
        'city',
        'country',
        'address',
        'id_type',
        'id_number',
        'id_front_path',
        'id_back_path',
        'selfie_path',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            // Note: dob is encrypted via Attribute mutator, so we don't cast it as 'date' here
            // The encrypted value is stored as string, decrypted when accessed
            'password' => 'hashed',
            'balance' => 'decimal:2',
            'balance_lbp' => 'decimal:2',
            'whatsapp_verified' => 'boolean',
            'profile_completed' => 'boolean',
        ];
    }

    // Relationships
    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    public function sentTransfers()
    {
        return $this->hasMany(Transfer::class, 'sender_id');
    }

    public function receivedTransfers()
    {
        return $this->hasMany(Transfer::class, 'receiver_id');
    }

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }

    // public function bankAccounts()
    // {
    //     return $this->hasMany(BankAccount::class);
    // }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'from_user_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'to_user_id');
    }
    // Balance methods - work with preferred currency
    public function getCurrentBalance()
    {
        $currency = $this->preferred_currency ?? 'USD';
        return $currency === 'LBP' ? $this->balance_lbp : $this->balance;
    }

    public function hasSufficientBalance($amount, $currency = null): bool
    {
        $currency = $currency ?? $this->preferred_currency ?? 'USD';
        $balance = $currency === 'LBP' ? $this->balance_lbp : $this->balance;
        return $balance >= $amount;
    }

    public function deductBalance($amount, $currency = null): bool
    {
        $currency = $currency ?? $this->preferred_currency ?? 'USD';
        
        if (!$this->hasSufficientBalance($amount, $currency)) {
            return false;
        }
        
        if ($currency === 'LBP') {
            $this->decrement('balance_lbp', $amount);
        } else {
            $this->decrement('balance', $amount);
        }
        return true;
    }

    public function addBalance($amount, $currency = null): void
    {
        $currency = $currency ?? $this->preferred_currency ?? 'USD';
        
        if ($currency === 'LBP') {
            $this->increment('balance_lbp', $amount);
        } else {
            $this->increment('balance', $amount);
        }
    }

    // Get balance in specific currency
    public function getBalance($currency = null)
    {
        $currency = $currency ?? $this->preferred_currency ?? 'USD';
        return $currency === 'LBP' ? $this->balance_lbp : $this->balance;
    }

    // Role checking methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Encrypt sensitive fields before storing, decrypt when retrieving.
     * Fields: phone, first_name, last_name, dob, address, city, country, id_number, id_front_path, id_back_path, selfie_path
     */
    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? (function() use ($value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    // If decryption fails, return original value (for backward compatibility)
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
                    $decrypted = Crypt::decryptString($value);
                    // Return as string (will be converted to date by Laravel if needed)
                    return $decrypted;
                } catch (\Exception $e) {
                    // If decryption fails, return original value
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

    protected function city(): Attribute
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

    protected function country(): Attribute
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
}
