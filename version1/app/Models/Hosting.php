<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'in_date',
        'exp_date',
        'note',
        'description',
        'status',
        'created_by',
        'updated_by'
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

    public function clientInfo()
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }
}
