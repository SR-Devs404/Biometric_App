<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class LeaveRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'leave_from',
        'leave_to',
        'total_days',
        'leave_type',
        'reason',
        'note',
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
public function userInfo()
{
        return $this->belongsTo(Employee::class, 'user_id', 'id');
}

public function leaveTypeInfo()
{
        return $this->belongsTo(Status::class, 'leave_type', 'id');
}

}
