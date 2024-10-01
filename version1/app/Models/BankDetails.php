<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankDetails extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'branch',
        'ac_no',
        'status',
        'ifsc',
        'user_id',
        'address',
        'is_active',
        'created_by',
        'updated_by',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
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
