<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Beneficiary extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Family',
        'Friends',
        'Work',
        'Services',
        'Others',
    ];

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'nickname',
        'relationship',
        'category',
        'notes',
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

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Encrypt sensitive fields before storing, decrypt when retrieving.
     * Fields: first_name, last_name, phone, notes
     */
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

    protected function notes(): Attribute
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

