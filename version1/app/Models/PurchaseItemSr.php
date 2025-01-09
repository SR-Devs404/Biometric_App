<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItemSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
        'pdt_description',
        'hsncode',
        'qty',
        'tax',
        'rate',
        'tax_amt',
        'total_amt',
        'created_by',
        'update_by',
        'sgst',
        'cgst',
        'total_rate',
        'sgst_tax',
        'cgst_tax',
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
