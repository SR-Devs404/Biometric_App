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
        'serial_no',
        'size',
        'qty',
        'tax',
        'unit',
        'rate',
        'disc%',
        'disc',
        'tax_amt',
        'total_amt',
        'created_by',
        'update_by',
        'status',
        'note',
        'sgst',
        'cgst',
        'total_rate',
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
