<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailConfiguration extends Model
{
    use HasFactory;
    
    protected $fillable = [
    'branch',
  'report_type',
  'frequency',
  'send_time',
  'email_to',
  'email_cc',
  'attachment_type',
  'status',
  'created_by',
  'updated_by',  
  'updated_at',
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
