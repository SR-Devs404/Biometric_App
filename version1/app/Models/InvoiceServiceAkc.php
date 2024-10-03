<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceServiceAkc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'inv_id',
        'description',
        'area',
        'rate',
        'amount',
        'total_amount',
        'grand_total',
        'remarks',
        'type',
        'created_by',
        'updated_by',
        'status',
        'advance_amount'
    ];
}
