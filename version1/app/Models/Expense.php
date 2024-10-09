<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;
    protected $fillable = [
        'headerid',
        'description',
        'amount',
        'in_date',
        'created_by',
        'updated_by',
        'status',
    ];
    public function statusInfo()
    {
        return $this->belongsTo(Status::class, 'status', 'id');
    }
    public function headerInfo()
    {
        return $this->belongsTo(Headerpage::class, 'headerid', 'id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function updatedByInfo()
       {
        return $this->belongsTo(User::class, 'updated_by', 'id');
        }
}