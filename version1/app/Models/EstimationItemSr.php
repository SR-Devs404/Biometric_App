<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimationItemSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'estimation_id',
        'product',
        'size',
        'qty',
        'unit',
        'rate',
        'sgst_amt',
        'cgst_amt',
        'igst',
        'tax_amt',
        'total_amt',
        'created_by',
        'update_by',
        'status',
        'note',
        'total_rate',
        'hsn',
        'temp_id',
        'tax',
        's_no',
        'sgst',
        'cgst',
        'net_amount'
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }
}
