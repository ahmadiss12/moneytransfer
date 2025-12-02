<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'reviewer_id',
        'transfer_id',
        'agent_id',
        'review_type',
        'overall_rating',
        'speed_rating',
        'reliability_rating',
        'service_rating',
        'comment',
        'is_verified',
        'is_approved',
        'approved_by_user_id',
        'admin_response',
        'is_flagged',
        'approved_at',
    ];

    protected $casts = [
        'overall_rating' => 'integer',
        'speed_rating' => 'integer',
        'reliability_rating' => 'integer',
        'service_rating' => 'integer',
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
        'is_flagged' => 'boolean',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}


