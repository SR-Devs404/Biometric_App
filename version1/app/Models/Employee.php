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
        'pf',
        'esi',
        'pt',
        'tds',
        'status',
        'department',
        'role_id',
        'lwp',
        'ml',
    ];
}
