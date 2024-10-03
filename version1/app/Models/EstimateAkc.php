<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimateAkc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'est_no',
        'total_amount_a',
        'total_amount_b',
        'grand_total',
        'remarks',
        'created_by',
        'updated_by',
        'status',
        'advance_amount'
    ];
}
