<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
     protected $fillable = [
        'sender_id',
        'receiver_id',
        'title',
        'msg',
        'is_read',
        'status',
        'created_by',
        'reply_id',
        'clear_sender',
        'clear_receiver',
        'system_read',
        'system_clear'
    ];

    public function senderInfo(){
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }

    public function receiverInfo(){
        return $this->belongsTo(User::class, 'receiver_id', 'id');
    }

    public function statusInfo(){
        return $this->belongsTo(Status::class, 'status', 'id');
    }

    public function replyInfo(){
        return $this->belongsTo(Notification::class, 'reply_id', 'id');
    }

    public function createdByInfo(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
