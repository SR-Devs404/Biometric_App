<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory;

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_no',
        'supplier_id',
        'ref_no',
        'invoice_no',
        'invoice_date',
        'total_amt',
        'sgst_amt',
        'cgst_amt',
        'igst',
        'toatal_tax',
        'net_amt',
        'created_by',
        'update_by',
        'status',
        'note',
        'paid_amount',
        'paid_date',
        'deleted_by',
        'direct',
        'round_off'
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

    public function purchaseItemInfo()
    {
            return $this->hasMany(PurchaseReturnItem::class, 'purchase_id', 'id');
    }
}
