<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobListSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'job_id',
        'service_type',
        'brand',
        'model',
        'serial_no',
        'service_amount',
        'status',
        'complaints',
        'remarks',
        'created_by',
        'updated_by',
        'order_amount',
        'purchase_amount',
        'advance_amount',
        'bag',
        'adapter',
        'power_cabel',
        'balance_amount',
        'discount',
        'paid_amount',
        'total_amount',
        'mop',
        'received_amount',
        'given_amount',
        'deleted_by',
        'g_pay',
        'cash',
        'gst',
        'delivered_date',
        'agree',
        'agree_date',
        'agree_note'
    ];

    public function serviceTypeInfo()
    {
        return $this->belongsTo(SelectSr::class, 'service_type');
    }

    public function brandInfo()
    {
        return $this->belongsTo(SelectSr::class, 'brand');
    }

    public function modelInfo()
    {
        return $this->belongsTo(SelectSr::class, 'model');

    }
    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function clientInfo()
{
        return $this->belongsTo(User::class, 'user_id', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function orderInfo()
{
        return $this->hasMany(OrderSr::class, 'job_id', 'id');
}
}
