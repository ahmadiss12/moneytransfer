<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'address',
        'latitude',
        'longitude',
        'working_hours_start',
        'working_hours_end',
        'commission_rate',
        'total_transactions',
        'total_commission_earned',
        'owner_id_type',
        'owner_id_number',
        'owner_id_front_path',
        'owner_id_back_path',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'working_hours_start' => 'datetime',
        'working_hours_end' => 'datetime',
        'commission_rate' => 'decimal:2',
        'total_transactions' => 'integer',
        'total_commission_earned' => 'decimal:2',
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
                     ->orderBy('distance');
    }

    /**
     * Encrypt sensitive fields before storing, decrypt when retrieving.
     * Fields: address, owner_id_number, owner_id_front_path, owner_id_back_path
     */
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

    protected function ownerIdNumber(): Attribute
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

    protected function ownerIdFrontPath(): Attribute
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

    protected function ownerIdBackPath(): Attribute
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

