<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'transfer_id',
        'commission_amount',
        'commission_rate',
        'status',
    ];

    protected $casts = [
        'commission_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    // Relationships
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    // Status methods
    public function markAsPaid()
    {
        $this->update(['status' => 'paid']);
    }

    public function markAsCancelled()
    {
        $this->update(['status' => 'cancelled']);
    }
}

