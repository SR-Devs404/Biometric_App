<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupname extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'type',
        'created_by',
        'is_active',
        'status',
    ];
    public function statusInfo()
    {
        return $this->belongsTo(Status::class, 'status', 'id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function commonInfo()
    {
        return $this->belongsTo(CommonData::class, 'type', 'id');
    }
}
