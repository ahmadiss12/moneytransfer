<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
            'dob' => 'date',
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

    public function customNotifications()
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

}
