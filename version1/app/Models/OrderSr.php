<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'client_id',
        'dealer',
        'job_id',
        'product',
        's_no',
        'sale_amount',
        'purchase_amount',
        'paid_amount',
        'paid_date',
        'sold_date',
        'remark',
        'created_by',
        'update_by',
        'status',
        'qty',
        'purchase_id',
        'received_date',
        'return_date',
        'hsncode',
    ];

    public function productInfo(){
        return $this->belongsTo(Productmaster::class, 'product', 'id');

    }

    public function dealerInfo(){
        return $this->belongsTo(User::class, 'dealer', 'id');

    }

    public function statusInfo(){
        return $this->belongsTo(Status::class, 'status', 'id');
    }

    public function jobInfo(){
        return $this->belongsTo(JobListSr::class, 'job_id', 'id');
    }

    public function updatedByInfo(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function createdByInfo(){
            return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function clientInfo(){
        return $this->belongsTo(User::class, 'client_id', 'id');

    }
}
