<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Punch extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'auid',
        'user_id',
        'punch_date',
        'employee_id',
        'status',
        'punch',
        'c1',
        'c2',
        'shift_id',
        'group_id'
    ];

    public function deviceInfo()
{
        return $this->belongsTo(Device::class, 'device_id', 'id');
}

public function shiftInfo()
{
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
}

public function groupInfo()
{
        return $this->belongsTo(Group::class, 'group_id', 'id');
}

public function userInfo()
{
        return $this->belongsTo(Employee::class, 'user_id', 'id');
}
}
