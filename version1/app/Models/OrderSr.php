<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'dealer',
        'job_id',
        'product',
        'sale_amount',
        'purchase_amount',
        'paid_amount',
        'paid_date',
        'remark',
        'remarks',
        'created_by',
        'update_by',
        'status'
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product', 'id');

    }

    public function dealerInfo(){
        return $this->belongsTo(User::class, 'dealer', 'id');

    }
}
