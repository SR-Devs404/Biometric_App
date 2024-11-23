<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_no',
        'supplier_id',
        'invoice_no',
        'invoice_date',
        'mft',
        'total_amt',
        'discount',
        'sgst_amt',
        'cgst_amt',
        'igst',
        'toatal_tax',
        'net_amt',
        'created_by',
        'update_by',
        'status',
        'note'
    ];
}
