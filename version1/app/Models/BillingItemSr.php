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
        'product',
        'hsn',
        'sno',
        'size',
        'qty',
        'unit',
        'rate',
        'tax',
        'sgst',
        'cgst',
        'sgst_amt',
        'cgst_amt',
        'tax_amt',
        'total_amt',
        'total_rate',
        'bill_rate',
        'bill_sgst_amt',
        'bill_cgst_amt',
        'bill_tax_amt',
        'bill_total_amt',
        'bill_total_rate',
        'type',
        'crated_by',
        'updated_by',
        'net_amount',
        'bill_net_amount',
        'purchase_cost',
        'cost'

    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
