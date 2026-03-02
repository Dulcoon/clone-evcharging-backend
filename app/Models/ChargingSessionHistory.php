<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ChargingSessionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'member_id',
        'charging_station_id',
        'kwh_amount',
        'ref_charging_session_status',
        'description',
        'attr',
        'start_date',
        'start_by',
        'end_date',
        'end_by',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'kwh_amount' => 'decimal:3',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (! $model->uuid) {
                $model->uuid = Str::uuid();
            }
        });
    }
}

