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
        'att_date',
        'in_time',
        'out_time',
        'work_time',
        'break_time',
        'created_at',
        'updated_at',
        'note',
        'over_time',
        'absent_time',
        'shift_id'
    ];
}
