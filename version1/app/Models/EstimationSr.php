<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimationSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'estimation_no',
        'client_id',
        'estimation_date',
        'valid_date',
        'total_amt',
        'discount',
        'sgst_amt',
        'cgst_amt',
        'igst',
        'toatal_tax',
        'net_amt',
        'total_amt',
        'created_by',
        'update_by',
        'status',
        'note'
    ];
}
