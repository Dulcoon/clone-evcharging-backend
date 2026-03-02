<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RefChargingSessionStatus extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'ref_charging_session_statuses';

    protected $fillable = [
        'name',
        'description',
        'image',
        'is_active',
        'is_deleted',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_deleted' => 'boolean',
    ];
}

