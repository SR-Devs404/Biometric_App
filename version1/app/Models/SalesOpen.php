<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class SalesOpen extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'invoice_no',
        'invoice_date',
        'total_amount',
        'created_by',
        'update_by',
        'status',
        'note',
        'paid_amount',
        'paid_date',
        'deleted_by',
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

    public function clientInfo(){
        return $this->belongsTo(User::class, 'client_id', 'id');

    }

    public function billItemInfo()
    {
            return $this->hasMany(PurchaseOrderItem::class, 'invoice_id', 'id');
    }

}
