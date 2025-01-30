<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstimationSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'estimation_no',
        'client_id',
        'estimation_date',
        'valid_date',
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
        'round_off',
        'deleted_by'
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

    public function estimateItemInfo()
    {
            return $this->hasMany(EstimationItemSr::class, 'estimation_id', 'id');
    }

}
