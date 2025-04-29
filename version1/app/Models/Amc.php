<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amc extends Model
{
    use HasFactory;

    protected $fillable = [
        'main_name',
        'sub_name',
        'contact_person',
        'contact_mobile',
        'status',
        'created_by',
        'updated_by',

       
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
