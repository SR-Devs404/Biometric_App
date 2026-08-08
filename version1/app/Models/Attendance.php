<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'day',
        'extra_day',
        'att_date',
        'in_time',
        'out_time',
        'work_time',
        'break_time',
        'note',
        'over_time',
        'absent_time',
        'out_side_work',
        'shift_id',
        'device_id',
        'group_id',
        'role_id',
        'department_id',
        'updated_by',
        'missed_punch',
        'first_punch_id',
        'last_punch_id',
        'late_time',
        'early_out',
        'late_minutes',
        'early_minutes',
        'shift_start_time',
        'shift_end_time',
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function roleInfo()
{
    return $this->belongsTo(Role::class, 'role_id', 'id');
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


public function departmentInfo()
{
        return $this->belongsTo(Department::class, 'department_id', 'id');
}

public function userInfo()
{
        return $this->belongsTo(Employee::class, 'user_id', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

}
