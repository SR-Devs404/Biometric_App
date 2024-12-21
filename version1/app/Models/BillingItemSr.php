<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingItemSr extends Model
{
    use HasFactory;

    protected $fillable = [
        's_no',
        'invoice_id',
        'pdt_description',
        'hsncode',
        'serial_no',
        'size',
        'qty',
        'unit',
        'rate',
        'taxable',
        'sgst_amt',
        'cgst_amt',
        'tax_amt',
        'crated_by',
        'updated_by',
        'status',
        'note'
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
