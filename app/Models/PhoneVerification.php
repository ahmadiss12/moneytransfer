<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhoneVerification extends Model
{
    protected $fillable = [
        'user_id',
        'otp',
        'expires_at',
        'verified',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified' => 'boolean',
        ];
    }

    /**
     * Encrypt OTP when setting
     */
    public function setOtpAttribute($value): void
    {
        $this->attributes['otp'] = $value ? encrypt($value) : null;
    }

    /**
     * Decrypt OTP when getting
     */
    public function getOtpAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }
        try {
            return decrypt($value);
        } catch (\Exception $e) { 
            return $value;
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return !$this->verified && !$this->isExpired();
    }
}
