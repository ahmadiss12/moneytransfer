<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'sender_id',
        'sender_phone',
        'sender_name',
        'sender_id_front',
        'sender_id_back',
        'receiver_id',
        'receiver_phone',
        'receiver_name',
        'receiver_id_front',
        'receiver_id_back',
        'beneficiary_id',
        'agent_id',
        'source_currency',
        'destination_currency',
        'send_amount',
        'receive_amount',
        'exchange_rate',
        'fee_amount',
        'fee_percentage',
        'status',
        'payment_method',
        'payout_method',
        'reference_number',
        'description',
        'initiated_at',
        'completed_at',
        'failed_at',
        // New fields
        'type',
        'currency',
        'amount',
        'note',
        'ltn_code',
        'expires_at',
        'reason',
        'receiver_first_name',
        'receiver_last_name',
        'balance_after',
        'balance_lbp_after',
    ];

    protected $casts = [
        'send_amount' => 'decimal:2',
        'receive_amount' => 'decimal:2',
        'exchange_rate' => 'decimal:6',
        'fee_amount' => 'decimal:2',
        'fee_percentage' => 'decimal:2',
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
        'amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'balance_after' => 'decimal:2',
        'balance_lbp_after' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transfer) {
            $transfer->tracking_number = self::generateTrackingNumber();
        });
    }

    public static function generateTrackingNumber(): string
    {
        return 'TRF' . strtoupper(uniqid()) . rand(1000, 9999);
    }

    public static function generateLTNCode(): string
    {
        return sprintf(
            '%s-%s-%s',
            strtoupper(substr(uniqid(), 0, 4)),
            strtoupper(substr(uniqid(), 4, 4)),
            strtoupper(substr(uniqid(), 8, 4))
        );
    }

    // Relationships
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function disputes()
    {
        return $this->hasMany(TransferDispute::class);
    }

    // Status methods
    public function markAsInitiated()
    {
        $this->update([
            'status' => 'initiated',
            'initiated_at' => now(),
        ]);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function markAsFailed()
    {
        $this->update([
            'status' => 'failed',
            'failed_at' => now(),
        ]);
    }

}

