<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'group_id',
        'shift_id',
        'status',
        'created_by',
        'updated_by',
    ];

public function statusInfo()
{
        return $this->belongsTo(Status::class, 'status', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function deviceInfo()
{
        return $this->belongsTo(Device::class, 'device_id', 'id');
}

public function groupInfo()
{
        return $this->belongsTo(Group::class, 'group_id', 'id');
}

public function shiftInfo()
{
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
}
public function leaveDaysInfo()
    {
        return $this->hasMany(LeaveDays::class, 'leave_id', 'id');
    }
}
