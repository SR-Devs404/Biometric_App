<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaptopSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand',
        'model',
        'ram',
        'storage',
        'gen',
        'sno',
        'os',
        'client_id',
        'sold_at',
        'status',
        'created_by',
        'updated_by',
        'amount'

    ];
}
