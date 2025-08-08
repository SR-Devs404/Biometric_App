<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'employee_code',
        'device_name',
        'user_id',
        'password',
        'privilege',
        'name',
        'device_id',
        'group_id',
        'shift_id',
        'base_salary',
        'pan_no',
        'address',
        'mobile_no',
        'email',
        'pf',
        'esi',
        'pt',
        'tds',
        'status',
        'department',
        'role_id',
        'lwp',
        'ml',
        'login',
        'ot',
        'ot_rate',
        'ed',
        'ed_rate',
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


public function bankInfo()
{
        return $this->hasMany(BankDetails::class, 'user_id', 'id');
}

public function departmentInfo()
{
        return $this->belongsTo(Shift::class, 'department', 'id');
}
}
