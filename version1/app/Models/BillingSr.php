<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillingSr extends Model
{
    use HasFactory, SoftDeletes;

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
        'round_off',

        'bill_total_amt',
        'bill_sgst_amt',
        'bill_cgst_amt',
        'bill_toatal_tax',
        'bill_net_amt',
        'bill_round_off',

        'paid_amt',
        'balance_amt',
        'type',
        'note',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'g_pay',
        'cash',
        'received',
        'given',
        'paid_date',
        'd_paid_date',
        'job_id',
        'purchase_cost',
        'profit'
    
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

    public function jobInfo()
    {
            return $this->belongsTo(JobListSr::class, 'job_id', 'id');
    }

}
