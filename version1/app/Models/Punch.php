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
        'shift_id'
    ];
}
