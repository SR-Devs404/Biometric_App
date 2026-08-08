<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Punch extends Model
{
    use HasFactory;

   protected $fillable = [
    'device_id',
    'serial_no',
    'auid',

    'employee_id',
    'employee_code',
    'user_id',

    'punch_date',

    'status',
    'punch',

    'verify_mode',

    'c1',
    'c2',
    'processed',

    'shift_id',
    'group_id',

    'punch_type',
    'remarks',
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
