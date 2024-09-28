<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'branch',
        'ac_no',
        'status',
        'ifsc',
        'user_id',
        'address',
        'sub_menu',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
