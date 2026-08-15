<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use App\Models\User;

class OutsideAttendance extends Model
{
    use HasFactory;

    protected $table = 'outside_attendance';

    protected $fillable = [

        // Employee
        'employee_id',
        'email',

        // Assignment
        'location_name',
        'address',
        'work_date',
        'start_time',
        'end_time',
        'reason',

        // Secure punch link
        'punch_token',

        // IN punch
        'in_latitude',
        'in_longitude',
        'in_accuracy',
        'in_photo',
        'in_punched_at',

        // OUT punch
        'out_latitude',
        'out_longitude',
        'out_accuracy',
        'out_photo',
        'out_punched_at',

        // Verification
        'location_verified',
        'verified_by',
        'verified_at',
        'verification_remarks',

        // Status
        'status',

        // Created by
        'created_by',
    ];

    protected $casts = [

        'work_date' => 'date',

        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',

        'in_latitude' => 'decimal:7',
        'in_longitude' => 'decimal:7',
        'in_accuracy' => 'decimal:2',

        'out_latitude' => 'decimal:7',
        'out_longitude' => 'decimal:7',
        'out_accuracy' => 'decimal:2',

        'in_punched_at' => 'datetime',
        'out_punched_at' => 'datetime',

        'location_verified' => 'boolean',

        'verified_at' => 'datetime',

        'status' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_ASSIGNED = 28;

    public const STATUS_PUNCHED = 29;

    public const STATUS_VERIFIED = 30;

    public const STATUS_REJECTED = 31;


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function createdByInfo()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
     public function updatedByInfo()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }


    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */
    public function statusInfo()
{
        return $this->belongsTo(Status::class, 'status', 'id');
}

    public function isAssigned(): bool
    {
        return $this->status === self::STATUS_ASSIGNED;
    }

    public function isPunched(): bool
    {
        return $this->status === self::STATUS_PUNCHED;
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }


    /*
    |--------------------------------------------------------------------------
    | Punch Helpers
    |--------------------------------------------------------------------------
    */

    public function hasInPunch(): bool
    {
        return !empty($this->in_punched_at);
    }

    public function hasOutPunch(): bool
    {
        return !empty($this->out_punched_at);
    }

    public function isCompleted(): bool
    {
        return $this->hasInPunch() && $this->hasOutPunch();
    }
}