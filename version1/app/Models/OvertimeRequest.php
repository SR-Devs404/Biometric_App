<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OvertimeRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'over_time_from',
        'over_time_to',
        'total_hours',
        'ot_date',
        'status',
        'ed',
        'ot_type',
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

public function otTypeInfo()
{
        return $this->belongsTo(Status::class, 'ot_type', 'id');
}

}
