<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Shift extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shift',
        'work_hours',
        'break_hours',
        'work_from',
        'work_to',
        'min_time',
        'total_work_hours',
        'grace_before_start',
        'grace_after_start',
        'grace_before_end',
        'grace_after_end',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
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
}
