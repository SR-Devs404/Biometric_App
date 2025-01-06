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
        'sgst_amt',
        'cgst_amt',
        'tax_amt',
        'crated_by',
        'updated_by',
        'status',
        'note',
        'total_amt',
        'total_rate',
        'type',
        'tax_rate',
        'product_rate'
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
