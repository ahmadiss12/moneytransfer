<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'address',
        'city',
        'country',
        'phone_number',
        'latitude',
        'longitude',
        'working_hours_start',
        'working_hours_end',
        'is_approved',
        'approval_date',
        'approved_by_user_id',
        'is_suspended',
        'suspension_reason',
        'commission_rate',
        'total_transactions',
        'total_commission_earned',
        'account_balance',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_approved' => 'boolean',
        'is_suspended' => 'boolean',
        'approval_date' => 'datetime',
        'commission_rate' => 'decimal:2',
        'total_transactions' => 'integer',
        'total_commission_earned' => 'decimal:2',
        'account_balance' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function commissions()
    {
        return $this->hasMany(AgentCommission::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper methods
    public function isCurrentlyOpen(): bool
    {
        $now = now()->format('H:i:s');
        return $now >= $this->working_hours_start && $now <= $this->working_hours_end;
    }

    public function approve(int $adminId)
    {
        $this->update([
            'is_approved' => true,
            'approval_date' => now(),
            'approved_by_user_id' => $adminId,
        ]);
    }

    public function suspend(string $reason)
    {
        $this->update([
            'is_suspended' => true,
            'suspension_reason' => $reason,
        ]);
    }

    // Scope for nearby agents
    public function scopeNearby($query, float $latitude, float $longitude, float $radiusKm = 10)
    {
        $haversine = "(6371 * acos(cos(radians($latitude)) 
                     * cos(radians(latitude)) 
                     * cos(radians(longitude) - radians($longitude)) 
                     + sin(radians($latitude)) 
                     * sin(radians(latitude))))";

        return $query->select('*')
                     ->selectRaw("{$haversine} AS distance")
                     ->whereRaw("{$haversine} < ?", [$radiusKm])
                     ->where('is_approved', true)
                     ->where('is_suspended', false)
                     ->orderBy('distance');
    }
}

