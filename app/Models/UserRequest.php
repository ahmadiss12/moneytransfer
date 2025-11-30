<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRequest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account_type',
        'first_name',
        'last_name',
        'gender',
        'email',
        'phone',
        'dob',
        'city',
        'country',
        'id_type',
        'id_number',
        'id_front_path',
        'id_back_path',
        'selfie_path',
        'store_name',
        'address',
        'latitude',
        'longitude',
        'owner_id_type',
        'owner_id_number',
        'owner_id_front_path',
        'owner_id_back_path',
        'working_hours_start',
        'working_hours_end',
        'commission_rate',
        'status',
        'admin_notes',
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'working_hours_start' => 'datetime',
            'working_hours_end' => 'datetime',
            'commission_rate' => 'decimal:2',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }
}
