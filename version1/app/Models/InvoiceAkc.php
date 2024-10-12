<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceAkc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_id',
        'inv_no',
        'total_amount',
        'discount',
        'grand_total',
        'remarks',
        'created_by',
        'updated_by',
        'status',
        'paid_date',
        'due_date',
        'paid_amount',
        'due_amount',
        'advance_amount',
        'type'
    ];
}
