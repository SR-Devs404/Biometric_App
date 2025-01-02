<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'client_id',
        'invoice_no',
        'bill_type',
        'invoice_date',
        'mfp',
        'total_amt',
        'discount',
        'sgst_amt',
        'cgst_amt',
        'igst',
        'toatal_tax',
        'net_amt',
        'recived_amt',
        'balance_amt',
        'crated_by',
        'updated_by',
        'status',
        'note',
        'round_off',
        'type',
        'tax_amount',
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

    public function billingItemInfo()
    {
            return $this->hasMany(BillingItemSr::class, 'invoice_id', 'id');
    }

}
