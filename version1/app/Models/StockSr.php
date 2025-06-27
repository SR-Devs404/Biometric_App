<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'sno',
        'dealer_id',
        'sold_at',
        'sold_to',
        'status',
        'order_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'purchase_item_id',
        'purchase_cost'
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product_id', 'id');

    }

    public function statusInfo(){
        return $this->belongsTo(Status::class, 'status', 'id');
    }

    public function orderInfo(){
        return $this->belongsTo(OrderSr::class, 'order_id', 'id');

    }

    public function updatedByInfo(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function createdByInfo(){
            return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function soldInfo(){
        return $this->belongsTo(User::class, 'sold_to', 'id');

    }

    public function dealerInfo(){
        return $this->belongsTo(User::class, 'dealer_id', 'id');
    }
}
