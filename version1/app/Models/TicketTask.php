<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'ticket_id',
        'emp_id',
        'assigned_by',
        'start',
        'pause',
        'restart',
        'end',
        'total_time',
        'created_by',
        'updated_by',
        'status'
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function employeeInfo()
{
    return $this->belongsTo(User::class, 'emp_id', 'id');
}

public function clientInfo()
{
    return $this->belongsTo(User::class, 'client_id', 'id');
}


public function assignedByInfo()
{
    return $this->belongsTo(User::class, 'assigned_by', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function ticketInfo()
{
        return $this->belongsTo(TicketManager::class, 'ticket_id', 'id');
}
}
