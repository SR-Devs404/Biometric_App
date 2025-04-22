<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketManager extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'ticket_date',
        'complaint',
        'total_hours',
        'mop',
        'total_amount',
        'g_pay',
        'cash',
        'otp',
        'otp_expires_at',
        'assigned_to',
        'assigned_by',
        'created_by',
        'updated_by',
        'status',
        'contact_no',
        'client_name',
        'address',
        'reason',
        'paid_amount'
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function assignedToInfo()
{
    return $this->belongsTo(User::class, 'assigned_to', 'id');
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

public function taskInfo()
{
        return $this->hasMany(TicketTask::class, 'ticket_id', 'id');
}
}
