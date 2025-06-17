<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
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
        'purchase_item_id',
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
