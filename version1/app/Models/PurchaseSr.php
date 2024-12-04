<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_no',
        'supplier_id',
        'client_id',
        'invoice_no',
        'invoice_date',
        'purchase_type',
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
        'note',
        'sale_amount',
        'paid_amount',
        'paid_date',
    ];

    public function statusInfo(){
        return $this->belongsTo(Status::class, 'status', 'id');
    }

    public function updatedByInfo(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function createdByInfo(){
            return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function dealerInfo(){
        return $this->belongsTo(User::class, 'supplier_id', 'id');

    }

    public function clientInfo(){
        return $this->belongsTo(User::class, 'client_id', 'id');

    }

    public function orderInfo()
{
        return $this->hasMany(OrderSr::class, 'purchase_id', 'id');
}

    public function purchaseItemInfo()
    {
            return $this->hasMany(PurchaseItemSr::class, 'purchase_id', 'id');
    }

    
}
